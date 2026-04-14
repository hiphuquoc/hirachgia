<?php

namespace App\Services;

use App\Models\CrawlDkkdgovvnLog;
use App\Models\CompanyPdfFile;
use App\Models\Company;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Config;

class DkkdPdfService
{
    /**
     * Tải PDF cho các doanh nghiệp chưa có PDF
     * 
     * @param int $limit Số lượng tối đa để xử lý mỗi lần
     * @param bool $useProxy Có dùng proxy không
     * @return array Kết quả download
     */
    public function downloadPendingPdfs(int $limit = 10, bool $useProxy = false): array
    {
        // Lấy danh sách doanh nghiệp từ dkkd.gov.vn chưa có PDF
        // Điều kiện:
        // 1. pdf_status = 'pending' hoặc 'failed' (với retry_count < 3)
        // 2. tax_code IS NOT NULL (có thông tin doanh nghiệp từ dkkd)
        // Tối ưu: Sử dụng index (pdf_status, tax_code) và chỉ select columns cần thiết
        $companies = CrawlDkkdgovvnLog::select('id', 'tax_code', 'company_name', 'created_at')
            ->where(function($query) {
                $query->where('pdf_status', 'pending')
                      ->orWhere(function($q) {
                          $q->where('pdf_status', 'failed')
                            ->where('retry_count', '<', 3); // Retry tối đa 3 lần
                      });
            })
            ->whereNotNull('tax_code')
            ->where('tax_code', '!=', '')
            ->orderBy('created_at', 'asc')
            ->limit($limit)
            ->get();
        
        if ($companies->isEmpty()) {
            Log::info('DKKD PDF: Không có doanh nghiệp nào cần tải PDF');
            return [
                'success' => true,
                'message' => 'Không có doanh nghiệp nào cần tải PDF',
                'total' => 0,
                'downloaded' => 0,
                'failed' => 0
            ];
        }
        
        Log::info('DKKD PDF: Bắt đầu tải PDF', [
            'total' => $companies->count(),
            'useProxy' => $useProxy
        ]);
        
        $downloaded = 0;
        $failed = 0;
        $errors = [];
        
        // Tạo file JSON tạm với danh sách doanh nghiệp cần tải
        $tempFile = $this->createTempJsonFile($companies);
        
        // Đánh dấu đang download - Tối ưu: Batch update thay vì update từng record
        $companyIds = $companies->pluck('id')->toArray();
        if (!empty($companyIds)) {
            CrawlDkkdgovvnLog::whereIn('id', $companyIds)->update([
                'pdf_status' => 'downloading',
                'updated_at' => now(),
            ]);
        }
        
        // Chạy script download PDF
        $scriptSuccess = $this->runDownloadScript($tempFile, $useProxy);
        
        // Xóa file temp
        if (file_exists($tempFile)) {
            unlink($tempFile);
        }
        
        // Đợi một chút để đảm bảo file đã được ghi xong
        sleep(2);
        
        // Cập nhật trạng thái trong database dựa trên kết quả
        foreach ($companies as $company) {
            $localPdfPath = storage_path('app/pdfs/dangkymoi-' . $company->tax_code . '.pdf');
            
            if (file_exists($localPdfPath) && filesize($localPdfPath) > 0) {
                // Lấy file size trước khi xử lý
                $fileSize = filesize($localPdfPath);
                
                // Kiểm tra file có phải PDF hợp lệ không
                $header = file_get_contents($localPdfPath, false, null, 0, 4);
                if ($header === '%PDF') {
                    // Upload PDF lên Google Cloud Storage
                    $uploadResult = $this->uploadPdfToGcs($localPdfPath, $company->tax_code);
                    
                    if ($uploadResult['success']) {
                        // Upload thành công, lưu URL đầy đủ vào database
                        $company->update([
                            'pdf_status' => 'completed',
                            'pdf_path' => $uploadResult['full_url'], // Lưu URL đầy đủ từ GCS
                            'pdf_downloaded_at' => now(),
                            'pdf_error' => null,
                            'retry_count' => 0, // Reset retry count khi thành công
                        ]);
                        
                        // Tạo record trong company_pdf_files
                        // Không tự động tạo CompanyPdfFile ở đây
                        // Việc tạo CompanyPdfFile được thực hiện bởi DkkdPdfUpdateService::linkPdfFilesFromCompanyLog()
                        
                        // Xóa file local sau khi upload thành công
                        @unlink($localPdfPath);
                        
                        $downloaded++;
                        Log::info('DKKD PDF: Đã tải và upload PDF lên GCS thành công', [
                            'tax_code' => $company->tax_code,
                            'gcs_path' => $uploadResult['gcs_path'],
                            'full_url' => $uploadResult['full_url'],
                            'size' => $fileSize
                        ]);
                    } else {
                        // Upload thất bại
                        Log::error('DKKD PDF: Upload lên GCS thất bại', [
                            'tax_code' => $company->tax_code,
                            'file_path' => $localPdfPath,
                            'file_size' => $fileSize,
                            'error' => $uploadResult['error'] ?? 'Unknown error',
                            'upload_result' => $uploadResult
                        ]);
                        $this->handleDownloadFailure($company, 'Upload lên GCS thất bại: ' . ($uploadResult['error'] ?? 'Unknown error'));
                        $failed++;
                        $errors[] = [
                            'tax_code' => $company->tax_code,
                            'error' => $uploadResult['error'] ?? 'Unknown error'
                        ];
                    }
                } else {
                    // File không phải PDF hợp lệ
                    Log::warning('DKKD PDF: File không phải PDF hợp lệ', [
                        'tax_code' => $company->tax_code,
                        'file_path' => $localPdfPath,
                        'file_size' => $fileSize ?? 0,
                        'header' => bin2hex($header ?? '')
                    ]);
                    @unlink($localPdfPath); // Xóa file không hợp lệ
                    $this->handleDownloadFailure($company, 'File không phải PDF hợp lệ');
                    $failed++;
                    $errors[] = [
                        'tax_code' => $company->tax_code,
                        'error' => 'File không phải PDF hợp lệ'
                    ];
                }
            } else {
                // PDF chưa được tải hoặc file rỗng
                $fileExists = file_exists($localPdfPath);
                $fileSize = $fileExists ? filesize($localPdfPath) : 0;
                
                Log::warning('DKKD PDF: File PDF không tồn tại hoặc rỗng', [
                    'tax_code' => $company->tax_code,
                    'file_path' => $localPdfPath,
                    'file_exists' => $fileExists,
                    'file_size' => $fileSize,
                    'retry_count' => $company->retry_count
                ]);
                
                $this->handleDownloadFailure($company, 'File PDF không tồn tại hoặc rỗng');
                $failed++;
                $errors[] = [
                    'tax_code' => $company->tax_code,
                    'error' => 'File PDF không tồn tại hoặc rỗng',
                    'retry_count' => $company->retry_count
                ];
            }
        }
        
        return [
            'success' => true,
            'total' => $companies->count(),
            'downloaded' => $downloaded,
            'failed' => $failed,
            'errors' => $errors
        ];
    }
    
