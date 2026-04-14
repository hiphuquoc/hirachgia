<?php

namespace App\Helpers;

use GuzzleHttp\Client;
use GuzzleHttp\Cookie\CookieJar;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class CrawlHelper
{

    public static function getHtml($url, $proxy = true){
        // DEBUG: Log thông tin bắt đầu crawl
        Log::info('CrawlHelper::getHtml - Bắt đầu crawl', [
            'url' => $url,
            'proxy_enabled' => $proxy,
            'timestamp' => now()->toDateTimeString(),
        ]);

        // Thử Guzzle trước
        $crawlTimeout = env('CRAWL_TIMEOUT', 60); // Default 60 seconds
        $result = self::fetchHtml($url, [
            'timeout' => $crawlTimeout || 60,
        ], $proxy);

        // DEBUG: Log kết quả Guzzle
        if(!empty($result['html'])) {
            Log::info('CrawlHelper::getHtml - Guzzle thành công', [
                'url' => $url,
                'html_length' => strlen($result['html']),
                'status_code' => $result['status_code'] ?? null,
            ]);
            return $result['html'];
        }

        // DEBUG: Log lỗi Guzzle
        Log::warning('CrawlHelper::getHtml - Guzzle thất bại, fallback sang Node.js', [
            'url' => $url,
            'error' => $result['error'] ?? 'Unknown error',
            'proxy_enabled' => $proxy,
        ]);

        // nếu không lấy được thử với node js
        if(empty($result['html'])){
             // hàm fetch bằng node js
            $escapedUrl = escapeshellarg($url);
            $scriptPath = base_path('scripts/crawlDefault.cjs');
            
            // Tìm đường dẫn Node.js (quan trọng khi chạy qua supervisor)
            $nodePath = self::findNodePath();
            
            // DEBUG: Log trước khi chạy Node.js
            Log::info('CrawlHelper::getHtml - Bắt đầu chạy Node.js script', [
                'url' => $url,
                'script_path' => $scriptPath,
                'node_path' => $nodePath,
                'script_exists' => file_exists($scriptPath),
            ]);
            
            if (empty($nodePath)) {
                Log::error('CrawlHelper::getHtml - Không tìm thấy Node.js', [
                    'url' => $url,
                    'PATH' => getenv('PATH'),
                ]);
                return '';
            }
            
            $startTime = microtime(true);
            // Sử dụng absolute path cho node
            $command = "{$nodePath} {$scriptPath} {$escapedUrl} 2>&1";
            $output = shell_exec($command);
            $executionTime = round(microtime(true) - $startTime, 2);
            
            // DEBUG: Log sau khi chạy Node.js
            Log::info('CrawlHelper::getHtml - Node.js script hoàn tất', [
                'url' => $url,
                'execution_time' => $executionTime . 's',
                'output_length' => strlen($output),
            ]);
            
            $result = json_decode($output, true);

            if(!empty($result['html'])){
                Log::info('CrawlHelper::getHtml - Node.js thành công', [
                    'url' => $url,
                    'html_length' => strlen($result['html']),
                    'status_code' => $result['status_code'] ?? null,
                ]);
                return $result['html'];
            }else {
                Log::error('CrawlHelper::getHtml - Node.js thất bại', [
                    'url' => $url,
                    'output' => substr($output, 0, 500), // Lấy 500 ký tự đầu để debug
                    'decoded_result' => $result,
                ]);
                return '';
            } 
        }
        return '';
    }

    public static function getMultiHtmlByNodeJS($urls)
    {
        if (!is_array($urls) || empty($urls)) {
            Log::error('Danh sách URL không hợp lệ hoặc rỗng', ['urls' => $urls]);
            return [];
        }

        // Lọc và validate URLs trước khi gửi vào script
        $validUrls = [];
        foreach ($urls as $url) {
            if (!empty($url) && is_string($url) && filter_var($url, FILTER_VALIDATE_URL)) {
                $validUrls[] = $url;
            } else {
                Log::warning('URL không hợp lệ bị bỏ qua', ['url' => $url, 'type' => gettype($url)]);
            }
        }

        if (empty($validUrls)) {
            Log::error('Không có URL hợp lệ nào sau khi lọc', ['original_count' => count($urls)]);
            return [];
        }

        // Tạo file tạm chứa danh sách URL đầu vào
        $tempDir = storage_path('app/tmp');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0775, true);
        }

        $inputFile = tempnam($tempDir, 'crawl_input_');
        chmod($inputFile, 0664);
        file_put_contents($inputFile, json_encode(['urls' => $validUrls]));
        
        Log::info('Gửi URLs vào script Node.js', [
            'total' => count($validUrls),
            'original_count' => count($urls),
            'sample_urls' => array_slice($validUrls, 0, 3),
        ]);

        $outputFile = tempnam($tempDir, 'crawl_output_');
        chmod($outputFile, 0664);

        $scriptPath = base_path('scripts/crawlMulti.cjs');
        if (!file_exists($scriptPath)) {
            Log::error('File script Node.js không tồn tại', ['script_path' => $scriptPath]);
            return [];
        }

        // Tìm đường dẫn Node.js (quan trọng khi chạy qua supervisor)
        $nodePath = self::findNodePath();
        
        if (empty($nodePath)) {
            Log::error('CrawlHelper::getMultiHtmlByNodeJS - Không tìm thấy Node.js', [
                'PATH' => getenv('PATH'),
            ]);
            @unlink($inputFile);
            return [];
        }
        
        // Chạy script Node.js với absolute path
        $command = "{$nodePath} {$scriptPath} " . escapeshellarg($inputFile) . " " . escapeshellarg($outputFile) . " 2>&1";
        Log::info('CrawlHelper::getMultiHtmlByNodeJS - Chạy command', [
            'command' => $command,
            'node_path' => $nodePath,
        ]);
        $output = shell_exec($command);

        if (!file_exists($outputFile)) {
            Log::error('Không tìm thấy file kết quả sau khi chạy script', [
                'output_file' => $outputFile,
                'shell_output' => $output,
            ]);
            @unlink($inputFile);
            return [];
        }

        $jsonContent = file_get_contents($outputFile);
        @unlink($inputFile);
        @unlink($outputFile);

        if (empty($jsonContent)) {
            Log::error('File kết quả rỗng sau khi chạy script Node.js');
            return [];
        }

        $results = json_decode($jsonContent, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('Lỗi parse JSON từ file kết quả', [
                'json_error' => json_last_error_msg(),
                'content_sample' => substr($jsonContent, 0, 500),
            ]);
            return [];
        }

        if (!is_array($results)) {
            Log::error('Kết quả sau parse JSON không phải mảng', ['type' => gettype($results)]);
            return [];
        }

        if (!isset($results[0])) {
            $results = [$results];
        }

        $htmlResults = [];
        foreach ($results as $index => $result) {
            // Kiểm tra result có hợp lệ không
            if (!is_array($result)) {
                Log::warning('Kết quả từ script không phải array', [
                    'index' => $index,
                    'type' => gettype($result),
                ]);
                continue;
            }

            // Lấy URL từ result
            $url = $result['url'] ?? '';
            if (empty($url)) {
                Log::warning('Kết quả từ script thiếu URL', [
                    'index' => $index,
                    'result' => $result,
                ]);
                // Bỏ qua kết quả này vì không có URL để map
                continue;
            }

            // Kiểm tra nếu có lỗi từ script
            if (isset($result['error'])) {
                Log::warning('Script Node.js trả về lỗi cho URL', [
                    'url' => $url,
                    'error' => $result['error'],
                ]);
                // Vẫn thêm vào kết quả với HTML rỗng để Job có thể xử lý và đánh dấu failed
                $htmlResults[$url] = '';
                continue;
            }

            $html = $result['html'] ?? '';
            
            // Kiểm tra HTML có hợp lệ không
            if (empty($html) || strlen($html) < 100) {
                Log::warning('Script Node.js trả về HTML rỗng hoặc quá ngắn', [
                    'url' => $url,
                    'html_length' => strlen($html),
                    'status_code' => $result['status_code'] ?? null,
                ]);
                // Vẫn thêm vào kết quả với HTML rỗng để Job có thể xử lý
                $htmlResults[$url] = '';
                continue;
            }

            $htmlResults[$url] = $html;
        }

        // Log tổng kết
        $successCount = count(array_filter($htmlResults, fn($html) => !empty($html)));
        $failedCount = count($htmlResults) - $successCount;
        
        if ($failedCount > 0) {
            Log::info('Kết quả crawl từ script Node.js', [
                'total' => count($htmlResults),
                'success' => $successCount,
                'failed' => $failedCount,
            ]);
        }

        return $htmlResults;
    }

    public static function fetchHtml(string $url, array $options = [], bool $proxy = true): array
    {
        // Kiểm tra URL hợp lệ
        if (empty($url)) {
            return ['error' => 'URL không được để trống'];
        }

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return ['error' => 'URL không hợp lệ'];
        }

        // Cấu hình proxy từ .env
        $proxyHost = config('services.proxy.host', 'pr.oxylabs.io');
        $proxyPort = config('services.proxy.port', '7777');
        $proxyUsername = config('services.proxy.username', '');
        $proxyPassword = config('services.proxy.password', '');
        
        $proxyUrl = sprintf(
            'http://%s:%s@%s:%s',
            $proxyUsername,
            $proxyPassword,
            $proxyHost,
            $proxyPort
        );

        // DEBUG: Log proxy config (ẩn password)
        $proxyUrlMasked = sprintf(
            'http://%s:***@%s:%s',
            $proxyUsername ?: 'empty',
            $proxyHost,
            $proxyPort
        );
        
        Log::info('CrawlHelper::fetchHtml - Proxy config', [
            'url' => $url,
            'proxy_enabled' => $proxy,
            'proxy_url_masked' => $proxyUrlMasked,
            'proxy_host' => $proxyHost,
            'proxy_port' => $proxyPort,
            'proxy_username_set' => !empty($proxyUsername),
            'proxy_password_set' => !empty($proxyPassword),
        ]);

        // Cấu hình mặc định từ .env
        $crawlTimeout = env('CRAWL_TIMEOUT', 60); // Default 60 seconds
        $crawlVerifySSL = env('CRAWL_VERIFY_SSL', 'true') !== 'false'; // Default true
        $crawlMaxRetries = (int) env('CRAWL_MAX_RETRIES', 3); // Default 3 retries
        
        // Tăng timeout cho proxy connection (tránh lỗi "Resolving timed out")
        $connectTimeout = 30; // 30 giây cho connection timeout
        
        $defaultOptions = [
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language' => 'vi-VN,vi;q=0.9',
                'Referer' => parse_url($url, PHP_URL_SCHEME) . '://' . parse_url($url, PHP_URL_HOST),
                'Connection' => 'keep-alive',
                'Upgrade-Insecure-Requests' => '1',
            ],
            'timeout' => $crawlTimeout || 60,
            'connect_timeout' => $connectTimeout, // Timeout cho kết nối proxy
            'allow_redirects' => [
                'max' => 5,
                'strict' => true,
                'track_redirects' => true,
            ],
            'verify' => $crawlVerifySSL || true,
            'cookies' => new CookieJar(),
        ];

        // Thêm proxy nếu được bật
        if ($proxy) {
            $defaultOptions['proxy'] = $proxyUrl;
        }

        // Gộp tùy chọn, ưu tiên $options của người dùng
        $options = array_replace_recursive($defaultOptions, $options);

        // Đảm bảo timeout là số
        if (isset($options['timeout']) && !is_numeric($options['timeout'])) {
            $options['timeout'] = $defaultOptions['timeout'];
        }
        
        // DEBUG: Log options trước khi request
        Log::info('CrawlHelper::fetchHtml - Request options', [
            'url' => $url,
            'timeout' => $options['timeout'],
            'connect_timeout' => $options['connect_timeout'] ?? 'not_set',
            'proxy_set' => isset($options['proxy']),
            'verify_ssl' => $options['verify'],
        ]);

        try {
            // DEBUG: Log trước khi gửi request
            $requestStartTime = microtime(true);
            Log::info('CrawlHelper::fetchHtml - Bắt đầu gửi request', [
                'url' => $url,
                'proxy_enabled' => $proxy,
            ]);
            
            // Khởi tạo Guzzle client
            $client = new Client();

            // Gửi GET request
            $response = $client->get($url, $options);
            $requestDuration = round(microtime(true) - $requestStartTime, 2);

            // DEBUG: Log sau khi nhận response
            Log::info('CrawlHelper::fetchHtml - Nhận được response', [
                'url' => $url,
                'request_duration' => $requestDuration . 's',
                'status_code' => $response->getStatusCode(),
            ]);

            // Kiểm tra mã trạng thái HTTP
            $statusCode = $response->getStatusCode();
            if ($statusCode !== 200) {
                Log::warning('CrawlHelper::fetchHtml - Status code không phải 200', [
                    'url' => $url,
                    'status_code' => $statusCode,
                ]);
                return ['error' => "Request thất bại với mã trạng thái: $statusCode"];
            }

            // Lấy nội dung HTML
            $html = $response->getBody()->getContents();

            // Kiểm tra nội dung rỗng
            if (empty($html)) {
                Log::warning('CrawlHelper::fetchHtml - HTML rỗng', [
                    'url' => $url,
                    'status_code' => $statusCode,
                ]);
                return ['error' => 'Không thể lấy nội dung HTML từ URL'];
            }

            // Lấy lịch sử redirect và final URL
            $redirectHistory = $response->getHeader('X-Guzzle-Redirect-History') ?? [];
            $finalUrl = !empty($redirectHistory) ? end($redirectHistory) : $url;

            // DEBUG: Log thành công
            Log::info('CrawlHelper::fetchHtml - Thành công', [
                'url' => $url,
                'final_url' => $finalUrl,
                'html_length' => strlen($html),
                'status_code' => $statusCode,
                'redirect_count' => count($redirectHistory),
            ]);

            // Trả về HTML và thông tin debug
            return [
                'html' => $html,
                'final_url' => $finalUrl,
                'status_code' => $statusCode,
                'redirect_history' => $redirectHistory,
            ];

        } catch (RequestException $e) {
            // Ghi log lỗi Guzzle nghiêm trọng
            $errorMessage = $e->getMessage();
            $statusCode = $e->hasResponse() ? $e->getResponse()->getStatusCode() : null;
            $requestDuration = round(microtime(true) - ($requestStartTime ?? microtime(true)), 2);

            // DEBUG: Log chi tiết lỗi
            Log::error('CrawlHelper::fetchHtml - RequestException', [
                'url' => $url,
                'proxy_enabled' => $proxy,
                'proxy_url_masked' => $proxyUrlMasked ?? 'not_set',
                'error_message' => $errorMessage,
                'status_code' => $statusCode,
                'request_duration' => $requestDuration . 's',
                'timeout' => $options['timeout'] ?? 'not_set',
                'connect_timeout' => $options['connect_timeout'] ?? 'not_set',
                'error_type' => get_class($e),
                'has_response' => $e->hasResponse(),
            ]);

            return ['error' => 'Lỗi crawl HTML: ' . $errorMessage];

        } catch (\Exception $e) {
            // Ghi log lỗi không xác định
            $requestDuration = round(microtime(true) - ($requestStartTime ?? microtime(true)), 2);
            
            Log::error('CrawlHelper::fetchHtml - Exception không xác định', [
                'url' => $url,
                'proxy_enabled' => $proxy,
                'error_message' => $e->getMessage(),
                'error_type' => get_class($e),
                'request_duration' => $requestDuration . 's',
                'stack_trace' => $e->getTraceAsString(),
            ]);

            return ['error' => 'Lỗi không xác định: ' . $e->getMessage()];
        }
    }

    /**
     * Tìm đường dẫn Node.js
     * Quan trọng khi chạy qua supervisor vì PATH có thể không có node
     * 
     * @return string|null Đường dẫn đến node hoặc null nếu không tìm thấy
     */
    private static function findNodePath(): ?string
    {
        // Danh sách các đường dẫn thường gặp
        $commonPaths = [
            '/usr/bin/node',
            '/usr/local/bin/node',
            '/opt/nodejs/bin/node',
            '/usr/bin/nodejs',
            '/usr/local/bin/nodejs',
        ];
        
        // Thử các đường dẫn thường gặp trước
        foreach ($commonPaths as $path) {
            if (file_exists($path) && is_executable($path)) {
                Log::info('CrawlHelper::findNodePath - Tìm thấy Node.js tại common path', [
                    'path' => $path,
                ]);
                return $path;
            }
        }
        
        // Thử dùng which/whereis nếu có
        $whichNode = null;
        if (function_exists('shell_exec')) {
            // Thử which
            $whichNode = trim(shell_exec('which node 2>/dev/null'));
            if (!empty($whichNode) && file_exists($whichNode) && is_executable($whichNode)) {
                Log::info('CrawlHelper::findNodePath - Tìm thấy Node.js qua which', [
                    'path' => $whichNode,
                ]);
                return $whichNode;
            }
            
            // Thử whereis
            $whereisNode = trim(shell_exec('whereis -b node 2>/dev/null'));
            if (!empty($whereisNode)) {
                $parts = explode(' ', $whereisNode);
                foreach ($parts as $part) {
                    if ($part !== 'node:' && file_exists($part) && is_executable($part)) {
                        Log::info('CrawlHelper::findNodePath - Tìm thấy Node.js qua whereis', [
                            'path' => $part,
                        ]);
                        return $part;
                    }
                }
            }
        }
        
        // Thử tìm trong PATH từ environment
        $pathEnv = getenv('PATH');
        if (!empty($pathEnv)) {
            $paths = explode(':', $pathEnv);
            foreach ($paths as $path) {
                $nodePath = rtrim($path, '/') . '/node';
                if (file_exists($nodePath) && is_executable($nodePath)) {
                    Log::info('CrawlHelper::findNodePath - Tìm thấy Node.js trong PATH', [
                        'path' => $nodePath,
                        'PATH' => $pathEnv,
                    ]);
                    return $nodePath;
                }
            }
        }
        
        Log::error('CrawlHelper::findNodePath - Không tìm thấy Node.js', [
            'PATH' => $pathEnv,
            'common_paths_checked' => $commonPaths,
        ]);
        
        return null;
    }
}