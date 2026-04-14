<?php

namespace App\Services;

use App\Models\Company;
use App\Models\CrawlDkkdgovvnLog;
use App\Models\CompanyPdfFile;
use App\Models\Person;
use App\Models\CompanyPerson;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Service quản lý việc parse PDF và cập nhật dữ liệu doanh nghiệp
 * 
 * Workflow:
 * 1. Lấy danh sách PDF cần parse từ CrawlDkkdgovvnLog (pdf_status = completed)
 * 2. Gọi DkkdPdfParserService để extract dữ liệu từ PDF
 * 3. Cập nhật/tạo mới doanh nghiệp trong company_info
 * 4. Sync ngành nghề, người đại diện, cổ đông
 * 
 * Quy tắc cập nhật:
 * - Chỉ ghi đè khi có dữ liệu mới (không ghi đè bằng NULL/empty)
 * - Dữ liệu được làm giàu từ nhiều nguồn, càng ngày càng đầy đủ
 * 
 * @package App\Services
 */
class DkkdPdfUpdateService
{
    /** @var DkkdPdfParserService */
    protected $parserService;

    public function __construct(DkkdPdfParserService $parserService)
    {
        $this->parserService = $parserService;
    }

    /**
     * Parse PDF files và cập nhật vào company_info
     * 
     * Ưu tiên xử lý:
     * 1. pending/NULL - chưa xử lý lần nào
     * 2. failed - đã thất bại, retry
     * 3. crawling stuck > 30 phút - bị treo
     * 
     * @param int $limit Số lượng PDF tối đa để parse
     * @return array ['success' => bool, 'total' => int, 'parsed' => int, 'updated' => int, 'failed' => int, 'errors' => array]
     */
    public function parseAndUpdate(int $limit = 10): array
    {
        // Lấy danh sách company_log có PDF đã completed (đã upload lên GCS) và chưa parse hoặc parse thất bại
        // Sử dụng crawl_status để theo dõi trạng thái parse PDF và cập nhật vào company_info
        // Logic: Chỉ parse từ records có pdf_status = 'completed' và crawl_status chưa completed/failed hoặc pending
        
        // Reset các record bị stuck ở parsing về pending (stuck > 30 phút)
        $resetCount = CrawlDkkdgovvnLog::where('pdf_status', 'completed')
            ->where('crawl_status', 'crawling')
            ->where('updated_at', '<', now()->subMinutes(30))
            ->update(['crawl_status' => 'pending']);
        
        if ($resetCount > 0) {
            Log::info('DKKD PDF Update: Reset ' . $resetCount . ' records bị stuck crawling về pending');
        }
        
        // Lấy tất cả records cần parse với thứ tự ưu tiên:
        // 1. pending hoặc NULL (chưa xử lý)
        // 2. failed (đã thất bại, cần retry)
        // 3. crawling (bị stuck)
        $companyLogs = CrawlDkkdgovvnLog::where('pdf_status', 'completed')
            ->whereNotNull('pdf_path')
            ->where('pdf_path', 'LIKE', 'http%') // Chỉ lấy URL từ GCS
            ->whereNotNull('tax_code')
            ->where('tax_code', '!=', '')
            ->where(function($q) {
                // Lấy tất cả records chưa completed
                $q->whereNull('crawl_status')
                  ->orWhere('crawl_status', 'pending')
                  ->orWhere('crawl_status', 'failed')
                  ->orWhere(function($subQ) {
                      // Records bị stuck crawling > 30 phút
                      $subQ->where('crawl_status', 'crawling')
                           ->where('updated_at', '<', now()->subMinutes(30));
                  });
            })
            ->orderByRaw("
                CASE 
                    WHEN crawl_status IS NULL THEN 0
                    WHEN crawl_status = 'pending' THEN 1
                    WHEN crawl_status = 'failed' THEN 2
                    ELSE 3
                END
            ")
            ->orderBy('pdf_downloaded_at', 'asc')
            ->limit($limit)
            ->get();
        
        $pendingLogs = $companyLogs->filter(function($log) {
            return is_null($log->crawl_status) || $log->crawl_status === 'pending';
        });
        $failedLogs = $companyLogs->filter(function($log) {
            return $log->crawl_status === 'failed';
        });
        $stuckLogs = $companyLogs->filter(function($log) {
            return $log->crawl_status === 'crawling';
        });

        // Log để debug
        $totalPending = CrawlDkkdgovvnLog::where('pdf_status', 'completed')
            ->where(function($q) {
                $q->whereNull('crawl_status')
                  ->orWhere('crawl_status', 'pending');
            })
            ->whereNotNull('pdf_path')
            ->where('pdf_path', 'LIKE', 'http%')
            ->whereNotNull('tax_code')
            ->count();
        
        $totalFailed = CrawlDkkdgovvnLog::where('pdf_status', 'completed')
            ->where('crawl_status', 'failed')
            ->whereNotNull('pdf_path')
            ->where('pdf_path', 'LIKE', 'http%')
            ->count();
        
        $totalCrawling = CrawlDkkdgovvnLog::where('pdf_status', 'completed')
            ->where('crawl_status', 'crawling')
            ->whereNotNull('pdf_path')
            ->where('pdf_path', 'LIKE', 'http%')
            ->count();
        
        $totalCompleted = CrawlDkkdgovvnLog::where('pdf_status', 'completed')
            ->where('crawl_status', 'completed')
            ->whereNotNull('pdf_path')
            ->where('pdf_path', 'LIKE', 'http%')
            ->count();

        // Debug: Kiểm tra tổng số records có pdf_status = completed và pdf_path là URL
        $totalWithPdfUrl = CrawlDkkdgovvnLog::where('pdf_status', 'completed')
            ->whereNotNull('pdf_path')
            ->where('pdf_path', 'LIKE', 'http%')
            ->whereNotNull('tax_code')
            ->where('tax_code', '!=', '')
            ->count();

        Log::info('DKKD PDF Update: Kiểm tra company_log để parse', [
            'total_with_pdf_url' => $totalWithPdfUrl,
            'total_pending' => $totalPending,
            'total_failed' => $totalFailed,
            'total_crawling' => $totalCrawling,
            'total_completed' => $totalCompleted,
            'found_to_parse' => $companyLogs->count(),
            'pending_count' => $pendingLogs->count(),
            'failed_count' => $failedLogs->count(),
            'stuck_count' => $stuckLogs->count(),
        ]);

        if ($companyLogs->isEmpty()) {
            return [
                'success' => true,
                'message' => 'Không có PDF nào cần parse',
                'total' => 0,
                'parsed' => 0,
                'updated' => 0,
                'failed' => 0,
                'errors' => [],
                'debug' => [
                    'total_pending' => $totalPending,
                    'total_failed' => $totalFailed,
                    'total_crawling' => $totalCrawling,
                    'total_completed' => $totalCompleted,
                ]
            ];
        }

        $parsed = 0;
        $updated = 0;
        $failed = 0;
        $errors = [];

        foreach ($companyLogs as $companyLog) {
            try {
                // Đánh dấu đang parse trong company_log
                $companyLog->update([
                    'crawl_status' => 'crawling', // Tương đương 'parsing'
                ]);

                // Parse PDF từ pdf_path trong company_log
                $data = $this->parserService->parsePdf($companyLog->pdf_path);

                // Kiểm tra dữ liệu có đầy đủ không
                if (empty($data) || !is_array($data)) {
                    throw new \Exception('Không parse được dữ liệu từ PDF (data rỗng hoặc không phải array)');
                }

                // Nếu không parse được tax_code từ PDF, sử dụng tax_code từ database
                if (empty($data['tax_code']) && !empty($companyLog->tax_code)) {
                    $data['tax_code'] = $companyLog->tax_code;
                    Log::info('DKKD PDF Update: Sử dụng tax_code từ database', [
                        'company_log_id' => $companyLog->id,
                        'tax_code' => $companyLog->tax_code,
                    ]);
                }

                // Kiểm tra có dữ liệu tối thiểu để tạo company
                if (empty($data['tax_code'])) {
                    throw new \Exception('Không có mã số thuế để tạo/update company');
                }

                // Nếu không có tên công ty, sử dụng tên mặc định từ tax_code
                if (empty($data['company_name'])) {
                    // Nếu có tên từ company_log, sử dụng nó
                    if (!empty($companyLog->company_name)) {
                        $data['company_name'] = $companyLog->company_name;
                        Log::info('DKKD PDF Update: Sử dụng company_name từ company_log', [
                            'company_log_id' => $companyLog->id,
                            'tax_code' => $data['tax_code'],
                            'company_name' => $data['company_name'],
                        ]);
                    } else {
                        // Tạo tên tạm từ tax_code
                        $data['company_name'] = 'Doanh nghiệp MST ' . $data['tax_code'];
                        Log::warning('DKKD PDF Update: Không có tên công ty hợp lệ, sử dụng tên tạm', [
                            'company_log_id' => $companyLog->id,
                            'tax_code' => $data['tax_code'],
                            'company_name' => $data['company_name'],
                        ]);
                    }
                }

                $parsed++;

                // Tìm hoặc tạo CompanyPdfFile từ company_log.pdf_path
                $pdfFile = $this->findOrCreatePdfFile($companyLog);
                
                // Cập nhật company_info và link với CompanyPdfFile
                $companyUpdated = $this->updateCompanyInfo($data['tax_code'], $data, $pdfFile ? $pdfFile->id : null);
                
                if ($companyUpdated) {
                    $updated++;
                    
                    // Link CompanyPdfFile với company_info (nếu chưa link)
                    if ($pdfFile && !$pdfFile->company_info_id) {
                        $company = Company::where('tax_code', $data['tax_code'])->first();
                        if ($company) {
                            $pdfFile->update(['company_info_id' => $company->id]);
                        }
                    }
                    
                    // Cập nhật crawl_status thành completed trong company_log
                    $companyLog->update([
                        'crawl_status' => 'completed',
                        'crawl_error' => null, // Xóa lỗi cũ nếu có
                    ]);
                    
                    Log::info('DKKD PDF Update: Đã parse và cập nhật company_info thành công', [
                        'company_log_id' => $companyLog->id,
                        'tax_code' => $data['tax_code'],
                        'pdf_file_id' => $pdfFile ? $pdfFile->id : null,
                    ]);
                } else {
                    // Nếu không cập nhật được company_info, vẫn đánh dấu completed (đã parse thành công)
                    $companyLog->update([
                        'crawl_status' => 'completed',
                        'crawl_error' => null,
                    ]);
                }

            } catch (\Exception $e) {
                $failed++;
                $errors[] = [
                    'company_log_id' => $companyLog->id,
                    'tax_code' => $companyLog->tax_code,
                    'error' => $e->getMessage(),
                ];

                // Cập nhật crawl_status thành failed trong company_log
                $companyLog->update([
                    'crawl_status' => 'failed',
                    'crawl_error' => $e->getMessage(),
                ]);

                Log::error('DKKD PDF Update: Lỗi khi parse PDF', [
                    'company_log_id' => $companyLog->id,
                    'tax_code' => $companyLog->tax_code,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return [
            'success' => true,
            'total' => $companyLogs->count(),
            'parsed' => $parsed,
            'updated' => $updated,
            'failed' => $failed,
            'errors' => $errors,
        ];
    }

    /**
     * Cập nhật company_info từ dữ liệu đã parse
     * Sử dụng Company::createOrUpdateWithRelations() để xử lý đầy đủ relations
     * 
     * @param string $taxCode Mã số thuế
     * @param array $data Dữ liệu đã parse (bao gồm industries, shareholders, legal_representative_details)
     * @param int|null $pdfFileId ID của PDF file (có thể null nếu không có)
     * @return bool
     */
    private function updateCompanyInfo(string $taxCode, array $data, ?int $pdfFileId): bool
    {
        try {
            // Đảm bảo tax_code được set
            $data['tax_code'] = $taxCode;
            
            // Sử dụng method mới của Company để tạo/cập nhật với đầy đủ relations
            $company = Company::createOrUpdateWithRelations($data, $pdfFileId);

            // Link PDF file với company (nếu có pdfFileId và chưa link)
            if ($pdfFileId) {
                $pdfFile = CompanyPdfFile::find($pdfFileId);
                if ($pdfFile && !$pdfFile->company_info_id) {
                    $pdfFile->update([
                        'company_info_id' => $company->id,
                    ]);
                }
            }

            Log::info('DKKD PDF Update: Company updated successfully', [
                'company_id' => $company->id,
                'tax_code' => $taxCode,
                'has_industries' => !empty($data['industries']),
                'has_shareholders' => !empty($data['shareholders']),
                'has_legal_rep_details' => !empty($data['legal_representative_details']),
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('DKKD PDF Update: Lỗi khi cập nhật company_info', [
                'tax_code' => $taxCode,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Tạo company mới
     */
    private function createCompany(string $taxCode, array $data): Company
    {
        // Tạo SEO ID (có thể cần logic riêng)
        $seoId = 0; // TODO: Tạo SEO ID nếu cần

        // Validate và truncate các trường dài
        $companyName = $data['company_name'] ?? '';
        if (mb_strlen($companyName) > 500) {
            $companyName = mb_substr($companyName, 0, 500);
            Log::warning('DKKD PDF Update: Tên công ty quá dài, đã truncate', [
                'original_length' => mb_strlen($data['company_name'] ?? ''),
                'truncated_length' => 500
            ]);
        }
        
        $taxAddress = $data['address'] ?? '';
        if (mb_strlen($taxAddress) > 1000) {
            $taxAddress = mb_substr($taxAddress, 0, 1000);
        }
        
        $legalRep = $data['legal_representative'] ?? '';
        if (mb_strlen($legalRep) > 255) {
            $legalRep = mb_substr($legalRep, 0, 255);
        }

        $company = Company::create([
            'seo_id' => $seoId,
            'name' => $companyName,
            'international_name' => !empty($data['company_name_en']) ? mb_substr($data['company_name_en'], 0, 500) : null,
            'short_name' => !empty($data['short_name']) ? mb_substr($data['short_name'], 0, 255) : null,
            'tax_code' => $taxCode,
            'tax_address' => $taxAddress,
            'province_name' => !empty($data['province']) ? mb_substr($data['province'], 0, 255) : null,
            'legal_representative' => $legalRep,
            'phone' => !empty($data['phone']) ? mb_substr($data['phone'], 0, 50) : null,
            'email' => !empty($data['email']) ? mb_substr($data['email'], 0, 255) : null,
            'website' => !empty($data['website']) ? mb_substr($data['website'], 0, 255) : null,
            'issue_date' => $data['issue_date'] ?? null,
            'main_industry_code' => !empty($data['main_industry_code']) ? mb_substr($data['main_industry_code'], 0, 50) : null,
            'main_industry_text' => !empty($data['main_industry_text']) ? mb_substr($data['main_industry_text'], 0, 500) : null,
            'status' => !empty($data['status']) ? mb_substr($data['status'], 0, 50) : null,
            'last_updated' => $data['announcement_date'] ?? now()->format('Y-m-d'),
            'url_crawl' => '', // Có thể lấy từ PDF file
        ]);

        return $company;
    }

    /**
     * Cập nhật company hiện có
     * Quy tắc: Chỉ cập nhật các trường có giá trị mới, không ghi đè rỗng vào các trường đã có giá trị
     */
    private function updateCompany(Company $company, array $data): void
    {
        $updates = [];

        // Chỉ cập nhật khi data mới có giá trị (không rỗng)
        // Nếu field hiện tại rỗng -> cập nhật
        // Nếu field hiện tại có giá trị -> vẫn cập nhật với giá trị mới (ghi đè)
        // Nếu data mới rỗng -> KHÔNG cập nhật (giữ nguyên giá trị cũ)
        // Validate và truncate các trường dài

        if (!empty($data['company_name'])) {
            $name = $data['company_name'];
            if (mb_strlen($name) > 500) {
                $name = mb_substr($name, 0, 500);
                Log::warning('DKKD PDF Update: Tên công ty quá dài, đã truncate', [
                    'tax_code' => $company->tax_code,
                    'original_length' => mb_strlen($data['company_name']),
                    'truncated_length' => 500
                ]);
            }
            $updates['name'] = $name;
        }

        if (!empty($data['company_name_en'])) {
            $updates['international_name'] = mb_substr($data['company_name_en'], 0, 500);
        }

        if (!empty($data['short_name'])) {
            $updates['short_name'] = mb_substr($data['short_name'], 0, 255);
        }

        if (!empty($data['address'])) {
            $updates['tax_address'] = mb_substr($data['address'], 0, 1000);
        }

        if (!empty($data['province'])) {
            $updates['province_name'] = mb_substr($data['province'], 0, 255);
        }

        if (!empty($data['legal_representative'])) {
            $updates['legal_representative'] = mb_substr($data['legal_representative'], 0, 255);
        }

        if (!empty($data['phone'])) {
            $updates['phone'] = mb_substr($data['phone'], 0, 50);
        }

        if (!empty($data['email'])) {
            $updates['email'] = mb_substr($data['email'], 0, 255);
        }

        if (!empty($data['website'])) {
            $updates['website'] = mb_substr($data['website'], 0, 255);
        }

        if (!empty($data['issue_date'])) {
            $updates['issue_date'] = $data['issue_date'];
        }

        if (!empty($data['main_industry_code'])) {
            $updates['main_industry_code'] = mb_substr($data['main_industry_code'], 0, 50);
        }

        if (!empty($data['main_industry_text'])) {
            $updates['main_industry_text'] = mb_substr($data['main_industry_text'], 0, 500);
        }

        // Luôn cập nhật status và last_updated nếu có giá trị
        if (!empty($data['status'])) {
            $updates['status'] = mb_substr($data['status'], 0, 50);
        }

        if (!empty($data['announcement_date'])) {
            $updates['last_updated'] = $data['announcement_date'];
        }

        if (!empty($updates)) {
            $company->update($updates);
        }
    }

    /**
     * Cập nhật thông tin người đại diện và cổ đông
     */
    private function updatePersons(int $companyId, array $data, ?int $pdfFileId): void
    {
        // Cập nhật người đại diện pháp luật
        if (!empty($data['legal_representative'])) {
            $this->updatePerson([
                'company_id' => $companyId,
                'name' => $data['legal_representative'],
                'id_number' => $data['legal_representative_id'] ?? null,
                'permanent_address' => $data['legal_representative_permanent_address'] ?? null,
                'contact_address' => $data['legal_representative_contact_address'] ?? null,
                'phone' => $data['legal_representative_phone'] ?? null,
                'role' => 'legal_representative',
                'share_percentage' => null,
                'share_value' => null,
                'share_type' => null,
                'start_date' => $data['announcement_date'] ?? null,
                'pdf_file_id' => $pdfFileId,
            ]);
        }

        // Cập nhật cổ đông
        if (!empty($data['shareholders']) && is_array($data['shareholders'])) {
            foreach ($data['shareholders'] as $shareholder) {
                $this->updatePerson([
                    'company_id' => $companyId,
                    'name' => $shareholder['name'] ?? null,
                    'id_number' => $shareholder['id_number'] ?? null,
                    'permanent_address' => $shareholder['permanent_address'] ?? $shareholder['address'] ?? null,
                    'contact_address' => $shareholder['contact_address'] ?? null,
                    'phone' => $shareholder['phone'] ?? null,
                    'role' => 'shareholder',
                    'share_percentage' => $shareholder['share_percentage'] ?? null,
                    'share_value' => $shareholder['share_value'] ?? null,
                    'share_type' => $shareholder['share_type'] ?? null,
                    'start_date' => $data['announcement_date'] ?? null,
                    'pdf_file_id' => $pdfFileId,
                ]);
            }
        }

        // Cập nhật giám đốc/điều hành
        if (!empty($data['directors']) && is_array($data['directors'])) {
            foreach ($data['directors'] as $director) {
                $this->updatePerson([
                    'company_id' => $companyId,
                    'name' => $director['name'] ?? null,
                    'id_number' => $director['id_number'] ?? null,
                    'permanent_address' => $director['permanent_address'] ?? $director['address'] ?? null,
                    'contact_address' => $director['contact_address'] ?? null,
                    'phone' => $director['phone'] ?? null,
                    'role' => 'director',
                    'share_percentage' => null,
                    'share_value' => null,
                    'share_type' => null,
                    'start_date' => $data['announcement_date'] ?? null,
                    'pdf_file_id' => $pdfFileId,
                ]);
            }
        }
    }

    /**
     * Cập nhật hoặc tạo person và link với company
     */
    private function updatePerson(array $params): void
    {
        $name = $params['name'] ?? null;
        if (empty($name)) {
            return;
        }

        $companyId = $params['company_id'];
        $idNumber = $params['id_number'] ?? null;
        $permanentAddress = $params['permanent_address'] ?? null;
        $contactAddress = $params['contact_address'] ?? null;
        $phone = $params['phone'] ?? null;
        $role = $params['role'];
        $sharePercentage = $params['share_percentage'] ?? null;
        $shareValue = $params['share_value'] ?? null;
        $shareType = $params['share_type'] ?? null;
        $startDate = $params['start_date'] ?? null;
        $pdfFileId = $params['pdf_file_id'] ?? null;

        // Tìm hoặc tạo person
        $person = Person::where('full_name', $name)
            ->when($idNumber, function($query) use ($idNumber) {
                $query->where('id_number', $idNumber);
            })
            ->first();

        if (!$person) {
            $person = Person::create([
                'full_name' => $name,
                'id_number' => $idNumber,
                'permanent_address' => $permanentAddress,
                'contact_address' => $contactAddress,
                'phone' => $phone,
            ]);
        } else {
            // Cập nhật thông tin: chỉ cập nhật khi có giá trị mới, không ghi đè rỗng
            $updates = [];
            if (!empty($idNumber)) {
                $updates['id_number'] = $idNumber;
            }
            if (!empty($permanentAddress)) {
                $updates['permanent_address'] = $permanentAddress;
            }
            if (!empty($contactAddress)) {
                $updates['contact_address'] = $contactAddress;
            }
            if (!empty($phone)) {
                $updates['phone'] = $phone;
            }
            if (!empty($updates)) {
                $person->update($updates);
            }
        }

        // Tạo hoặc cập nhật relation (tránh duplicate)
        $companyPerson = CompanyPerson::where('company_info_id', $companyId)
            ->where('person_id', $person->id)
            ->where('role', $role)
            ->where('start_date', $startDate)
            ->first();

        if (!$companyPerson) {
            CompanyPerson::create([
                'company_info_id' => $companyId,
                'person_id' => $person->id,
                'role' => $role,
                'share_percentage' => $sharePercentage,
                'share_value' => $shareValue,
                'share_type' => $shareType,
                'start_date' => $startDate,
                'source_pdf_file_id' => $pdfFileId,
            ]);
        } else {
            // Cập nhật nếu có thay đổi về vốn góp
            $updates = [];
            if ($sharePercentage !== null && $companyPerson->share_percentage != $sharePercentage) {
                $updates['share_percentage'] = $sharePercentage;
            }
            if ($shareValue !== null && $companyPerson->share_value != $shareValue) {
                $updates['share_value'] = $shareValue;
            }
            if ($shareType !== null && $companyPerson->share_type != $shareType) {
                $updates['share_type'] = $shareType;
            }
            if (!empty($updates)) {
                $companyPerson->update($updates);
            }
        }
    }

    /**
     * Link PDF files từ company_log vào company_pdf_files
     * 
     * @param int $limit Số lượng tối đa để xử lý mỗi lần
     * @return array Kết quả
     */
    public function linkPdfFilesFromCompanyLog(int $limit = 50): array
    {
        // Lấy danh sách crawl_dkkdgovvn_log có PDF đã tải lên GCS
        // Mỗi record có 1 PDF riêng (pdf_path) để phản ánh việc tải tài liệu PDF vào Google Cloud
        // Tạo CompanyPdfFile mới dựa trên tax_code và file_path
        $companyLogs = CrawlDkkdgovvnLog::where('pdf_status', 'completed')
            ->whereNotNull('pdf_path')
            ->where('pdf_path', 'LIKE', 'http%') // Chỉ lấy URL từ GCS
            ->whereNotNull('tax_code')
            ->where('tax_code', '!=', '')
            ->orderBy('pdf_downloaded_at', 'asc')
            ->limit($limit)
            ->get();

        // Log để debug
        $totalCompleted = CrawlDkkdgovvnLog::where('pdf_status', 'completed')
            ->whereNotNull('pdf_path')
            ->where('pdf_path', 'LIKE', 'http%')
            ->whereNotNull('tax_code')
            ->where('tax_code', '!=', '')
            ->count();
        
        // Kiểm tra xem đã có CompanyPdfFile với cùng file_path chưa
        $totalAlreadyLinked = 0;
        foreach ($companyLogs as $log) {
            $exists = CompanyPdfFile::where('file_path', $log->pdf_path)
                ->orWhere('file_url', $log->pdf_path)
                ->exists();
            if ($exists) {
                $totalAlreadyLinked++;
            }
        }
        
        // Lọc ra các record chưa có trong company_pdf_files
        $companyLogs = $companyLogs->filter(function($log) {
            return !CompanyPdfFile::where('file_path', $log->pdf_path)
                ->orWhere('file_url', $log->pdf_path)
                ->exists();
        });
        
        // Debug: Kiểm tra số lượng records theo crawl_status
        $totalPendingStatus = CrawlDkkdgovvnLog::where('pdf_status', 'completed')
            ->whereNotNull('pdf_path')
            ->where('pdf_path', 'LIKE', 'http%')
            ->whereNotNull('tax_code')
            ->where('tax_code', '!=', '')
            ->where(function($q) {
                $q->whereNull('crawl_status')
                  ->orWhere('crawl_status', 'pending');
            })
            ->count();
        
        $totalCompletedStatus = CrawlDkkdgovvnLog::where('pdf_status', 'completed')
            ->whereNotNull('pdf_path')
            ->where('pdf_path', 'LIKE', 'http%')
            ->whereNotNull('tax_code')
            ->where('tax_code', '!=', '')
            ->where('crawl_status', 'completed')
            ->count();

        Log::info('DKKD PDF Update: Kiểm tra crawl_dkkdgovvn_log để link', [
            'total_completed_with_url' => $totalCompleted,
            'total_pending_crawl_status' => $totalPendingStatus,
            'total_completed_crawl_status' => $totalCompletedStatus,
            'total_already_linked' => $totalAlreadyLinked,
            'found_to_link' => $companyLogs->count(),
        ]);

        if ($companyLogs->isEmpty()) {
            return [
                'success' => true,
                'message' => 'Không có PDF nào cần link',
                'total' => 0,
                'linked' => 0,
                'errors' => [],
            ];
        }

        $linked = 0;
        $errors = [];

        foreach ($companyLogs as $log) {
            try {
                // Kiểm tra file có tồn tại không
                $pdfPath = $log->pdf_path;
                
                // Nếu là URL, không cần kiểm tra file_exists
                if (filter_var($pdfPath, FILTER_VALIDATE_URL)) {
                    // URL từ GCS, OK
                } elseif (!file_exists($pdfPath)) {
                    // Thử tìm file với pattern dangkymoi-{tax_code}.pdf
                    $alternativePath = storage_path('app/pdfs/dangkymoi-' . $log->tax_code . '.pdf');
                    if (file_exists($alternativePath)) {
                        $pdfPath = $alternativePath;
                        $log->update(['pdf_path' => $pdfPath]);
                    } else {
                        throw new \Exception("File PDF không tồn tại: {$log->pdf_path}");
                    }
                }

                // Lấy file size (nếu là URL thì không lấy được)
                $fileSize = null;
                if (!filter_var($pdfPath, FILTER_VALIDATE_URL) && file_exists($pdfPath)) {
                    $fileSize = filesize($pdfPath);
                }

                // Tạo record trong company_pdf_files (chỉ dùng cho company_info, không link với company_log)
                // Lưu trữ file PDF thực cho company_info, không lưu trạng thái parse
                $pdfFile = CompanyPdfFile::create([
                    'tax_code' => $log->tax_code,
                    'file_name' => basename(parse_url($pdfPath, PHP_URL_PATH) ?: $pdfPath),
                    'file_path' => $pdfPath,
                    'file_url' => filter_var($pdfPath, FILTER_VALIDATE_URL) ? $pdfPath : null,
                    'announcement_type' => $log->announcement_type,
                    'file_size' => $fileSize,
                    'announcement_date' => $log->created_at->format('Y-m-d'),
                ]);
                
                // Set crawl_status = 'pending' trong company_log để đánh dấu chưa parse
                // (nếu chưa có crawl_status hoặc đang null)
                if (empty($log->crawl_status)) {
                    $log->update([
                        'crawl_status' => 'pending',
                    ]);
                }

                // Tìm company_info nếu có
                $company = Company::where('tax_code', $log->tax_code)->first();
                if ($company) {
                    $pdfFile->update(['company_info_id' => $company->id]);
                }

                $linked++;

            } catch (\Exception $e) {
                $errors[] = [
                    'tax_code' => $log->tax_code,
                    'pdf_path' => $log->pdf_path,
                    'error' => $e->getMessage(),
                ];

                Log::error('DKKD PDF Update: Lỗi khi link PDF file', [
                    'tax_code' => $log->tax_code,
                    'pdf_path' => $log->pdf_path,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return [
            'success' => true,
            'total' => $companyLogs->count(),
            'linked' => $linked,
            'errors' => $errors,
        ];
    }

    /**
     * Tìm hoặc tạo CompanyPdfFile từ company_log
     * 
     * @param CrawlDkkdgovvnLog $companyLog
     * @return CompanyPdfFile|null
     */
    private function findOrCreatePdfFile(CrawlDkkdgovvnLog $companyLog): ?CompanyPdfFile
    {
        try {
            // Tìm CompanyPdfFile đã tồn tại với cùng file_path
            $pdfFile = CompanyPdfFile::where('file_path', $companyLog->pdf_path)
                ->orWhere('file_url', $companyLog->pdf_path)
                ->first();

            if ($pdfFile) {
                return $pdfFile;
            }

            // Tạo mới CompanyPdfFile nếu chưa có
            $pdfPath = $companyLog->pdf_path;
            
            // Lấy file size (nếu là URL thì không lấy được)
            $fileSize = null;
            if (!filter_var($pdfPath, FILTER_VALIDATE_URL) && file_exists($pdfPath)) {
                $fileSize = filesize($pdfPath);
            }

            $pdfFile = CompanyPdfFile::create([
                'tax_code' => $companyLog->tax_code ?? '',
                'file_name' => basename(parse_url($pdfPath, PHP_URL_PATH) ?: $pdfPath),
                'file_path' => $pdfPath,
                'file_url' => filter_var($pdfPath, FILTER_VALIDATE_URL) ? $pdfPath : null,
                'announcement_type' => $companyLog->announcement_type,
                'file_size' => $fileSize,
                'announcement_date' => $companyLog->created_at->format('Y-m-d'),
            ]);

            // Tìm company_info nếu có và link ngay
            if ($companyLog->tax_code) {
                $company = Company::where('tax_code', $companyLog->tax_code)->first();
                if ($company) {
                    $pdfFile->update(['company_info_id' => $company->id]);
                }
            }

            return $pdfFile;

        } catch (\Exception $e) {
            Log::error('DKKD PDF Update: Lỗi khi tìm/tạo CompanyPdfFile', [
                'company_log_id' => $companyLog->id,
                'pdf_path' => $companyLog->pdf_path,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }
}