    /**
     * Tạo file JSON tạm với danh sách doanh nghiệp
     * 
     * @param \Illuminate\Database\Eloquent\Collection $companies
     * @return string Đường dẫn file
     */
    private function createTempJsonFile($companies): string
    {
        $tempDir = storage_path('app/temp');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        
        $tempFile = $tempDir . '/dkkd_download_' . time() . '.json';
        
        $data = [
            'success' => true,
            'data' => $companies->map(function($company) {
                return [
                    'tenDoanhnghiep' => $company->company_name,
                    'maSoThue' => $company->tax_code,
                    'diaDiem' => $company->location,
                    'loaiThongBao' => $company->announcement_type,
                ];
            })->toArray()
        ];
        
        file_put_contents($tempFile, json_encode($data, JSON_UNESCAPED_UNICODE));
        
        return $tempFile;
    }
    
    /**
     * Chạy script download PDF
     * 
     * @param string $inputFile Đường dẫn file JSON input
     * @param bool $useProxy Có dùng proxy không
     * @return bool Thành công hay không
     */
    private function runDownloadScript(string $inputFile, bool $useProxy): bool
    {
        $scriptPath = base_path('scripts/dkkd-download-pdf.cjs');
        $outputDir = storage_path('app/pdfs');
        
        // Đảm bảo thư mục output tồn tại
        if (!is_dir($outputDir)) {
            mkdir($outputDir, 0755, true);
        }
        
        $proxyFlag = $useProxy ? 'proxy' : '';
        $command = sprintf(
            'node %s %s %s %s 2>&1',
            escapeshellarg($scriptPath),
            escapeshellarg($inputFile),
            escapeshellarg($outputDir),
            escapeshellarg($proxyFlag)
        );
        
        Log::info('DKKD PDF: Chạy script download', [
            'command' => $command,
            'inputFile' => $inputFile,
            'outputDir' => $outputDir,
            'useProxy' => $useProxy
        ]);
        
        $output = [];
        $returnVar = 0;
        exec($command, $output, $returnVar);
        
        Log::info('DKKD PDF: Script download hoàn tất', [
            'return_var' => $returnVar,
            'output_lines' => count($output),
            'output_sample' => implode("\n", array_slice($output, 0, 10))
        ]);
        
        if ($returnVar !== 0) {
            Log::error('DKKD PDF: Lỗi khi chạy script', [
                'returnVar' => $returnVar,
                'output' => implode("\n", $output)
            ]);
            return false;
        }
        
        Log::info('DKKD PDF: Script chạy thành công', [
            'output' => implode("\n", array_slice($output, -10)) // Chỉ log 10 dòng cuối
        ]);
        
        return true;
    }
    
