<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\ChatGptController;
use Intervention\Image\ImageManagerStatic;
use App\Helpers\Charactor;
use App\Helpers\Upload;
use App\Helpers\Url;
use Illuminate\Support\Facades\Http;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use App\Models\Seo;
use App\Models\Post;
use App\Models\Exchange;
use App\Models\ExchangeTag;
use App\Models\Crawl;
use App\Models\SystemFile;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use App\Helpers\CrawlHelper;
use App\Models\RelationSeoCompanyInfo;
use App\Models\Company;
use App\Models\RelationCompanyInfoIndustryInfo;
use App\Models\CrawlHsctvncomLog;
use App\Models\CrawlHsctvncomListLog;
use Carbon\Carbon;
use App\Http\Controllers\Admin\CompanyController;

use App\Jobs\CrawlHsctvnDetailMulti;

class HsctvnComController extends Controller {

    public static function handleCrawlList($pageStart, $pageEnd = '') {
        if (empty($pageEnd)) {
            $pageEnd = $pageStart;
        }

        // Xác định lại thứ tự để crawl từ trang lớn đến trang nhỏ
        $start = max($pageStart, $pageEnd);
        $end = min($pageStart, $pageEnd);

        $totalUrls = 0;
        $errorPages = [];
        
        for ($i = $start; $i >= $end; --$i) {
            $urlList = "https://hsctvn.com/page-{$i}";
            $errorInfo = null;

            try {
                $urls = HsctvnComController::crawlList($urlList, $errorInfo);

                // Nếu rỗng hoặc có lỗi thì thử lại 1 lần nữa
                if (empty($urls) || !is_array($urls) || !empty($errorInfo)) {
                    // Delay nhẹ để tránh spam server
                    sleep(1); 
                    $errorInfo = null; // Reset error info
                    $urls = HsctvnComController::crawlList($urlList, $errorInfo);
                }

                if (!empty($urls) && is_array($urls)) {
                    // Tối ưu: Batch check duplicates thay vì query từng URL
                    // Lấy tất cả URLs đã tồn tại trong 1 query
                    $existingUrls = CrawlHsctvncomLog::whereIn('url_crawl', $urls)
                        ->pluck('url_crawl')
                        ->toArray();
                    
                    // Chỉ insert các URL chưa tồn tại
                    $newUrls = array_diff($urls, $existingUrls);
                    
                    if (!empty($newUrls)) {
                        // Batch insert để giảm số lượng queries
                        $insertData = [];
                        foreach ($newUrls as $url) {
                            $insertData[] = [
                                'url_crawl' => $url,
                                'crawl_status' => 'pending',
                                'notes' => "Crawled from page {$i}",
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
                        }
                        
                        // Chia nhỏ batch insert để tránh query quá lớn (mỗi batch 100 records)
                        $chunks = array_chunk($insertData, 100);
                        foreach ($chunks as $chunk) {
                            CrawlHsctvncomLog::insert($chunk);
                        }
                        
                        $totalUrls += count($newUrls);
                    }
                    echo "✅ Trang {$i}: Đã lưu " . count($urls) . " URLs (mới: " . count($newUrls) . ") vào crawl_hsctvncom_log\n";
                } else {
                    // Không tìm thấy doanh nghiệp hoặc có lỗi - lưu vào log
                    $errorType = 'no_companies';
                    $errorMessage = 'Không tìm thấy doanh nghiệp nào ở trang này';
                    
                    if (!empty($errorInfo)) {
                        $errorType = $errorInfo['type'] ?? 'unknown_error';
                        $errorMessage = $errorInfo['message'] ?? 'Lỗi không xác định';
                    }
                    
                    // Kiểm tra xem đã có log cho trang này chưa
                    $existingLog = CrawlHsctvncomListLog::where('page_number', $i)->first();
                    
                    if ($existingLog) {
                        // Cập nhật log cũ
                        CrawlHsctvncomListLog::updateItem($existingLog->id, [
                            'error_type' => $errorType,
                            'error_message' => $errorMessage,
                            'html_response' => $errorInfo['html'] ?? null,
                            'html_length' => $errorInfo['html_length'] ?? null,
                            'retry_count' => $existingLog->retry_count + 1,
                            'last_retry_at' => now(),
                            'status' => 'pending',
                            'updated_at' => now(),
                        ]);
                    } else {
                        // Tạo log mới
                        CrawlHsctvncomListLog::insertItem([
                            'page_number' => $i,
                            'page_url' => $urlList,
                            'error_type' => $errorType,
                            'error_message' => $errorMessage,
                            'html_response' => $errorInfo['html'] ?? null,
                            'html_length' => $errorInfo['html_length'] ?? null,
                            'retry_count' => 0,
                            'status' => 'pending',
                            'notes' => 'Lỗi khi crawl list - cần retry sau',
                        ]);
                    }
                    
                    $errorPages[] = $i;
                    echo "⚠️  Trang {$i}: " . $errorMessage . " - Đã lưu vào log để xử lý sau\n";
                    
                    // Log chi tiết vào file
                    Log::warning('HSCTVN Crawl List: Không tìm thấy doanh nghiệp hoặc có lỗi', [
                        'page_number' => $i,
                        'page_url' => $urlList,
                        'error_type' => $errorType,
                        'error_message' => $errorMessage,
                        'html_length' => $errorInfo['html_length'] ?? null,
                    ]);
                }
            } catch (\Exception $e) {
                // Lỗi exception - lưu vào log
                $errorType = 'exception';
                $errorMessage = 'Exception: ' . $e->getMessage();
                
                $existingLog = CrawlHsctvncomListLog::where('page_number', $i)->first();
                
                if ($existingLog) {
                    CrawlHsctvncomListLog::updateItem($existingLog->id, [
                        'error_type' => $errorType,
                        'error_message' => $errorMessage,
                        'retry_count' => $existingLog->retry_count + 1,
                        'last_retry_at' => now(),
                        'status' => 'pending',
                        'updated_at' => now(),
                    ]);
                } else {
                    CrawlHsctvncomListLog::insertItem([
                        'page_number' => $i,
                        'page_url' => $urlList,
                        'error_type' => $errorType,
                        'error_message' => $errorMessage,
                        'retry_count' => 0,
                        'status' => 'pending',
                        'notes' => 'Exception khi crawl list - cần retry sau',
                    ]);
                }
                
                $errorPages[] = $i;
                echo "❌ Trang {$i}: Exception - " . $e->getMessage() . " - Đã lưu vào log\n";
                
                Log::error('HSCTVN Crawl List: Exception', [
                    'page_number' => $i,
                    'page_url' => $urlList,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }
            
            sleep(1);
        }
        
        echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "📊 TỔNG KẾT:\n";
        echo "   • Tổng URLs đã lưu: " . number_format($totalUrls) . "\n";
        if (!empty($errorPages)) {
            echo "   • Số trang bị lỗi: " . count($errorPages) . "\n";
            echo "   • Các trang bị lỗi: " . implode(', ', $errorPages) . "\n";
            echo "   • Đã lưu log vào bảng crawl_hsctvncom_list_log để xử lý sau\n";
        }
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    }


    /**
     * Crawl danh sách URLs từ trang list của hsctvn.com
     * 
     * @param string $urlList URL của trang list (ví dụ: https://hsctvn.com/page-1)
     * @param array|null $errorInfo Mảng để trả về thông tin lỗi chi tiết (pass by reference)
     * @return array|string Mảng URLs hoặc string lỗi
     */
    public static function crawlList($urlList, &$errorInfo = null) {
        $response = [];
        $errorInfo = null;

        if(!$urlList) {
            $errorInfo = [
                'type' => 'invalid_url',
                'message' => 'URL không hợp lệ',
            ];
            return [];
        }

        try {
            // Hàm lấy html - xử lý nhiều công cụ
            $html = CrawlHelper::getHtml($urlList);

            if (!$html || is_array($html)) {
                // CrawlHelper::getHtml có thể trả về array với error
                if (is_array($html) && isset($html['error'])) {
                    $errorInfo = [
                        'type' => 'html_fetch_error',
                        'message' => $html['error'],
                        'html' => null,
                        'html_length' => 0,
                    ];
                } else {
                    $errorInfo = [
                        'type' => 'html_empty',
                        'message' => 'Không thể lấy HTML từ URL hoặc HTML rỗng',
                        'html' => null,
                        'html_length' => 0,
                    ];
                }
                return [];
            }

            // Kiểm tra độ dài HTML (quá ngắn có thể là lỗi)
            $htmlLength = strlen($html);
            if ($htmlLength < 500) {
                $errorInfo = [
                    'type' => 'html_too_short',
                    'message' => "HTML quá ngắn ({$htmlLength} bytes) - có thể là trang lỗi hoặc redirect",
                    'html' => substr($html, 0, 1000), // Lưu 1000 ký tự đầu để debug
                    'html_length' => $htmlLength,
                ];
                return [];
            }

            // Dùng DomCrawler để parse nội dung
            try {
                $crawler = new Crawler($html);
            } catch (\Exception $e) {
                $errorInfo = [
                    'type' => 'parse_error',
                    'message' => 'Lỗi khi parse HTML: ' . $e->getMessage(),
                    'html' => substr($html, 0, 1000),
                    'html_length' => $htmlLength,
                ];
                return [];
            }

            // Lấy danh sách url
            $nodeCount = $crawler->filter('ul.hsdn li h3 a')->count();
            
            if ($nodeCount == 0) {
                // Kiểm tra xem có phải trang lỗi không
                $hasErrorStructure = $crawler->filter('body')->count() > 0 && 
                                    (strpos($html, '404') !== false || 
                                     strpos($html, 'error') !== false ||
                                     strpos($html, 'not found') !== false);
                
                $errorInfo = [
                    'type' => 'no_companies',
                    'message' => "Không tìm thấy doanh nghiệp nào (0 nodes) - " . 
                                ($hasErrorStructure ? 'Có thể là trang lỗi 404' : 'Trang có thể trống hoặc cấu trúc HTML thay đổi'),
                    'html' => substr($html, 0, 2000), // Lưu 2000 ký tự để debug
                    'html_length' => $htmlLength,
                ];
                return [];
            }

            // Parse URLs
            $crawler->filter('ul.hsdn li h3 a')->each(function (Crawler $node) use (&$response) {
                $href = $node->attr('href');
                if (!empty($href)) {
                    $url = strpos($href, 'http') === 0 ? $href : 'https://hsctvn.com/' . ltrim($href, '/');
                    $response[] = $url;
                }
            });

            // Nếu không parse được URL nào mặc dù có nodes
            if (empty($response) && $nodeCount > 0) {
                $errorInfo = [
                    'type' => 'parse_url_error',
                    'message' => "Tìm thấy {$nodeCount} nodes nhưng không parse được URL nào - có thể cấu trúc HTML thay đổi",
                    'html' => substr($html, 0, 2000),
                    'html_length' => $htmlLength,
                ];
                return [];
            }

            return $response;

        } catch (\Exception $e) {
            $errorInfo = [
                'type' => 'exception',
                'message' => 'Exception: ' . $e->getMessage(),
                'html' => isset($html) ? substr($html, 0, 1000) : null,
                'html_length' => isset($html) ? strlen($html) : 0,
            ];
            
            Log::error('HSCTVN Crawl List: Exception trong crawlList', [
                'url' => $urlList,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return [];
        }
    }

    public static function getDetail($url, $html)
    {
        // Kiểm tra HTML có hợp lệ không
        if (empty($html) || strlen($html) < 100) {
            throw new \Exception('HTML không hợp lệ hoặc quá ngắn');
        }

        // Parse bằng DomCrawler
        $crawler = new Crawler($html);

        // Kiểm tra xem có element ul.hsct không (cấu trúc chính của trang)
        $hasValidStructure = $crawler->filter('ul.hsct')->count() > 0;
        
        // Lấy tiêu đề h1
        $title = '';
        if ($crawler->filter('h1')->count() > 0) {
            $title = trim($crawler->filter('h1')->first()->text());
        }

        // Khởi tạo response
        $response = [
            'name'                      => $title,
            'international_name'        => '',
            'short_name'                => '',
            'tax_code'                  => '',
            'tax_address'               => '',
            'legal_representative'      => '',
            'phone'                     => '',
            'email'                     => '',
            'website'                   => '',
            'province_code'             => '',
            'province_name'             => '',
            'issue_date'                => '',
            'main_industry_code'        => '',
            'main_industry_text'        => '',
            'status'                    => '',
            'last_updated'              => '',
            'url_crawl'                 => $url,
            'company_industries'        => [],
        ];

        // Nếu không có cấu trúc hợp lệ, log và trả về response rỗng
        if (!$hasValidStructure) {
            Log::warning('HTML không có cấu trúc hợp lệ (thiếu ul.hsct)', [
                'url' => $url,
                'title' => $title,
                'html_length' => strlen($html),
            ]);
            return $response;
        }

        // Lấy thông tin từ các thẻ li trong ul.hsct
        $crawler->filter('ul.hsct li')->each(function (Crawler $node) use (&$response) {
            $icon = $node->filter('i.fa')->count() > 0 ? $node->filter('i.fa')->attr('class') : '';
            $text = trim($node->text());

            if (str_contains($text, '☷ Tên quốc tế:')) {
                $response['international_name'] = trim(str_replace('☷ Tên quốc tế:', '', $text));
            } elseif (str_contains($text, '☷ Tên viết tắt:')) {
                $response['short_name'] = trim(str_replace('☷ Tên viết tắt:', '', $text));
            } elseif (str_contains($icon, 'fa-hashtag')) {
                $taxCode = trim(str_replace('Mã số thuế:', '', $text));
                $response['tax_code'] = $taxCode;
            } elseif (str_contains($icon, 'fa-map-marker')) {
                $response['tax_address'] = trim(str_replace('Địa chỉ thuế:', '', $text));
            } elseif (str_contains($icon, 'fa-user-o')) {
                $response['legal_representative'] = trim(str_replace('Đại diện pháp luật:', '', $node->filter('a')->count() > 0 ? $node->filter('a')->text() : $text));
            } elseif (str_contains($icon, 'fa-phone')) {
                $response['phone'] = str_replace(['Điện thoại:', ' ', '.'], '', $text);
            } elseif (str_contains($icon, 'fa-envelope-o')) {
                $response['email'] = trim(str_replace('Email:', '', $text));
            } elseif (str_contains($icon, 'fa-calendar')) {
                $response['issue_date'] = trim(str_replace('Ngày cấp:', '', $node->filter('a')->count() > 0 ? $node->filter('a')->text() : $text));
            } elseif (str_contains($icon, 'fa-anchor')) {
                $industryText = $node->filter('a')->count() > 0 ? $node->filter('a')->text() : '';
                $industryCode = preg_match('/industry-(\d+)/', $node->filter('a')->attr('href'), $matches) ? $matches[1] : '';
                $response['main_industry_text'] = trim(str_replace('Ngành nghề chính:', '', $industryText));
                $response['main_industry_code'] = $industryCode;
            } elseif (str_contains($icon, 'fa-info')) {
                $response['status'] = trim(str_replace('Trạng thái:', '', $text));
            } elseif (str_contains($icon, 'fa-clock-o')) {
                $lastUpdated = $node->filter('i')->count() > 1 ? trim($node->filter('i')->last()->text()) : '';
                $response['last_updated'] = trim(str_replace('Cập nhật lần cuối vào', '', $lastUpdated));
            }elseif (str_contains($icon, 'fa-question-circle')) {
                $response['notes'] = $text;
            }
        });

        // Lấy danh sách ngành nghề kinh doanh
        $crawler->filter('ul.hsdn li div div')->each(function (Crawler $node) use (&$response) {
            $code = $node->filter('span')->count() > 0 ? trim($node->filter('span')->text()) : '';
            $text = $node->filter('a')->count() > 0 ? trim($node->filter('a')->text()) : '';
            if ($code && $text) {
                $response['company_industries'][] = [
                    'code' => $code,
                    'text' => $text,
                ];
            }
        });

        // Log nếu không parse được tax_code nhưng có title (có thể là trang hợp lệ nhưng thiếu dữ liệu)
        if (empty($response['tax_code']) && !empty($response['name'])) {
            Log::warning('Không parse được tax_code từ URL', [
                'url' => $url,
                'name' => $response['name'],
                'has_structure' => $hasValidStructure,
            ]);
        }

        return $response;
    }

    public static function insertCompany($dataCrawl, $url, $companyLogId = null){
        // Kiểm tra tax_code đã tồn tại trong bảng company_info hay chưa
        $taxCode = $dataCrawl['tax_code'] ?? null;
        $companyName = $dataCrawl['name'] ?? null;
        
        // Kiểm tra dữ liệu cơ bản
        if (empty($taxCode)) {
            $errorMessage = 'Dữ liệu crawl thiếu tax_code';
            
            // Nếu có tên công ty nhưng không có tax_code, có thể là trang không có dữ liệu hoặc cấu trúc HTML thay đổi
            if (!empty($companyName)) {
                $errorMessage .= ' (Có tên công ty: ' . $companyName . ' nhưng không có mã số thuế)';
            } else {
                $errorMessage .= ' (Không parse được dữ liệu từ URL)';
            }
            
            // Cập nhật company_log nếu có
            if ($companyLogId) {
                CrawlHsctvncomLog::updateItem($companyLogId, [
                    'crawl_status' => 'failed',
                    'crawl_error' => $errorMessage,
                    'company_name' => $companyName, // Lưu tên nếu có để dễ debug
                ]);
            }
            
            Log::warning('Không thể insert công ty vì thiếu tax_code', [
                'url' => $url,
                'company_name' => $companyName,
                'company_log_id' => $companyLogId,
            ]);
            
            throw new \Exception($errorMessage);
        }

        $existingCompany = Company::where('tax_code', $taxCode)->first();
        if ($existingCompany) {
            // Cập nhật company với logic làm đầy dữ liệu
            return self::updateCompanyWithEnrichment($existingCompany, $dataCrawl, $url, $companyLogId);
        }

        $idParent = 83715;
        $title = $dataCrawl['name'] ?? null;
        $taxCode = $dataCrawl['tax_code'] ?? null;
        $taxAddress = $dataCrawl['tax_address'] ?? null;

        if (empty($title) || empty($taxCode)) {
            throw new \Exception('Dữ liệu crawl thiếu title hoặc tax_code');
        }

        $seoTitle = $taxCode . ' - ' . $title;
        $seoDescription = "$title - Mã số thuế $taxCode - Địa chỉ $taxAddress. Thông tin chi tiết về $title, bao gồm mã số thuế, ngày cấp, ngày đóng MST, tên chính thức, tên quốc tế, tên giao dịch, tên viết tắt, trạng thái hoạt động, ngày thành lập, vốn điều lệ, số điện thoại, email, fax, website. Tìm hiểu loại hình doanh nghiệp, nơi đăng ký quản lý, địa chỉ trụ sở, nơi nộp thuế, địa chỉ nhận thông báo thuế, số quyết định thành lập, ngày cấp quyết định, cơ quan cấp phép, giấy phép kinh doanh, ngày nhận tờ khai, thời điểm bắt đầu/kết thúc năm tài chính, mã số hiện thời, ngày hoạt động, hình thức thanh toán, phương pháp tính thuế. Thông tin người đại diện pháp luật (họ tên, năm sinh, giấy tờ tùy thân, địa chỉ), giám đốc, kế toán trưởng, và ngành nghề kinh doanh chính của $title. Dữ liệu chuẩn quốc gia, cập nhật nhanh tại Hợp Tác Kinh Doanh!";
        $slug = Charactor::convertStrToUrl($title).'-'.Charactor::randomString(10);

        // Build slug_full với hậu tố ngẫu nhiên để tránh trùng (thay vì dùng checkSlugFullUnique)
        $slugFullBase = 'danh-ba-doanh-nghiep/'.$slug;
        $randomSuffix = '-' . Charactor::randomString(10);
        $slugFull = $slugFullBase . $randomSuffix;

        // Insert vào bảng seo
        $idSeo = Seo::insertQuick([
            'title' => $title,
            'description' => $seoDescription,
            'level' => 2,
            'parent' => $idParent,
            'seo_title' => $seoTitle,
            'seo_description' => $seoDescription,
            'slug' => $slug,
            'slug_full' => $slugFull,
            'type' => 'company_info',
            'rating_author_name' => 1,
            'rating_author_star' => 5,
            'rating_aggregate_count' => rand(10, 2200),
            'rating_aggregate_star' => '4.' . rand(4, 8),
            'language' => 'vi',
        ]);

        if (empty($idSeo)) {
            throw new \Exception('Không thể insert vào bảng seo cho công ty: ' . $title);
        }

        // Chuẩn bị dữ liệu cho bảng company_info
        $insertCompany = ['seo_id' => $idSeo];
        foreach ($dataCrawl as $key => $rowData) {
            if ($key != 'company_industries') {
                if ($key == 'issue_date') {
                    // Convert ngày tháng từ DD/MM/YYYY sang YYYY-MM-DD
                    $insertCompany[$key] = !empty($rowData) ? Carbon::createFromFormat('d/m/Y', $rowData)->format('Y-m-d') : null;
                } else {
                    $insertCompany[$key] = $rowData;
                }
            }
        }

        // thêm phần province_code và province_text
        $addData    = CompanyController::determineProvince($insertCompany['tax_address']);
        $insertCompany = array_merge($insertCompany, $addData);
        
        // Insert vào bảng company_info
        $idCompany = Company::insertItem($insertCompany);

        if (empty($idCompany)) {
            throw new \Exception('Không thể insert vào bảng company_info cho công ty: ' . $title);
        }

        // Insert ngành nghề phụ (nếu có)
        if (!empty($dataCrawl['company_industries']) && is_array($dataCrawl['company_industries'])) {
            foreach ($dataCrawl['company_industries'] as $industry) {
                RelationCompanyInfoIndustryInfo::insertItem([
                    'company_info_id'   => $idCompany,
                    'industry_code'     => $industry['code'],
                ]);
            }
        }

        // Insert vào bảng quan hệ seo_company_info
        RelationSeoCompanyInfo::insertItem([
            'seo_id' => $idSeo,
            'company_info_id' => $idCompany,
        ]);

        // Cập nhật company_log sau khi insert thành công
        if ($companyLogId) {
            CrawlHsctvncomLog::updateItem($companyLogId, [
                'crawl_status' => 'completed',
                'tax_code' => $taxCode,
                'company_name' => $title,
                'notes' => "Công ty mới được tạo từ hsctvn.com - ID: {$idCompany}",
            ]);
        }

        return $idCompany;
    }

    /**
     * Cập nhật company với logic làm đầy dữ liệu
     * Nguyên tắc: Chỉ cập nhật các field có giá trị, không ghi đè bằng giá trị rỗng
     * 
     * @param Company $company Company đã tồn tại
     * @param array $dataCrawl Dữ liệu crawl từ hsctvn.com
     * @param string $url URL crawl
     * @param int|null $companyLogId ID của CrawlHsctvncomLog
     * @return int ID của company
     */
    public static function updateCompanyWithEnrichment($company, $dataCrawl, $url, $companyLogId = null) {
        $taxCode = $dataCrawl['tax_code'] ?? null;
        $updatedFields = [];
        $hasUpdates = false;

        try {
            // 1. Cập nhật thông tin cơ bản - chỉ update khi có giá trị
            $updateData = [];
            
            // Tên công ty
            if (!empty($dataCrawl['name']) && (empty($company->name) || mb_strlen($dataCrawl['name']) > mb_strlen($company->name))) {
                $updateData['name'] = mb_substr($dataCrawl['name'], 0, 255);
                $updatedFields[] = 'name';
            }
            
            // Tên quốc tế
            if (!empty($dataCrawl['international_name']) && (empty($company->international_name) || mb_strlen($dataCrawl['international_name']) > mb_strlen($company->international_name))) {
                $updateData['international_name'] = mb_substr($dataCrawl['international_name'], 0, 255);
                $updatedFields[] = 'international_name';
            }
            
            // Tên viết tắt
            if (!empty($dataCrawl['short_name']) && (empty($company->short_name) || mb_strlen($dataCrawl['short_name']) > mb_strlen($company->short_name))) {
                $updateData['short_name'] = mb_substr($dataCrawl['short_name'], 0, 100);
                $updatedFields[] = 'short_name';
            }
            
            // Địa chỉ thuế
            if (!empty($dataCrawl['tax_address']) && (empty($company->tax_address) || mb_strlen($dataCrawl['tax_address']) > mb_strlen($company->tax_address))) {
                $updateData['tax_address'] = mb_substr($dataCrawl['tax_address'], 0, 500);
                $updatedFields[] = 'tax_address';
                
                // Cập nhật province_code và province_name nếu có địa chỉ mới
                $provinceData = CompanyController::determineProvince($dataCrawl['tax_address']);
                if (!empty($provinceData)) {
                    if (!empty($provinceData['province_code']) && (empty($company->province_code) || $company->province_code != $provinceData['province_code'])) {
                        $updateData['province_code'] = $provinceData['province_code'];
                        $updatedFields[] = 'province_code';
                    }
                    if (!empty($provinceData['province_name']) && (empty($company->province_name) || $company->province_name != $provinceData['province_name'])) {
                        $updateData['province_name'] = $provinceData['province_name'];
                        $updatedFields[] = 'province_name';
                    }
                }
            }
            
            // Người đại diện pháp luật
            if (!empty($dataCrawl['legal_representative']) && (empty($company->legal_representative) || mb_strlen($dataCrawl['legal_representative']) > mb_strlen($company->legal_representative))) {
                $updateData['legal_representative'] = mb_substr($dataCrawl['legal_representative'], 0, 100);
                $updatedFields[] = 'legal_representative';
            }
            
            // Số điện thoại
            if (!empty($dataCrawl['phone']) && empty($company->phone)) {
                $updateData['phone'] = mb_substr($dataCrawl['phone'], 0, 50);
                $updatedFields[] = 'phone';
            }
            
            // Email
            if (!empty($dataCrawl['email']) && empty($company->email)) {
                $updateData['email'] = mb_substr($dataCrawl['email'], 0, 100);
                $updatedFields[] = 'email';
            }
            
            // Website
            if (!empty($dataCrawl['website']) && empty($company->website)) {
                $updateData['website'] = mb_substr($dataCrawl['website'], 0, 255);
                $updatedFields[] = 'website';
            }
            
            // Ngày cấp
            if (!empty($dataCrawl['issue_date'])) {
                try {
                    $issueDate = Carbon::createFromFormat('d/m/Y', $dataCrawl['issue_date'])->format('Y-m-d');
                    if (empty($company->issue_date) || $issueDate < $company->issue_date) {
                        // Chọn ngày cấp sớm hơn (có thể là ngày cấp ban đầu)
                        $updateData['issue_date'] = $issueDate;
                        $updatedFields[] = 'issue_date';
                    }
                } catch (\Exception $e) {
                    Log::warning('Không thể parse issue_date', [
                        'tax_code' => $taxCode,
                        'issue_date' => $dataCrawl['issue_date'],
                        'error' => $e->getMessage()
                    ]);
                }
            }
            
            // Ngành nghề chính
            if (!empty($dataCrawl['main_industry_code']) && (empty($company->main_industry_code) || $company->main_industry_code != $dataCrawl['main_industry_code'])) {
                $updateData['main_industry_code'] = mb_substr($dataCrawl['main_industry_code'], 0, 10);
                $updatedFields[] = 'main_industry_code';
            }
            
            if (!empty($dataCrawl['main_industry_text']) && (empty($company->main_industry_text) || mb_strlen($dataCrawl['main_industry_text']) > mb_strlen($company->main_industry_text))) {
                $updateData['main_industry_text'] = mb_substr($dataCrawl['main_industry_text'], 0, 500);
                $updatedFields[] = 'main_industry_text';
            }
            
            // Trạng thái
            if (!empty($dataCrawl['status']) && (empty($company->status) || mb_strlen($dataCrawl['status']) > mb_strlen($company->status))) {
                $updateData['status'] = mb_substr($dataCrawl['status'], 0, 50);
                $updatedFields[] = 'status';
            }
            
            // URL crawl - luôn cập nhật để có URL mới nhất
            if (!empty($url)) {
                $updateData['url_crawl'] = $url;
                $updatedFields[] = 'url_crawl';
            }
            
            // Cập nhật last_updated
            $updateData['last_updated'] = now()->format('Y-m-d');
            
            // Thực hiện cập nhật nếu có thay đổi
            if (!empty($updateData)) {
                Company::updateItem($company->id, $updateData);
                $hasUpdates = true;
            }
            
            // 2. Cập nhật SEO nếu cần
            if (!empty($company->seo_id)) {
                $seo = Seo::find($company->seo_id);
                if ($seo) {
                    $seoUpdates = [];
                    
                    // Cập nhật title nếu có tên mới và tốt hơn
                    if (!empty($dataCrawl['name']) && (empty($seo->title) || mb_strlen($dataCrawl['name']) > mb_strlen($seo->title))) {
                        $seoUpdates['title'] = mb_substr($dataCrawl['name'], 0, 255);
                    }
                    
                    // Cập nhật seo_title nếu có
                    if (!empty($dataCrawl['name'])) {
                        $newSeoTitle = $taxCode . ' - ' . $dataCrawl['name'];
                        if (empty($seo->seo_title) || mb_strlen($newSeoTitle) > mb_strlen($seo->seo_title)) {
                            $seoUpdates['seo_title'] = mb_substr($newSeoTitle, 0, 255);
                        }
                    }
                    
                    // Cập nhật description nếu có địa chỉ mới
                    if (!empty($dataCrawl['tax_address']) && !empty($dataCrawl['name'])) {
                        $newDescription = "{$dataCrawl['name']} - Mã số thuế {$taxCode} - Địa chỉ {$dataCrawl['tax_address']}. Thông tin chi tiết về {$dataCrawl['name']}, bao gồm mã số thuế, ngày cấp, ngày đóng MST, tên chính thức, tên quốc tế, tên giao dịch, tên viết tắt, trạng thái hoạt động, ngày thành lập, vốn điều lệ, số điện thoại, email, fax, website. Tìm hiểu loại hình doanh nghiệp, nơi đăng ký quản lý, địa chỉ trụ sở, nơi nộp thuế, địa chỉ nhận thông báo thuế, số quyết định thành lập, ngày cấp quyết định, cơ quan cấp phép, giấy phép kinh doanh, ngày nhận tờ khai, thời điểm bắt đầu/kết thúc năm tài chính, mã số hiện thời, ngày hoạt động, hình thức thanh toán, phương pháp tính thuế. Thông tin người đại diện pháp luật (họ tên, năm sinh, giấy tờ tùy thân, địa chỉ), giám đốc, kế toán trưởng, và ngành nghề kinh doanh chính của {$dataCrawl['name']}. Dữ liệu chuẩn quốc gia, cập nhật nhanh tại Hợp Tác Kinh Doanh!";
                        if (empty($seo->description) || empty($seo->seo_description) || mb_strlen($newDescription) > mb_strlen($seo->description)) {
                            $seoUpdates['description'] = $newDescription;
                            $seoUpdates['seo_description'] = $newDescription;
                        }
                    }
                    
                    if (!empty($seoUpdates)) {
                        Seo::updateItem($seo->id, $seoUpdates);
                        $updatedFields[] = 'seo';
                    }
                }
            }
            
            // 3. Xử lý ngành nghề - thêm mới các ngành chưa có (không xóa ngành cũ)
            if (!empty($dataCrawl['company_industries']) && is_array($dataCrawl['company_industries'])) {
                $existingIndustryCodes = RelationCompanyInfoIndustryInfo::where('company_info_id', $company->id)
                    ->pluck('industry_code')
                    ->toArray();
                
                $newIndustries = [];
                foreach ($dataCrawl['company_industries'] as $industry) {
                    $industryCode = $industry['code'] ?? null;
                    if (!empty($industryCode) && !in_array($industryCode, $existingIndustryCodes)) {
                        // Kiểm tra xem có trùng không (có thể có lỗi duplicate key)
                        try {
                            RelationCompanyInfoIndustryInfo::insertItem([
                                'company_info_id' => $company->id,
                                'industry_code' => $industryCode,
                            ]);
                            $newIndustries[] = $industryCode;
                        } catch (\Exception $e) {
                            // Bỏ qua nếu đã tồn tại (có thể do race condition)
                            Log::debug('Industry relation đã tồn tại', [
                                'company_id' => $company->id,
                                'industry_code' => $industryCode
                            ]);
                        }
                    }
                }
                
                if (!empty($newIndustries)) {
                    $updatedFields[] = 'industries (' . count($newIndustries) . ' mới)';
                }
            }
            
            // 4. Đảm bảo relation SEO-Company tồn tại
            if (!empty($company->seo_id)) {
                $existingRelation = RelationSeoCompanyInfo::where('seo_id', $company->seo_id)
                    ->where('company_info_id', $company->id)
                    ->first();
                
                if (!$existingRelation) {
                    RelationSeoCompanyInfo::insertItem([
                        'seo_id' => $company->seo_id,
                        'company_info_id' => $company->id,
                    ]);
                    $updatedFields[] = 'seo_relation';
                }
            }
            
            // 5. Cập nhật CrawlHsctvncomLog
            $notes = "Công ty đã tồn tại - Đã cập nhật từ hsctvn.com - ID: {$company->id}";
            if (!empty($updatedFields)) {
                $notes .= " - Các trường đã cập nhật: " . implode(', ', $updatedFields);
            } else {
                $notes .= " - Không có thay đổi (dữ liệu đã đầy đủ)";
            }
            
            if ($companyLogId) {
                CrawlHsctvncomLog::updateItem($companyLogId, [
                    'crawl_status' => 'completed',
                    'tax_code' => $taxCode,
                    'company_name' => $dataCrawl['name'] ?? $company->name,
                    'notes' => $notes,
                ]);
            }
            
            Log::info('Đã cập nhật company với logic làm đầy dữ liệu', [
                'tax_code' => $taxCode,
                'company_id' => $company->id,
                'url' => $url,
                'updated_fields' => $updatedFields,
                'has_updates' => $hasUpdates,
            ]);
            
            return $company->id;
            
        } catch (\Exception $e) {
            $errorMessage = 'Lỗi khi cập nhật company: ' . $e->getMessage();
            
            if ($companyLogId) {
                CrawlHsctvncomLog::updateItem($companyLogId, [
                    'crawl_status' => 'failed',
                    'crawl_error' => $errorMessage,
                    'tax_code' => $taxCode,
                    'company_name' => $dataCrawl['name'] ?? null,
                ]);
            }
            
            Log::error('Lỗi khi cập nhật company với logic làm đầy dữ liệu', [
                'tax_code' => $taxCode,
                'company_id' => $company->id,
                'url' => $url,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            throw $e;
        }
    }

    /**
     * Retry các trang bị lỗi khi crawl list
     * 
     * @param int $limit Số lượng trang tối đa để xử lý (0 = không giới hạn)
     * @return array Kết quả retry
     */
    public static function retryFailedListPages($limit = 0) {
        try {
            // Lấy các trang bị lỗi có status = 'pending' hoặc 'failed'
            // QUAN TRỌNG: Chỉ lấy các trang có status = 'pending' hoặc 'failed' để tránh trùng lặp
            $query = CrawlHsctvncomListLog::whereIn('status', ['pending', 'failed'])
                ->orderBy('page_number', 'asc')
                ->orderBy('retry_count', 'asc'); // Ưu tiên các trang ít retry hơn
            
            if ($limit > 0) {
                $query->limit($limit);
            }
            
            $failedPages = $query->get();
            
            if ($failedPages->isEmpty()) {
                return [
                    'success' => true,
                    'total' => 0,
                    'success_count' => 0,
                    'failed_count' => 0,
                    'skipped_count' => 0,
                    'message' => 'Không có trang nào cần retry',
                ];
            }
            
            // QUAN TRỌNG: Cập nhật status thành 'retrying' NGAY LẬP TỨC để tránh trùng lặp
            $pageIds = $failedPages->pluck('id')->toArray();
            CrawlHsctvncomListLog::whereIn('id', $pageIds)->update([
                'status' => 'retrying',
                'last_retry_at' => now(),
                'updated_at' => now(),
            ]);
            
            $successCount = 0;
            $failedCount = 0;
            $skippedCount = 0;
            $errors = [];
            
            foreach ($failedPages as $pageLog) {
                try {
                    $pageNumber = $pageLog->page_number;
                    $pageUrl = $pageLog->page_url ?: "https://hsctvn.com/page-{$pageNumber}";
                    
                    // Retry crawl list cho trang này
                    $errorInfo = null;
                    $urls = self::crawlList($pageUrl, $errorInfo);
                    
                    // Kiểm tra kết quả
                    if (!empty($urls) && is_array($urls) && empty($errorInfo)) {
                        // Thành công - lưu URLs vào crawl_hsctvncom_log
                        $existingUrls = CrawlHsctvncomLog::whereIn('url_crawl', $urls)
                            ->pluck('url_crawl')
                            ->toArray();
                        
                        $newUrls = array_diff($urls, $existingUrls);
                        
                        if (!empty($newUrls)) {
                            $insertData = [];
                            foreach ($newUrls as $url) {
                                $insertData[] = [
                                    'url_crawl' => $url,
                                    'crawl_status' => 'pending',
                                    'notes' => "Crawled from page {$pageNumber} (retry)",
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ];
                            }
                            
                            $chunks = array_chunk($insertData, 100);
                            foreach ($chunks as $chunk) {
                                CrawlHsctvncomLog::insert($chunk);
                            }
                        }
                        
                        // Cập nhật log thành công
                        CrawlHsctvncomListLog::updateItem($pageLog->id, [
                            'status' => 'resolved',
                            'error_type' => null,
                            'error_message' => null,
                            'html_response' => null,
                            'html_length' => null,
                            'notes' => "Đã retry thành công - Tìm thấy " . count($urls) . " URLs (mới: " . count($newUrls) . ")",
                            'updated_at' => now(),
                        ]);
                        
                        $successCount++;
                        
                        Log::info('HSCTVN Retry Failed Page: Thành công', [
                            'page_number' => $pageNumber,
                            'urls_found' => count($urls),
                            'new_urls' => count($newUrls),
                        ]);
                    } else {
                        // Vẫn lỗi - cập nhật log với thông tin mới
                        $errorType = $errorInfo['type'] ?? 'unknown_error';
                        $errorMessage = $errorInfo['message'] ?? 'Lỗi không xác định';
                        
                        CrawlHsctvncomListLog::updateItem($pageLog->id, [
                            'error_type' => $errorType,
                            'error_message' => $errorMessage,
                            'html_response' => $errorInfo['html'] ?? null,
                            'html_length' => $errorInfo['html_length'] ?? null,
                            'retry_count' => $pageLog->retry_count + 1,
                            'status' => 'failed',
                            'notes' => "Retry lần " . ($pageLog->retry_count + 1) . " - Vẫn lỗi",
                            'updated_at' => now(),
                        ]);
                        
                        $failedCount++;
                        $errors[] = [
                            'page_number' => $pageNumber,
                            'error_type' => $errorType,
                            'error_message' => $errorMessage,
                        ];
                        
                        Log::warning('HSCTVN Retry Failed Page: Vẫn lỗi', [
                            'page_number' => $pageNumber,
                            'error_type' => $errorType,
                            'error_message' => $errorMessage,
                            'retry_count' => $pageLog->retry_count + 1,
                        ]);
                    }
                    
                    // Delay nhẹ giữa các trang để tránh spam server
                    sleep(1);
                    
                } catch (\Exception $e) {
                    // Exception khi retry
                    CrawlHsctvncomListLog::updateItem($pageLog->id, [
                        'error_type' => 'exception',
                        'error_message' => 'Exception: ' . $e->getMessage(),
                        'retry_count' => $pageLog->retry_count + 1,
                        'status' => 'failed',
                        'notes' => "Retry lần " . ($pageLog->retry_count + 1) . " - Exception",
                        'updated_at' => now(),
                    ]);
                    
                    $failedCount++;
                    $errors[] = [
                        'page_number' => $pageLog->page_number,
                        'error_type' => 'exception',
                        'error_message' => $e->getMessage(),
                    ];
                    
                    Log::error('HSCTVN Retry Failed Page: Exception', [
                        'page_number' => $pageLog->page_number,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                    ]);
                }
            }
            
            return [
                'success' => true,
                'total' => $failedPages->count(),
                'success_count' => $successCount,
                'failed_count' => $failedCount,
                'skipped_count' => $skippedCount,
                'errors' => $errors,
                'message' => "Đã retry {$failedPages->count()} trang - Thành công: {$successCount}, Thất bại: {$failedCount}",
            ];
            
        } catch (\Exception $e) {
            Log::error('HSCTVN Retry Failed Pages: Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'total' => 0,
                'success_count' => 0,
                'failed_count' => 0,
                'skipped_count' => 0,
            ];
        }
    }

    /**
     * Xử lý crawl các URL pending từ hsctvn.com trong company_log
     * Chỉ lấy các record có url_crawl từ hsctvn.com và crawl_status = 'pending'
     * 
     * Lưu ý: crawlMulti chỉ chạy hiệu quả cho 4 URLs cùng lúc, nên default limit = 4
     * 
     * @param int $limit Số lượng URL tối đa để xử lý mỗi lần (mặc định: 4)
     * @return array Thông tin về kết quả xử lý
     */
    public static function processPendingUrls($limit = 4) {
        // Lấy các URL pending từ hsctvn.com
        // Điều kiện:
        // 1. crawl_status = 'pending'
        // 2. url_crawl IS NOT NULL và LIKE 'https://hsctvn.com%'
        // 3. Loại trừ các record từ dkkd (có tax_code nhưng không có url_crawl từ hsctvn)
        // Tối ưu: Sử dụng index (crawl_status, url_crawl) và chỉ select các columns cần thiết
        $pendingLogs = CrawlHsctvncomLog::select('id', 'url_crawl', 'created_at')
            ->where('crawl_status', 'pending')
            ->whereNotNull('url_crawl')
            ->where('url_crawl', 'LIKE', 'https://hsctvn.com%')
            ->where('url_crawl', '!=', '')
            ->orderBy('created_at', 'asc')
            ->limit($limit)
            ->get();

        if ($pendingLogs->isEmpty()) {
            return [
                'processed' => 0,
                'message' => 'Không có URL nào từ hsctvn.com đang pending',
            ];
        }

        // Lọc URLs hợp lệ và lấy IDs tương ứng
        $urls = [];
        $logIds = [];
        foreach ($pendingLogs as $log) {
            $url = $log->url_crawl;
            if (!empty($url) && filter_var($url, FILTER_VALIDATE_URL) && strpos($url, 'https://hsctvn.com') === 0) {
                $urls[] = $url;
                $logIds[] = $log->id;
            }
        }

        if (empty($urls)) {
            return [
                'processed' => 0,
                'message' => 'Không có URL hợp lệ nào từ hsctvn.com để crawl',
            ];
        }
        
        // QUAN TRỌNG: Cập nhật status thành 'crawling' NGAY TRƯỚC KHI dispatch job
        // Để tránh trường hợp lần chạy tiếp theo lấy lại các row này khi queue worker chưa xử lý kịp
        if (!empty($logIds)) {
            CrawlHsctvncomLog::whereIn('id', $logIds)->update([
                'crawl_status' => 'crawling',
                'updated_at' => now(),
            ]);
        }
        
        // Dispatch job để xử lý crawl detail từ hsctvn.com
        CrawlHsctvnDetailMulti::dispatch($urls);

        return [
            'processed' => count($urls),
            'message' => "Đã dispatch " . count($urls) . " URLs từ hsctvn.com để crawl",
        ];
    }
}
