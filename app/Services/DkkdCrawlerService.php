<?php

namespace App\Services;

use App\Models\CrawlDkkdgovvnLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class DkkdCrawlerService
{
    /**
     * Chạy crawl và lưu vào database
     * 
     * Logic: Cùng một công ty có thể có nhiều record với các loại thông báo khác nhau.
     * Chỉ skip nếu trùng cả mã số thuế VÀ loại thông báo.
     * 
     * @param int $maxPages Số trang tối đa để crawl
     * @param bool $useProxy Có dùng proxy không
     * @return array Kết quả crawl
     */
    public function crawlAndSave(int $maxPages = 10, bool $useProxy = false): array
    {
        $scriptPath = base_path('scripts/dkkd-crawler.cjs');
        $tempFile = storage_path('app/temp/dkkd_crawl_' . time() . '.json');
        
        // Đảm bảo thư mục temp tồn tại
        $tempDir = dirname($tempFile);
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        
        // Chạy script crawl
        $proxyFlag = $useProxy ? 'proxy' : '';
        $command = sprintf(
            'node %s "" %s %s %d 2>&1',
            escapeshellarg($scriptPath),
            escapeshellarg($tempFile),
            $proxyFlag ? escapeshellarg($proxyFlag) : '""',
            $maxPages
        );
        
        Log::info('DKKD Crawler: Bắt đầu crawl', [
            'maxPages' => $maxPages,
            'useProxy' => $useProxy,
            'command' => $command
        ]);
        
        $output = [];
        $returnVar = 0;
        exec($command, $output, $returnVar);
        
        $outputStr = implode("\n", $output);
        Log::info('DKKD Crawler: Output từ script', [
            'returnVar' => $returnVar,
            'output' => $outputStr,
            'tempFile' => $tempFile
        ]);
        
        if ($returnVar !== 0) {
            Log::error('DKKD Crawler: Lỗi khi chạy script', [
                'returnVar' => $returnVar,
                'output' => $outputStr,
                'command' => $command
            ]);
            
            // Xóa file temp nếu có
            if (file_exists($tempFile)) {
                unlink($tempFile);
            }
            
            return [
                'success' => false,
                'error' => 'Lỗi khi chạy script crawl',
                'details' => $outputStr
            ];
        }
        
        // Đọc kết quả từ file JSON
        if (!file_exists($tempFile)) {
            Log::warning('DKKD Crawler: File kết quả không tồn tại, thử parse từ output', [
                'file' => $tempFile,
                'output' => $outputStr
            ]);
            
            // Thử tìm JSON result trong output (lấy dòng cuối cùng có JSON với success field)
            $jsonMatch = null;
            $jsonLines = [];
            
            // Xử lý cả trường hợp output là một dòng dài hoặc nhiều dòng
            $lines = is_array($output) ? $output : explode("\n", $outputStr);
            
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed && ($trimmed[0] === '{' || $trimmed[0] === '[')) {
                    $jsonLines[] = $trimmed;
                    // Kiểm tra xem có phải result JSON không (có field success và không phải config)
                    $decoded = json_decode($trimmed, true);
                    if ($decoded && isset($decoded['success']) && !isset($decoded['type'])) {
                        $jsonMatch = $trimmed;
                    }
                }
            }
            
            // Nếu không tìm thấy result JSON, lấy dòng cuối cùng
            if (!$jsonMatch && !empty($jsonLines)) {
                $jsonMatch = end($jsonLines);
            }
            
            if ($jsonMatch) {
                $data = json_decode($jsonMatch, true);
                if (!$data || !isset($data['success'])) {
                    Log::error('DKKD Crawler: Không parse được JSON result từ output', [
                        'json' => $jsonMatch,
                        'allJsonLines' => $jsonLines
                    ]);
                    return [
                        'success' => false,
                        'error' => 'Không parse được JSON result từ output',
                        'details' => $outputStr
                    ];
                }
                Log::info('DKKD Crawler: Đã parse JSON từ output thành công', ['hasSuccess' => isset($data['success'])]);
            } else {
                Log::error('DKKD Crawler: File kết quả không tồn tại và không tìm thấy JSON trong output', [
                    'file' => $tempFile,
                    'output' => substr($outputStr, 0, 500) // Chỉ log 500 ký tự đầu
                ]);
                return [
                    'success' => false,
                    'error' => 'File kết quả không tồn tại và không có JSON trong output',
                    'details' => $outputStr
                ];
            }
        } else {
            $jsonContent = file_get_contents($tempFile);
            $data = json_decode($jsonContent, true);
        }
        
        // Xóa file temp sau khi đọc (nếu tồn tại)
        if (file_exists($tempFile)) {
            unlink($tempFile);
        }
        
        if (!$data || !isset($data['success']) || !$data['success']) {
            Log::error('DKKD Crawler: Dữ liệu crawl không hợp lệ', ['data' => $data]);
            return [
                'success' => false,
                'error' => 'Dữ liệu crawl không hợp lệ',
                'data' => $data
            ];
        }
        
        // Kiểm tra dữ liệu rỗng
        if (empty($data['data']) || !is_array($data['data'])) {
            Log::warning('DKKD Crawler: Không có dữ liệu để lưu', ['data' => $data]);
            return [
                'success' => true,
                'message' => 'Không có dữ liệu mới để lưu',
                'total' => 0,
                'saved' => 0,
                'skipped' => 0
            ];
        }
        
        // Log mẫu dữ liệu để debug
        Log::info('DKKD Crawler: Dữ liệu crawl', [
            'total' => count($data['data']),
            'sample' => isset($data['data'][0]) ? $data['data'][0] : null,
            'sample_keys' => isset($data['data'][0]) ? array_keys($data['data'][0]) : null
        ]);
        
        // Lưu vào database
        $result = $this->saveToDatabase($data['data']);
        
        Log::info('DKKD Crawler: Hoàn tất crawl và lưu', $result);
        
        return [
            'success' => true,
            'total' => count($data['data']),
            'saved' => $result['saved'],
            'skipped' => $result['skipped'],
            'errors' => $result['errors']
        ];
    }
    
    /**
     * Lưu dữ liệu crawl vào database
     * 
     * Logic: Kiểm tra trùng theo cả mã số thuế VÀ loại thông báo.
     * Cùng một công ty có thể có nhiều record với các loại thông báo khác nhau.
     * 
     * @param array $companies Danh sách doanh nghiệp
     * @return array Kết quả lưu
     */
    private function saveToDatabase(array $companies): array
    {
        $saved = 0;
        $skipped = 0;
        $errors = [];
        
        DB::beginTransaction();
        
        try {
            $debugFirstCompany = true;
            foreach ($companies as $index => $company) {
                // Kiểm tra dữ liệu hợp lệ
                if (empty($company['maSoThue']) || empty($company['tenDoanhnghiep'])) {
                    if ($debugFirstCompany) {
                        Log::info('DKKD Crawler: Skip do thiếu dữ liệu', [
                            'index' => $index,
                            'company' => $company,
                            'hasMaSoThue' => !empty($company['maSoThue']),
                            'hasTenDoanhnghiep' => !empty($company['tenDoanhnghiep'])
                        ]);
                        $debugFirstCompany = false;
                    }
                    $skipped++;
                    continue;
                }
                
                $taxCode = trim($company['maSoThue']);
                $companyName = trim($company['tenDoanhnghiep']);
                $announcementType = $company['loaiThongBao'] ?? 'Đăng ký mới';
                
                // Kiểm tra trùng: Phải trùng cả mã số thuế VÀ loại thông báo mới skip
                // Cùng một công ty có thể có nhiều record với các loại thông báo khác nhau
                // Tối ưu: Sử dụng index (tax_code, announcement_type) và chỉ select id
                $existing = CrawlDkkdgovvnLog::select('id')
                    ->where('tax_code', $taxCode)
                    ->where('announcement_type', $announcementType)
                    ->first();
                
                if ($existing) {
                    if ($debugFirstCompany) {
                        Log::info('DKKD Crawler: Skip do đã tồn tại', [
                            'index' => $index,
                            'tax_code' => $taxCode,
                            'announcement_type' => $announcementType,
                            'existing_id' => $existing->id
                        ]);
                        $debugFirstCompany = false;
                    }
                    $skipped++;
                    continue;
                }
                
                // Lưu vào database
                try {
                    $newRecord = CrawlDkkdgovvnLog::create([
                        'tax_code' => $taxCode,
                        'company_name' => $companyName,
                        'location' => $company['diaDiem'] ?? null,
                        'announcement_type' => $company['loaiThongBao'] ?? 'Đăng ký mới',
                        'pdf_status' => 'pending',
                        'retry_count' => 0,
                        // created_at sẽ tự động được set bởi Laravel
                    ]);
                    
                    if ($debugFirstCompany) {
                        Log::info('DKKD Crawler: Insert thành công', [
                            'tax_code' => $taxCode,
                            'company_name' => $companyName,
                            'id' => $newRecord->id
                        ]);
                        $debugFirstCompany = false;
                    }
                    
                    $saved++;
                } catch (\Exception $e) {
                    $errors[] = [
                        'tax_code' => $taxCode,
                        'error' => $e->getMessage()
                    ];
                    Log::error('DKKD Crawler: Lỗi khi lưu doanh nghiệp', [
                        'tax_code' => $taxCode,
                        'error' => $e->getMessage()
                    ]);
                }
            }
            
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('DKKD Crawler: Lỗi transaction', ['error' => $e->getMessage()]);
            throw $e;
        }
        
        return [
            'saved' => $saved,
            'skipped' => $skipped,
            'errors' => $errors
        ];
    }
}