    /**
     * Xử lý các doanh nghiệp bị stuck ở trạng thái 'downloading'
     * Tìm các records có pdf_status = 'downloading' và có file PDF local nhưng chưa upload lên GCS
     * 
     * @param int $limit Số lượng tối đa để xử lý mỗi lần
     * @return array Kết quả xử lý
     */
    public function retryStuckDownloading(int $limit = 10): array
    {
        // Tìm các records bị stuck ở trạng thái downloading
        // Điều kiện:
        // 1. pdf_status = 'downloading'
        // 2. tax_code IS NOT NULL (chỉ từ dkkd.gov.vn)
        // 3. Loại trừ records từ hsctvn.com
        // 4. Có file PDF trong storage/app/pdfs
        // Tối ưu: Sử dụng index (pdf_status, tax_code, url_crawl) và chỉ select columns cần thiết
        $stuckCompanies = CrawlDkkdgovvnLog::select('id', 'tax_code', 'company_name', 'updated_at')
            ->where('pdf_status', 'downloading')
            ->whereNotNull('tax_code')
            ->where('tax_code', '!=', '')
            ->where(function($query) {
                $query->whereNull('url_crawl')
                      ->orWhere('url_crawl', 'NOT LIKE', 'https://hsctvn.com%')
                      ->orWhere('url_crawl', '=', '');
            })
            ->orderBy('updated_at', 'asc') // Xử lý các record cũ nhất trước
            ->limit($limit)
            ->get();
        
        if ($stuckCompanies->isEmpty()) {
            Log::info('DKKD PDF Retry: Không có doanh nghiệp nào bị stuck ở trạng thái downloading');
            return [
                'success' => true,
                'message' => 'Không có doanh nghiệp nào bị stuck',
                'total' => 0,
                'completed' => 0,
                'failed' => 0,
                'skipped' => 0,
            ];
        }
        
        Log::info('DKKD PDF Retry: Bắt đầu xử lý các doanh nghiệp bị stuck', [
            'total' => $stuckCompanies->count()
        ]);
        
        $completed = 0;
        $failed = 0;
        $skipped = 0;
        $errors = [];
        
        foreach ($stuckCompanies as $company) {
            $localPdfPath = storage_path('app/pdfs/dangkymoi-' . $company->tax_code . '.pdf');
            
            // Kiểm tra file PDF có tồn tại không
            if (!file_exists($localPdfPath) || filesize($localPdfPath) === 0) {
                // File không tồn tại, cập nhật về pending để xử lý lại sau
                // (Có thể file chưa được tải về hoặc đã bị xóa, nên để hệ thống thử lại)
                $company->update([
                    'pdf_status' => 'pending',
                    'pdf_error' => null, // Xóa lỗi cũ để thử lại
                ]);
                $skipped++;
                Log::info('DKKD PDF Retry: File PDF không tồn tại, cập nhật về pending để xử lý lại', [
                    'tax_code' => $company->tax_code,
                    'file_path' => $localPdfPath
                ]);
                continue;
            }
            
            // Kiểm tra file có phải PDF hợp lệ không
            $header = file_get_contents($localPdfPath, false, null, 0, 4);
            if ($header !== '%PDF') {
                // File không phải PDF hợp lệ, xóa và đánh dấu failed
                @unlink($localPdfPath);
                $company->update([
                    'pdf_status' => 'failed',
                    'pdf_error' => 'File không phải PDF hợp lệ',
                ]);
                $failed++;
                $errors[] = [
                    'tax_code' => $company->tax_code,
                    'error' => 'File không phải PDF hợp lệ'
                ];
                Log::warning('DKKD PDF Retry: File không phải PDF hợp lệ', [
                    'tax_code' => $company->tax_code,
                    'file_path' => $localPdfPath
                ]);
                continue;
            }
            
            // Kiểm tra xem đã có trên GCS chưa
            $gcsConfig = Config::get('main_hoptackinhdoanh.google_cloud_storage');
            $pdfsFolder = $gcsConfig['pdfs'] ?? 'storage/pdfs/';
            $filename = 'dangkymoi-' . $company->tax_code . '.pdf';
            $gcsPath = $pdfsFolder . $filename;
            $gcsDisk = Storage::disk('gcs');
            
            if ($gcsDisk->exists($gcsPath)) {
                // File đã có trên GCS, chỉ cần cập nhật status
                $cdnDomain = $gcsConfig['cdn_domain'] ?? '';
                $fullUrl = rtrim($cdnDomain, '/') . '/' . ltrim($gcsPath, '/');
                
                $company->update([
                    'pdf_status' => 'completed',
                    'pdf_path' => $fullUrl,
                    'pdf_downloaded_at' => now(),
                    'pdf_error' => null,
                ]);
                
                // Xóa file local
                @unlink($localPdfPath);
                
                $completed++;
                Log::info('DKKD PDF Retry: File đã có trên GCS, đã cập nhật status', [
                    'tax_code' => $company->tax_code,
                    'pdf_path' => $fullUrl
                ]);
                continue;
            }
            
            // File chưa có trên GCS, upload lên
            $uploadResult = $this->uploadPdfToGcs($localPdfPath, $company->tax_code);
            
            if ($uploadResult['success']) {
                // Upload thành công
                $company->update([
                    'pdf_status' => 'completed',
                    'pdf_path' => $uploadResult['full_url'],
                    'pdf_downloaded_at' => now(),
                    'pdf_error' => null,
                    'retry_count' => 0,
                ]);
                
                // Xóa file local sau khi upload thành công
                @unlink($localPdfPath);
                
                $completed++;
                Log::info('DKKD PDF Retry: Đã upload thành công và cập nhật status', [
                    'tax_code' => $company->tax_code,
                    'pdf_path' => $uploadResult['full_url']
                ]);
            } else {
                // Upload thất bại
                $company->update([
                    'pdf_status' => 'failed',
                    'pdf_error' => 'Upload lên GCS thất bại: ' . ($uploadResult['error'] ?? 'Unknown error'),
                ]);
                $failed++;
                $errors[] = [
                    'tax_code' => $company->tax_code,
                    'error' => $uploadResult['error'] ?? 'Unknown error'
                ];
                Log::error('DKKD PDF Retry: Upload lên GCS thất bại', [
                    'tax_code' => $company->tax_code,
                    'error' => $uploadResult['error'] ?? 'Unknown error'
                ]);
            }
        }
        
        return [
            'success' => true,
            'message' => "Đã xử lý {$stuckCompanies->count()} doanh nghiệp bị stuck",
            'total' => $stuckCompanies->count(),
            'completed' => $completed,
            'failed' => $failed,
            'skipped' => $skipped,
            'errors' => $errors,
        ];
    }
    
