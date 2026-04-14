<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\Http\Controllers\Admin\HsctvnComController;
use App\Helpers\CrawlHelper;
use App\Models\CrawlHsctvncomLog;

class CrawlHsctvnDetailMulti implements ShouldQueue {
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $urls;
    public  $tries = 2; // Số lần thử lại

    public function __construct($urls){
        $this->urls  = $urls;
    }

    public function handle()
    {
        try {
            $dataCrawls = CrawlHelper::getMultiHtmlByNodeJS($this->urls);

            // Tối ưu: Load tất cả company_log records trong 1 query thay vì query từng URL
            $companyLogs = CrawlHsctvncomLog::whereIn('url_crawl', $this->urls)
                ->select('id', 'url_crawl')
                ->get()
                ->keyBy('url_crawl'); // Key by url_crawl để dễ lookup
            
            if (empty($dataCrawls)) {
                // Cập nhật status failed cho các URL không crawl được
                // Tối ưu: Batch update thay vì update từng record
                $failedIds = [];
                foreach ($this->urls as $url) {
                    if (isset($companyLogs[$url])) {
                        $failedIds[] = $companyLogs[$url]->id;
                    }
                }
                
                if (!empty($failedIds)) {
                    CrawlHsctvncomLog::whereIn('id', $failedIds)->update([
                        'crawl_status' => 'failed',
                        'crawl_error' => 'Không thể crawl dữ liệu từ URL',
                        'updated_at' => now(),
                    ]);
                }
                
                throw new \Exception('Không thể crawl dữ liệu từ danh sách URLs');
            }

            foreach ($dataCrawls as $url => $dataHtml) {
                $companyLog = $companyLogs[$url] ?? null;
                $companyLogId = $companyLog ? $companyLog->id : null;

                try {
                    // Kiểm tra HTML có hợp lệ không (do script Node.js trả về)
                    if (empty($dataHtml) || strlen($dataHtml) < 100) {
                        $errorMessage = 'Script Node.js trả về HTML rỗng hoặc quá ngắn (length: ' . strlen($dataHtml) . ')';
                        
                        // Cập nhật status failed ngay lập tức
                        if ($companyLogId) {
                            CrawlHsctvncomLog::updateItem($companyLogId, [
                                'crawl_status' => 'failed',
                                'crawl_error' => $errorMessage,
                            ]);
                        }
                        
                        \Log::warning('Script Node.js không crawl được HTML từ URL', [
                            'url' => $url,
                            'html_length' => strlen($dataHtml),
                            'company_log_id' => $companyLogId,
                        ]);
                        
                        // Bỏ qua URL này và tiếp tục với URL tiếp theo
                        continue;
                    }

                    // Lưu ý: Status đã được cập nhật thành 'crawling' ngay sau khi dispatch job
                    // trong processPendingUrls() để tránh trùng lặp khi queue worker chưa xử lý kịp

                    $dataCrawl = HsctvnComController::getDetail($url, $dataHtml);
                    
                    // Kiểm tra xem có parse được dữ liệu cơ bản không
                    if (empty($dataCrawl['name']) && empty($dataCrawl['tax_code'])) {
                        throw new \Exception('Không parse được dữ liệu từ HTML (thiếu cả tên và mã số thuế)');
                    }

                    $idCompany = HsctvnComController::insertCompany($dataCrawl, $url, $companyLogId);

                    // insertCompany sẽ tự cập nhật status thành completed hoặc failed
                    if (empty($idCompany) && $companyLogId) {
                        // Nếu không có idCompany và không có exception, có thể là công ty đã tồn tại
                        // Status đã được cập nhật trong insertCompany
                    }
                } catch (\Exception $e) {
                    // Cập nhật status failed khi có lỗi
                    if ($companyLogId) {
                        CrawlHsctvncomLog::updateItem($companyLogId, [
                            'crawl_status' => 'failed',
                            'crawl_error' => $e->getMessage(),
                        ]);
                    }
                    // Tiếp tục với URL tiếp theo thay vì thất bại toàn bộ job
                    \Log::warning('Lỗi khi crawl URL từ hsctvn.com', [
                        'url' => $url,
                        'error' => $e->getMessage(),
                        'company_log_id' => $companyLogId,
                        'html_length' => isset($dataHtml) ? strlen($dataHtml) : 0,
                    ]);
                    continue;
                }
            }
        } catch (\Exception $e) {
            // Ghi log lỗi tổng quát nếu cần
            \Log::error('Lỗi trong job CrawlHsctvnDetailMulti: ' . $e->getMessage());
            throw $e; // Ném lại ngoại lệ để job thất bại và Supervisor xử lý
        }
    }
}