    /**
     * Upload PDF lên Google Cloud Storage
     * 
     * @param string $localFilePath Đường dẫn file local
     * @param string $taxCode Mã số thuế
     * @return array Kết quả upload
     */
    private function uploadPdfToGcs(string $localFilePath, string $taxCode): array
    {
        try {
            // Lấy cấu hình từ config
            $gcsConfig = Config::get('main_hoptackinhdoanh.google_cloud_storage');
            $pdfsFolder = $gcsConfig['pdfs'] ?? 'storage/pdfs/';
            $cdnDomain = $gcsConfig['cdn_domain'] ?? '';
            
            // Tên file trên GCS
            $filename = 'dangkymoi-' . $taxCode . '.pdf';
            $gcsPath = $pdfsFolder . $filename;
            
            // Kiểm tra file local có tồn tại và hợp lệ không
            if (!file_exists($localFilePath) || filesize($localFilePath) === 0) {
                return [
                    'success' => false,
                    'error' => 'File local không tồn tại hoặc rỗng'
                ];
            }
            
            // Upload lên GCS
            $gcsDisk = Storage::disk('gcs');
            
            // Kiểm tra file đã tồn tại trên GCS chưa (tránh upload lại)
            if ($gcsDisk->exists($gcsPath)) {
                Log::info('DKKD PDF: File đã tồn tại trên GCS, bỏ qua upload', [
                    'tax_code' => $taxCode,
                    'gcs_path' => $gcsPath
                ]);
                
                // Vẫn tạo URL đầy đủ
                $fullUrl = rtrim($cdnDomain, '/') . '/' . ltrim($gcsPath, '/');
                
                return [
                    'success' => true,
                    'gcs_path' => $gcsPath,
                    'full_url' => $fullUrl,
                    'existed' => true
                ];
            }
            
            // Đọc file content
            $fileContent = file_get_contents($localFilePath);
            if ($fileContent === false) {
                Log::error('DKKD PDF: Không thể đọc file local', [
                    'tax_code' => $taxCode,
                    'file_path' => $localFilePath,
                    'file_exists' => file_exists($localFilePath),
                    'file_size' => file_exists($localFilePath) ? filesize($localFilePath) : 0
                ]);
                return [
                    'success' => false,
                    'error' => 'Không thể đọc file local'
                ];
            }
            
            // Upload lên GCS
            $uploaded = $gcsDisk->put($gcsPath, $fileContent, [
                'visibility' => 'public',
                'metadata' => [
                    'cacheControl' => 'public,max-age=86400',
                    'contentType' => 'application/pdf'
                ]
            ]);
            
            if ($uploaded) {
                // Tạo URL đầy đủ
                $fullUrl = rtrim($cdnDomain, '/') . '/' . ltrim($gcsPath, '/');
                
                Log::info('DKKD PDF: Upload lên GCS thành công', [
                    'tax_code' => $taxCode,
                    'gcs_path' => $gcsPath,
                    'full_url' => $fullUrl,
                    'size' => strlen($fileContent)
                ]);
                
                return [
                    'success' => true,
                    'gcs_path' => $gcsPath,
                    'full_url' => $fullUrl,
                    'existed' => false
                ];
            } else {
                Log::error('DKKD PDF: Upload lên GCS thất bại (put() trả về false)', [
                    'tax_code' => $taxCode,
                    'file_path' => $localFilePath,
                    'gcs_path' => $gcsPath,
                    'file_size' => strlen($fileContent)
                ]);
                return [
                    'success' => false,
                    'error' => 'Không thể upload file lên GCS (put() trả về false)'
                ];
            }
        } catch (\Exception $e) {
            Log::error('DKKD PDF: Lỗi khi upload lên GCS', [
                'tax_code' => $taxCode,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Xử lý khi download thất bại
     * 
     * @param CrawlDkkdgovvnLog $company
     * @param string $errorMessage
     * @return void
     */
    private function handleDownloadFailure(CrawlDkkdgovvnLog $company, string $errorMessage): void
    {
        $company->increment('retry_count');
        
        if ($company->retry_count >= 3) {
            $company->update([
                'pdf_status' => 'failed',
                'pdf_error' => $errorMessage . ' (Đã retry 3 lần)'
            ]);
            
            Log::error('DKKD PDF: Đã retry 3 lần nhưng vẫn thất bại', [
                'tax_code' => $company->tax_code,
                'error' => $errorMessage
            ]);
        } else {
            $company->update([
                'pdf_status' => 'pending',
                'pdf_error' => $errorMessage . ' (Sẽ retry lần sau)'
            ]);
            
            Log::warning('DKKD PDF: Download thất bại, sẽ retry', [
                'tax_code' => $company->tax_code,
                'retry_count' => $company->retry_count,
                'error' => $errorMessage
            ]);
        }
    }

    /**
     * Lưu ý: Không tự động tạo CompanyPdfFile ở đây
     * 
     * Việc tạo CompanyPdfFile được thực hiện bởi DkkdPdfUpdateService::linkPdfFilesFromCompanyLog()
     * 
     * company_log tự quản lý PDF của nó (pdf_path, pdf_status) để phản ánh việc tải tài liệu PDF vào Google Cloud
     * CompanyPdfFile chỉ dùng cho company_info, không có relationship với company_log
     */
}

