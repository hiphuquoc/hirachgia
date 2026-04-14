<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Service để parse PDF đăng ký kinh doanh từ dkkd.gov.vn
 * 
 * PDF từ dkkd.gov.vn sử dụng font embedding đặc biệt (Type 3 fonts) khiến các
 * công cụ extract text thông thường không hoạt động. Service này sử dụng OCR
 * (Tesseract) để nhận dạng text từ PDF.
 * 
 * Dependencies:
 * - pdftoppm (poppler-utils): Convert PDF to images
 * - tesseract-ocr: OCR engine
 * - tesseract-ocr-vie: Vietnamese language pack
 * 
 * Cài đặt:
 * ```bash
 * sudo apt-get install poppler-utils tesseract-ocr tesseract-ocr-vie
 * ```
 * 
 * Dữ liệu extract được:
 * - Thông tin cơ bản: MST, tên công ty, địa chỉ, điện thoại, email
 * - Ngành nghề kinh doanh (với đánh dấu ngành chính)
 * - Người đại diện pháp luật (họ tên, CMND, địa chỉ, chức danh)
 * - Danh sách cổ đông/thành viên góp vốn
 * 
 * @package App\Services
 */
class DkkdPdfParserService
{
    /** @var \Illuminate\Filesystem\FilesystemAdapter Google Cloud Storage disk */
    private $gcsDisk;
    
    /** @var int DPI cho OCR (300 = chất lượng tốt, 150 = nhanh hơn) */
    private const OCR_DPI = 300;
    
    /** @var string Ngôn ngữ OCR (vie = Tiếng Việt, eng = Tiếng Anh) */
    private const OCR_LANG = 'vie+eng';
    
    public function __construct()
    {
        $this->gcsDisk = Storage::disk('gcs');
    }

    /**
     * Parse PDF và extract thông tin doanh nghiệp
     * 
     * @param string $pdfUrl URL của file PDF trên Google Cloud Storage
     * @return array Dữ liệu doanh nghiệp đã được parse
     * @throws \Exception Khi không thể parse PDF
     */
    public function parsePdf(string $pdfUrl): array
    {
        $gcsPath = $this->parseGcsPath($pdfUrl);
        
        Log::info('Bắt đầu parse PDF', ['gcs_path' => $gcsPath]);

        // Đọc file từ GCS
        $pdfContent = $this->readPdfFromGcs($gcsPath);
        
        // Extract text bằng OCR (phương pháp duy nhất hoạt động với font nhúng)
        $text = $this->extractTextWithOcr($pdfContent);
        
        if (empty($text) || mb_strlen($text) < 100) {
            throw new \Exception('OCR không extract được text từ PDF');
        }
        
        Log::info('OCR thành công', [
            'text_length' => mb_strlen($text),
            'preview' => mb_substr($text, 0, 500),
        ]);
        
        // Parse thông tin từ text
        $data = $this->parseText($text);
        
        // Thử extract tax code từ filename nếu không tìm thấy trong text
        if (empty($data['tax_code'])) {
            $data['tax_code'] = $this->extractTaxCodeFromPath($gcsPath);
        }
        
        // Validate
        $this->validateData($data, $gcsPath);
        
        Log::info('Parse PDF thành công', [
            'gcs_path' => $gcsPath,
            'tax_code' => $data['tax_code'],
            'company_name' => mb_substr($data['company_name'] ?? '', 0, 50),
        ]);

        return $data;
    }

    /**
     * Đọc PDF từ GCS
     */
    private function readPdfFromGcs(string $gcsPath): string
    {
        if (!$this->gcsDisk->exists($gcsPath)) {
            throw new \Exception("File không tồn tại: {$gcsPath}");
        }

        $content = $this->gcsDisk->get($gcsPath);
        
        if (empty($content) || substr($content, 0, 4) !== '%PDF') {
            throw new \Exception("File không phải PDF hợp lệ");
        }

        return $content;
    }

    /**
     * Extract text bằng OCR (pdftoppm + tesseract)
     */
    private function extractTextWithOcr(string $pdfContent): string
    {
        // Kiểm tra dependencies
        if (!$this->commandExists('pdftoppm')) {
            throw new \Exception('pdftoppm chưa được cài đặt. Chạy: sudo apt-get install poppler-utils');
        }
        
        if (!$this->commandExists('tesseract')) {
            throw new \Exception('tesseract chưa được cài đặt. Chạy: sudo apt-get install tesseract-ocr tesseract-ocr-vie');
        }
        
        $tempFile = tempnam(sys_get_temp_dir(), 'pdf_');
        $tempDir = sys_get_temp_dir() . '/pdf_ocr_' . uniqid();
        
        try {
            file_put_contents($tempFile, $pdfContent);
            mkdir($tempDir, 0755, true);
            
            // Bước 1: Convert PDF to images
            $imagePrefix = $tempDir . '/page';
            $cmd = sprintf(
                'pdftoppm -png -r %d %s %s 2>&1',
                self::OCR_DPI,
                escapeshellarg($tempFile),
                escapeshellarg($imagePrefix)
            );
            
            exec($cmd, $output, $returnVar);
            
            if ($returnVar !== 0) {
                Log::warning('pdftoppm failed', ['output' => implode("\n", $output)]);
                throw new \Exception('Không thể convert PDF to images');
            }
            
            // Tìm các file image
            $images = glob($tempDir . '/page-*.png');
            if (empty($images)) {
                $images = glob($tempDir . '/page*.png');
            }
            
            if (empty($images)) {
                throw new \Exception('Không tìm thấy images sau khi convert');
            }
            
            sort($images, SORT_NATURAL);
            Log::info('Đã convert PDF to images', ['count' => count($images)]);
            
            // Bước 2: OCR từng trang
            $fullText = '';
            
            foreach ($images as $index => $imagePath) {
                $ocrCmd = sprintf(
                    'tesseract %s stdout -l %s --psm 6 2>/dev/null',
                    escapeshellarg($imagePath),
                    self::OCR_LANG
                );
                
                $pageText = shell_exec($ocrCmd);
                
                if ($pageText) {
                    $fullText .= $pageText . "\n\n";
                }
                
                // Xóa image sau khi OCR
                @unlink($imagePath);
            }
            
            return $this->cleanText($fullText);
            
        } finally {
            @unlink($tempFile);
            $this->removeDirectory($tempDir);
        }
    }

    /**
     * Clean text
     */
    private function cleanText(string $text): string
    {
        if (empty($text)) {
            return '';
        }
        
        // Loại bỏ ký tự điều khiển
        $text = preg_replace('/[\x00-\x08\x0B-\x0C\x0E-\x1F\x7F]/', '', $text) ?? $text;
        
        // Normalize whitespace
        $text = preg_replace('/[ \t]+/', ' ', $text) ?? $text;
        $text = preg_replace('/\n{3,}/', "\n\n", $text) ?? $text;
        
        return trim($text);
    }

    /**
     * Parse text thành dữ liệu cấu trúc
     */
    private function parseText(string $text): array
    {
        // Extract người đại diện với thông tin chi tiết
        $legalRepInfo = $this->extractLegalRepresentativeDetails($text);
        
        return [
            'tax_code' => $this->extractTaxCode($text),
            'company_name' => $this->extractCompanyName($text),
            'company_name_en' => $this->extractCompanyNameEn($text),
            'short_name' => $this->extractShortName($text),
            'address' => $this->extractAddress($text),
            'province' => $this->extractProvince($text),
            'phone' => $this->extractPhone($text),
            'email' => $this->extractEmail($text),
            'website' => $this->extractWebsite($text),
            'issue_date' => $this->extractIssueDate($text),
            'legal_representative' => $legalRepInfo['name'] ?? null,
            'capital' => $this->extractCapital($text),
            // Thông tin mở rộng
            'industries' => $this->extractIndustries($text),
            'shareholders' => $this->extractShareholders($text),
            'legal_representative_details' => $legalRepInfo,
        ];
    }

    /**
     * Extract mã số thuế
     */
    private function extractTaxCode(string $text): ?string
    {
        $patterns = [
            // Pattern với label rõ ràng
            '/(?:Mã\s*số\s*(?:thuế|doanh\s*nghiệp)|MST|MSDN|Mã\s*số)[\s:\.]*(\d{10,13})/iu',
            '/(?:2\.\s*)?Mã\s*số[\s\S]{0,30}?(\d{10,13})/iu',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $m)) {
                $taxCode = trim($m[1]);
                // Validate: 10-13 số, không phải số điện thoại
                if (preg_match('/^\d{10,13}$/', $taxCode) && !preg_match('/^0[3-9]/', $taxCode)) {
                    return $taxCode;
                }
            }
        }
        
        // Fallback: tìm số 10-13 chữ số
        if (preg_match_all('/\b(\d{10,13})\b/', $text, $matches)) {
            foreach ($matches[1] as $number) {
                // Bỏ qua số điện thoại và ngày tháng
                if (!preg_match('/^0[3-9]\d{8,9}$/', $number) && 
                    !preg_match('/^(0[1-9]|[12][0-9]|3[01])(0[1-9]|1[012])(19|20)\d{2}$/', $number)) {
                    return $number;
                }
            }
        }
        
        return null;
    }

    /**
     * Extract tax code từ filename
     */
    private function extractTaxCodeFromPath(string $path): ?string
    {
        if (preg_match('/(\d{10,13})\.pdf$/i', $path, $m)) {
            return $m[1];
        }
        return null;
    }

    /**
     * Extract tên công ty tiếng Việt
     */
    private function extractCompanyName(string $text): ?string
    {
        $patterns = [
            // Pattern "CÔNG TY TNHH/CỔ PHẦN/..." (ưu tiên cao nhất)
            '/(CÔNG\s*TY\s*(?:TNHH|CỔ\s*PHẦN|CP|TRÁCH\s*NHIỆM\s*HỮU\s*HẠN|HỢP\s*DANH|TƯ\s*NHÂN)[^\n]{5,200})/iu',
            
            // OCR pattern với dấu (CONG TY CO PHAN...)
            '/(CONG\s*TY\s*(?:TNHH|CO\s*PHAN|CP)[^\n]{5,200})/iu',
            
            // Pattern với label "Tên công ty viết bằng tiếng Việt:" + CÔNG TY...
            '/Tên\s*(?:công\s*ty\s*)?viết\s*bằng\s*tiếng\s*Việt[\s:]+([^\n]*(?:CÔNG\s*TY|CONG\s*TY)[^\n]+)/iu',
            
            // Pattern "1. Tên công ty" + dòng tiếp theo
            '/1\.\s*Tên\s*(?:công\s*ty|doanh\s*nghiệp)[^\n]*\n\s*([^\n]+)/iu',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $m)) {
                $name = trim($m[1]);
                $name = $this->cleanCompanyName($name);
                
                if ($name && mb_strlen($name) >= 10 && mb_strlen($name) <= 300) {
                    return $name;
                }
            }
        }
        
        return null;
    }

    /**
     * Clean tên công ty
     */
    private function cleanCompanyName(string $name): string
    {
        // Loại bỏ label còn sót (viết bằng tiếng Việt:, Tên công ty:, etc)
        $name = preg_replace('/^.*?(?:vi[eế]t\s*b[ằa]ng\s*ti[eế]ng\s*Vi[eệ]t[\s:]+)/iu', '', $name) ?? $name;
        $name = preg_replace('/^(?:\d+\.\s*)?(?:Tên\s*)?(?:công\s*ty\s*)?[\s:]+/iu', '', $name) ?? $name;
        
        // Loại bỏ phần tiếng Anh nếu nằm trên cùng dòng
        $name = preg_replace('/\s*Tên\s*(?:công\s*ty\s*)?(?:viết\s*bằng\s*)?tiếng\s*(?:Anh|nước\s*ngoài).*$/iu', '', $name) ?? $name;
        
        // Loại bỏ phần số/ngày phía sau
        $name = preg_replace('/\s*(?:2\.\s*)?Mã\s*số.*$/iu', '', $name) ?? $name;
        
        // Normalize whitespace
        $name = preg_replace('/\s+/', ' ', $name) ?? $name;
        
        return trim($name);
    }

    /**
     * Extract tên tiếng Anh
     */
    private function extractCompanyNameEn(string $text): ?string
    {
        $patterns = [
            // Pattern với label
            '/Tên\s*(?:công\s*ty\s*)?(?:viết\s*bằng\s*)?tiếng\s*(?:Anh|nước\s*ngoài)[\s:]+([A-Z][A-Z\s&\-\.,\']+(?:COMPANY|CO\.|CO|LTD|CORPORATION|CORP|TRADING|HOLDING|JSC|LLC|INC)[A-Z\s\-\.]*)/iu',
            
            // Pattern tên tiếng Anh đứng một mình
            '/\b([A-Z][A-Z\s&\-\.]+(?:JOINT\s*STOCK\s*COMPANY|COMPANY\s*LIMITED|CO\.,?\s*LTD|CORPORATION|TRADING|INVESTMENT|REAL\s*ESTATE))/i',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $m)) {
                $name = trim($m[1]);
                $name = preg_replace('/\s+/', ' ', $name);
                
                if (strlen($name) >= 10 && strlen($name) <= 250) {
                    return $name;
                }
            }
        }
        
        return null;
    }

    /**
     * Extract tên viết tắt
     */
    private function extractShortName(string $text): ?string
    {
        // OCR có thể đọc "viết" thành "việt" hoặc "viet"
        $patterns = [
            // "Tên công ty viết tắt:" hoặc "Tên công ty việt tắt:" (OCR sai dấu)
            '/Tên\s*(?:công\s*ty\s*)?vi[eếệ]t\s*t[aắă]t[\s:]+([^\n]{2,100})/iu',
            '/Tên\s*gọi\s*tắt[\s:]+([^\n]{2,100})/iu',
            // OCR pattern không dấu
            '/Ten\s*(?:cong\s*ty\s*)?vi[eệ]t\s*t[aă]t[\s:]+([^\n]{2,100})/iu',
            // Pattern với typo phổ biến
            '/Tên\s*(?:công\s*ty\s*)?v[iị][eêế][tT]\s*t[aắă]t[\s:]+([^\n]{2,100})/iu',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $m)) {
                $name = trim($m[1]);
                // Loại bỏ phần label tiếp theo nếu có
                $name = preg_replace('/\s*(?:2\.\s*)?M[aã]\s*s[oố].*$/iu', '', $name);
                $name = preg_replace('/\s*(?:\d+\.\s*)?Ng[àa]y\s*th[àa]nh.*$/iu', '', $name);
                $name = trim($name);
                
                if (mb_strlen($name) >= 2 && mb_strlen($name) <= 100) {
                    return $name;
                }
            }
        }
        return null;
    }

    /**
     * Extract địa chỉ trụ sở
     */
    private function extractAddress(string $text): ?string
    {
        $patterns = [
            // Pattern với label rõ ràng
            '/(?:4\.\s*)?Địa\s*chỉ\s*trụ\s*sở\s*chính[\s:]+([^\n]+(?:\n(?![0-9]+\.)[^\n]+)?)/iu',
            '/Địa\s*chỉ[\s:]+([^\n]+(?:Phường|Xã|Quận|Huyện|Thành\s*phố|Tỉnh|TP\.)[^\n]*)/iu',
            '/Trụ\s*sở[\s:]+([^\n]+)/iu',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $m)) {
                $address = trim($m[1]);
                // Loại bỏ label tiếp theo
                $address = preg_replace('/\s*(?:Điện\s*thoại|Email|Fax|Website).*$/iu', '', $address);
                $address = preg_replace('/\s+/', ' ', $address);
                $address = trim($address);
                
                if (mb_strlen($address) >= 15 && mb_strlen($address) <= 500) {
                    return $address;
                }
            }
        }
        
        return null;
    }

    /**
     * Extract số điện thoại
     */
    private function extractPhone(string $text): ?string
    {
        $patterns = [
            '/(?:Điện\s*thoại|ĐT|Tel|Phone|SĐT)[\s:]+([0-9\.\-\s\(\)]{9,15})/iu',
            '/\b(0[2-9][0-9]{8,9})\b/',
            '/\b(\+84\s*[0-9]{9,10})\b/',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $m)) {
                $phone = preg_replace('/[^\d+]/', '', $m[1]);
                if (strlen($phone) >= 9 && strlen($phone) <= 12) {
                    return $phone;
                }
            }
        }
        
        return null;
    }

    /**
     * Extract email
     */
    private function extractEmail(string $text): ?string
    {
        $patterns = [
            // Pattern với label Email: (có thể có khoảng trắng xung quanh @)
            '/(?:Email|E-mail)[\s:]+([a-z0-9][a-z0-9._%+-]*)\s*@\s*([a-z0-9][a-z0-9.-]*\.[a-z]{2,})/i',
            // Pattern email chuẩn
            '/(?:Email|E-mail)[\s:]+([a-z0-9][a-z0-9._%+-]*@[a-z0-9][a-z0-9.-]*\.[a-z]{2,})/i',
            // Pattern email đứng một mình
            '/\b([a-z0-9](?:[a-z0-9._%+-]*[a-z0-9])?@[a-z0-9](?:[a-z0-9.-]*[a-z0-9])?\.[a-z]{2,})\b/i',
        ];
        
        foreach ($patterns as $i => $pattern) {
            if (preg_match($pattern, $text, $m)) {
                // Nếu pattern có 2 capture groups (email bị tách)
                if ($i === 0 && isset($m[2])) {
                    $email = strtolower(trim($m[1]) . '@' . trim($m[2]));
                } else {
                    $email = strtolower(trim($m[1]));
                }
                
                // Loại bỏ khoảng trắng
                $email = preg_replace('/\s+/', '', $email);
                
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    return $email;
                }
            }
        }
        
        return null;
    }

    /**
     * Extract website
     */
    private function extractWebsite(string $text): ?string
    {
        if (preg_match('/(https?:\/\/[a-z0-9][a-z0-9\-\.]*\.[a-z]{2,}[^\s]*)/i', $text, $m)) {
            return rtrim($m[1], '.,;:');
        }
        
        if (preg_match('/(?:Website|Web)[\s:]+([a-z0-9][a-z0-9\-\.]*\.[a-z]{2,})/i', $text, $m)) {
            return 'http://' . $m[1];
        }
        
        return null;
    }

    /**
     * Extract ngày cấp / ngày thành lập
     */
    private function extractIssueDate(string $text): ?string
    {
        $patterns = [
            '/(?:Ngày\s*(?:cấp|thành\s*lập|đăng\s*ký))[\s:]+(\d{1,2}[\/\-\.]\d{1,2}[\/\-\.]\d{4})/iu',
            '/(\d{1,2}[\/\-\.]\d{1,2}[\/\-\.](19|20)\d{2})/',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $m)) {
                return $this->parseDate($m[1]);
            }
        }
        
        return null;
    }

    /**
     * Extract tỉnh/thành phố
     */
    private function extractProvince(string $text): ?string
    {
        $provinces = [
            'Hà Nội' => ['Hà Nội', 'Ha Noi', 'Hanoi', 'TP. Hà Nội', 'Thành phố Hà Nội'],
            'Hồ Chí Minh' => ['Hồ Chí Minh', 'HCM', 'TP.HCM', 'TPHCM', 'Ho Chi Minh', 'Sài Gòn'],
            'Đà Nẵng' => ['Đà Nẵng', 'Da Nang', 'TP. Đà Nẵng'],
            'Hải Phòng' => ['Hải Phòng', 'Hai Phong'],
            'Cần Thơ' => ['Cần Thơ', 'Can Tho'],
            'Bình Dương' => ['Bình Dương', 'Binh Duong'],
            'Đồng Nai' => ['Đồng Nai', 'Dong Nai', 'Biên Hòa'],
            'Bà Rịa - Vũng Tàu' => ['Bà Rịa', 'Vũng Tàu', 'Ba Ria', 'Vung Tau'],
            'Bắc Ninh' => ['Bắc Ninh', 'Bac Ninh'],
            'Bắc Giang' => ['Bắc Giang', 'Bac Giang'],
            'Hưng Yên' => ['Hưng Yên', 'Hung Yen'],
            'Hải Dương' => ['Hải Dương', 'Hai Duong'],
            'Thái Nguyên' => ['Thái Nguyên', 'Thai Nguyen'],
            'Nam Định' => ['Nam Định', 'Nam Dinh'],
            'Thái Bình' => ['Thái Bình', 'Thai Binh'],
            'Nghệ An' => ['Nghệ An', 'Nghe An', 'Vinh'],
            'Thanh Hóa' => ['Thanh Hóa', 'Thanh Hoa'],
            'Khánh Hòa' => ['Khánh Hòa', 'Khanh Hoa', 'Nha Trang'],
            'Quảng Ninh' => ['Quảng Ninh', 'Quang Ninh', 'Hạ Long'],
            'Lâm Đồng' => ['Lâm Đồng', 'Lam Dong', 'Đà Lạt'],
            'Long An' => ['Long An'],
            'Tiền Giang' => ['Tiền Giang', 'Tien Giang'],
            'An Giang' => ['An Giang'],
            'Kiên Giang' => ['Kiên Giang', 'Kien Giang', 'Phú Quốc'],
            'Quảng Nam' => ['Quảng Nam', 'Quang Nam', 'Hội An'],
            'Bình Định' => ['Bình Định', 'Binh Dinh', 'Quy Nhơn'],
            'Đắk Lắk' => ['Đắk Lắk', 'Dak Lak', 'Buôn Ma Thuột'],
            'Gia Lai' => ['Gia Lai', 'Pleiku'],
            'Phú Thọ' => ['Phú Thọ', 'Phu Tho'],
            'Vĩnh Phúc' => ['Vĩnh Phúc', 'Vinh Phuc'],
        ];
        
        foreach ($provinces as $standard => $variants) {
            foreach ($variants as $variant) {
                if (mb_stripos($text, $variant) !== false) {
                    return $standard;
                }
            }
        }
        
        return null;
    }

    /**
     * Extract vốn điều lệ
     */
    private function extractCapital(string $text): ?float
    {
        $patterns = [
            // Vốn điều lệ: xxx VNĐ
            '/(?:Vốn\s*điều\s*lệ|Vốn\s*đăng\s*ký|Charter\s*capital)[\s:]+([0-9.,\s]+)\s*(?:VNĐ|VND|đồng)?/iu',
            // xxx,xxx,xxx VNĐ (số với dấu phân cách)
            '/(\d{1,3}(?:[.,]\d{3})+)\s*(?:VNĐ|VND|đồng)/iu',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $m)) {
                $amount = preg_replace('/[^\d]/', '', $m[1]);
                if (strlen($amount) >= 6) { // Tối thiểu 100,000
                    return (float) $amount;
                }
            }
        }
        
        return null;
    }

    /**
     * Extract người đại diện pháp luật
     */
    private function extractLegalRepresentativeDetails(string $text): ?array
    {
        // Tìm section "Người đại diện theo pháp luật"
        $sectionPattern = '/Người\s*đại\s*diện\s*(?:theo\s*)?pháp\s*luật[\s\S]*?(?=(?:\d+\.\s*)?(?:Thành\s*viên|Cổ\s*đông|Ngành|Nơi\s*đăng\s*ký)|$)/iu';
        
        if (!preg_match($sectionPattern, $text, $sectionMatch)) {
            return null;
        }
        
        $section = $sectionMatch[0];
        
        $result = [
            'name' => null,
            'gender' => null,
            'date_of_birth' => null,
            'nationality' => 'Việt Nam',
            'id_number' => null,
            'id_type' => null,
            'id_issue_date' => null,
            'id_issue_place' => null,
            'permanent_address' => null,
            'contact_address' => null,
            'position' => null,
            'role' => 'legal_representative',
        ];
        
        // Extract họ tên
        if (preg_match('/(?:Họ\s*(?:và\s*)?tên|Họ\s*tên)[\s:]+([A-ZÀÁẢÃẠĂẰẮẲẴẶÂẦẤẨẪẬĐÈÉẺẼẸÊỀẾỂỄỆÌÍỈĨỊÒÓỎÕỌÔỒỐỔỖỘƠỜỚỞỠỢÙÚỦŨỤƯỪỨỬỮỰỲÝỶỸỴ][A-ZÀÁẢÃẠĂẰẮẲẴẶÂẦẤẨẪẬĐÈÉẺẼẸÊỀẾỂỄỆÌÍỈĨỊÒÓỎÕỌÔỒỐỔỖỘƠỜỚỞỠỢÙÚỦŨỤƯỪỨỬỮỰỲÝỶỸỴa-zàáảãạăằắẳẵặâầấẩẫậđèéẻẽẹêềếểễệìíỉĩịòóỏõọôồốổỗộơờớởỡợùúủũụưừứửữựỳýỷỹỵ\s]{3,50})/iu', $section, $m)) {
            $name = trim($m[1]);
            // Clean: loại bỏ các từ khóa không phải tên
            $name = preg_replace('/\s*(?:Giới\s*tính|Sinh\s*ngày|Ngày\s*sinh|Chức\s*danh|Quốc\s*tịch|Dân\s*tộc).*$/iu', '', $name);
            $result['name'] = trim($name);
        }
        
        // Extract giới tính
        if (preg_match('/Giới\s*tính[\s:]+([^\n]{2,15})/iu', $section, $m)) {
            $gender = mb_strtolower(trim($m[1]));
            $result['gender'] = str_contains($gender, 'nam') ? 'male' : (str_contains($gender, 'nữ') ? 'female' : null);
        }
        
        // Extract ngày sinh
        if (preg_match('/(?:Ngày\s*sinh|Sinh\s*ngày)[\s:]+(\d{1,2}[\/\-\.]\d{1,2}[\/\-\.]\d{4})/iu', $section, $m)) {
            $result['date_of_birth'] = $this->parseDate($m[1]);
        }
        
        // Extract quốc tịch
        if (preg_match('/Quốc\s*tịch[\s:]+([^\n]{2,50})/iu', $section, $m)) {
            $result['nationality'] = trim($m[1]);
        }
        
        // Extract loại giấy tờ
        if (preg_match('/Loại\s*giấy\s*tờ[^\n]*[\s:]+([^\n]{5,100})/iu', $section, $m)) {
            $idType = trim($m[1]);
            // Clean: loại bỏ các label còn sót
            $idType = preg_replace('/\s*Số\s*giấy\s*tờ.*$/iu', '', $idType);
            $result['id_type'] = trim($idType);
        }
        
        // Extract số CMND/CCCD
        if (preg_match('/(?:Số\s*giấy\s*tờ|CMND|CCCD|Căn\s*cước|Số\s*định\s*danh)[\s:]*(?:pháp\s*lý)?[\s:]*(?:của\s*cá\s*nhân)?[\s:]*(?:số)?[\s:]*(\d{9,12})/iu', $section, $m)) {
            $result['id_number'] = trim($m[1]);
        }
        
        // Extract ngày cấp CMND
        if (preg_match('/Ngày\s*cấp[\s:]+(\d{1,2}[\/\-\.]\d{1,2}[\/\-\.]\d{4})/iu', $section, $m)) {
            $result['id_issue_date'] = $this->parseDate($m[1]);
        }
        
        // Extract nơi cấp
        if (preg_match('/Nơi\s*cấp[\s:]+([^\n]{3,100})/iu', $section, $m)) {
            $place = trim($m[1]);
            // Loại bỏ các label còn sót
            $place = preg_replace('/^\s*(?:Địa\s*chỉ\s*(?:thường\s*trú|liên\s*lạc)[\s:]+)/iu', '', $place);
            $place = preg_replace('/\s*Địa\s*chỉ\s*(?:thường\s*trú|liên\s*lạc).*$/iu', '', $place);
            $result['id_issue_place'] = trim($place) ?: null;
        }
        
        // Extract địa chỉ thường trú
        if (preg_match('/Địa\s*chỉ\s*thường\s*trú[\s:]+([^\n]{10,250})/iu', $section, $m)) {
            $result['permanent_address'] = trim($m[1]);
        }
        
        // Extract địa chỉ liên lạc
        if (preg_match('/Địa\s*chỉ\s*liên\s*lạc[\s:]+([^\n]{10,250})/iu', $section, $m)) {
            $result['contact_address'] = trim($m[1]);
        }
        
        // Extract chức danh
        if (preg_match('/Chức\s*danh[\s:]+([^\n]{3,80})/iu', $section, $m)) {
            $result['position'] = trim($m[1]);
        }
        
        return $result['name'] ? $result : null;
    }

    /**
     * Extract danh sách ngành nghề kinh doanh
     */
    private function extractIndustries(string $text): array
    {
        $industries = [];
        
        // Loại bỏ dòng "Thời gian đăng từ ngày..." vì gây nhiễu
        $cleanText = preg_replace('/Th[oờ]i\s*gian\s*[đd][ăa]ng\s*t[ừu]\s*ng[àa]y[^\n]+/iu', '', $text) ?? $text;
        // Loại bỏ page markers
        $cleanText = preg_replace('/===\s*PAGE\s*\d+\s*END\s*===/iu', '', $cleanText) ?? $cleanText;
        
        // Pattern 1: Tên ngành + Mã ngành (4 số) ở cuối dòng
        // Ví dụ: "Dịch vụ hỗ trợ tổng hợp 8110"
        // Hoặc: "Dịch vụ trung gian cho hoạt động bất động sản 6821(Chính)"
        $pattern1 = '/([A-ZĐa-zđÀÁẢÃẠĂẰẮẲẴẶÂẦẤẨẪẬÈÉẺẼẸÊỀẾỂỄỆÌÍỈĨỊÒÓỎÕỌÔỒỐỔỖỘƠỜỚỞỡỢÙÚỦŨỤƯỪỨỬỮỰỲÝỶỸỴ][^\n\d]{3,200}?)\s+(\d{4})(?:\s*\(?\s*(?:Ch[íi]nh|Chinh)\s*\)?)?(?:\s|$|\n)/u';
        
        // Pattern 2: Mã ngành ở đầu + Tên ngành (cho table format)
        // Ví dụ: "8110 Dịch vụ hỗ trợ tổng hợp"
        $pattern2 = '/(?:^|\n)\s*(\d{4})\s+([A-ZĐa-zđÀÁẢÃẠĂẰẮẲẴẶÂẦẤẨẪẬÈÉẺẼẸÊỀẾỂỄỆÌÍỈĨỊÒÓỎÕỌÔỒỐỔỖỘƠỜỚỞỡỢÙÚỦŨỤƯỪỨỬỮỰỲÝỶỸỴ][^\n]{3,200})/u';
        
        // Pattern 3: STT. Tên ngành + Mã ngành (format table với STT)
        // Ví dụ: "1. Dịch vụ hỗ trợ tổng hợp 8110" hoặc "1. |Dịch vụ... 8110"
        $pattern3 = '/\d+\.?\s*[\|_]?\s*([A-ZĐa-zđÀÁẢÃẠĂẰẮẲẴẶÂẦẤẨẪẬÈÉẺẼẸÊỀẾỂỄỆÌÍỈĨỊÒÓỎÕỌÔỒỐỔỖỘƠỜỚỞỡỢÙÚỦŨỤƯỪỨỬỮỰỲÝỶỸỴ][^\n\d]{3,200}?)\s+(\d{4})(?:\s*\(?\s*(?:Ch[íi]nh|Chinh)\s*\)?)?/u';
        
        // Pattern 4: Mã ngành đứng riêng trong table (chỉ mã ngành 4 số sau khoảng trắng)
        $pattern4 = '/\s(\d{4})(?:\s*\(?\s*(?:Ch[íi]nh|Chinh)\s*\)?)?(?:\s*$|\s*\n)/u';
        
        // Extract với pattern 1 (tên trước, mã sau - ưu tiên cao nhất)
        if (preg_match_all($pattern1, $cleanText, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $description = trim($match[1]);
                $code = trim($match[2]);
                $this->addIndustry($industries, $code, $description, $match[0]);
            }
        }
        
        // Extract với pattern 3 (STT + tên + mã)
        if (preg_match_all($pattern3, $cleanText, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $description = trim($match[1]);
                $code = trim($match[2]);
                $this->addIndustry($industries, $code, $description, $match[0]);
            }
        }
        
        // Extract với pattern 2 (mã trước, tên sau)
        if (preg_match_all($pattern2, $cleanText, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $code = trim($match[1]);
                $description = trim($match[2]);
                $this->addIndustry($industries, $code, $description, $match[0]);
            }
        }
        
        // Chỉ giữ 1 ngành chính (ngành đầu tiên được đánh dấu hoặc ngành đầu tiên)
        $hasMain = false;
        foreach ($industries as &$ind) {
            if ($ind['is_main']) {
                if ($hasMain) {
                    $ind['is_main'] = false; // Chỉ giữ ngành chính đầu tiên
                } else {
                    $hasMain = true;
                }
            }
        }
        
        // Nếu không có ngành nào được đánh dấu chính, lấy ngành đầu tiên
        if (!$hasMain && !empty($industries)) {
            $industries[0]['is_main'] = true;
        }
        
        return $industries;
    }
    
    /**
     * Helper: Thêm ngành nghề vào danh sách (tránh trùng lặp)
     */
    private function addIndustry(array &$industries, string $code, string $description, string $fullMatch): void
    {
        // Validate mã ngành (4 số, không phải năm, không phải MST)
        $codeInt = (int) $code;
        if ($codeInt < 1000 || ($codeInt >= 1900 && $codeInt <= 2100)) {
            return;
        }
        
        // Bỏ qua nếu description chứa "mã số doanh nghiệp" hoặc "MST"
        if (preg_match('/(?:mã\s*số\s*doanh\s*nghiệp|MST|MSDN)/iu', $description)) {
            return;
        }
        
        // Check ngành chính
        $isMain = (bool) preg_match('/\(?\s*(?:Ch[íi]nh|Chinh)\s*\)?/iu', $fullMatch);
        
        // Clean description
        $description = preg_replace('/^\d+\.?\s*[\|_]?\s*/u', '', $description); // Bỏ STT
        $description = preg_replace('/\s*[\|_].*$/u', '', $description);
        $description = preg_replace('/\s*\(?\s*(?:Ch[íi]nh|Chinh)\s*\)?/iu', '', $description);
        $description = preg_replace('/\s+/', ' ', $description);
        $description = trim($description, " \t\n\r\0\x0B-:.|[]_");
        
        // Bỏ qua nếu description chứa từ khóa không hợp lệ
        if (preg_match('/(?:PAGE|END|ngày|tháng|năm|đến ngày|Vốn điều lệ)/iu', $description)) {
            return;
        }
        
        // Validate
        if (mb_strlen($description) < 5 || mb_strlen($description) > 500) {
            return;
        }
        
        // Tránh trùng lặp
        foreach ($industries as &$ind) {
            if ($ind['code'] === $code) {
                // Cập nhật is_main nếu tìm thấy
                if ($isMain) {
                    $ind['is_main'] = true;
                }
                return;
            }
        }
        
        $industries[] = [
            'code' => $code,
            'description' => $description,
            'is_main' => $isMain,
        ];
    }

    /**
     * Fallback extract ngành nghề - không sử dụng vì dễ nhầm lẫn với năm
     */
    private function extractIndustriesFallback(string $text): array
    {
        // Không sử dụng fallback vì dễ nhầm lẫn năm (2024, 2025) với mã ngành
        return [];
    }

    /**
     * Extract danh sách cổ đông/thành viên góp vốn
     */
    private function extractShareholders(string $text): array
    {
        $shareholders = [];
        
        // Tìm section cổ đông (từ "Cổ đông sáng lập" đến "Cổ đông là nhà đầu tư nước ngoài" hoặc "Người đại diện")
        $sectionPattern = '/(?:[0-9]+\.\s*)?(?:C[oô]\s*[dđ][oô]ng|Th[àa]nh\s*vi[eê]n)\s*(?:s[áa]ng\s*l[aậ]p|g[óo]p\s*v[oố]n)?([\s\S]*?)(?=[0-9]+\.\s*(?:C[oô]\s*[dđ][oô]ng\s*l[àa]|Ng[ưu][oờ]i\s*[dđ][aạ]i\s*di[eệ]n)|$)/iu';
        
        if (!preg_match($sectionPattern, $text, $sectionMatch)) {
            return [];
        }
        
        $section = $sectionMatch[1];
        
        // Phương pháp 1: Tìm tất cả các cặp (tỷ lệ góp vốn, CMND) trong section
        // Pattern: xx,xxx + ký tự bất kỳ + số CMND 9-12 chữ số
        $dataPattern = '/(\d{1,3}[.,]\d{3})[^\d]*?(0?\d{9,11})/u';
        
        if (preg_match_all($dataPattern, $section, $dataMatches, PREG_OFFSET_CAPTURE)) {
            foreach ($dataMatches[0] as $i => $match) {
                $fullMatch = $match[0];
                $position = $match[1];
                $percentage = str_replace(',', '.', $dataMatches[1][$i][0]);
                $idNumber = $dataMatches[2][$i][0];
                
                // Fix CMND: thêm số 0 đầu nếu thiếu (CMND mới có 12 số, bắt đầu bằng 0)
                if (strlen($idNumber) == 11) {
                    $idNumber = '0' . $idNumber;
                } elseif (strlen($idNumber) == 10 && $idNumber[0] != '0') {
                    $idNumber = '0' . $idNumber;
                }
                
                // Bỏ qua nếu giống số điện thoại
                if (preg_match('/^0[3-9]/', $idNumber)) {
                    continue;
                }
                
                // Tìm tên cổ đông phía trước (trong 600 ký tự)
                $beforeText = mb_substr($section, max(0, $position - 600), min($position, 600));
                
                // Tìm STT + Tên viết hoa gần nhất
                $name = $this->extractShareholderName($beforeText);
                
                if (!$name) {
                    continue;
                }
                
                // Kiểm tra trùng lặp
                $exists = false;
                foreach ($shareholders as $sh) {
                    if ($sh['id_number'] === $idNumber) {
                        $exists = true;
                        break;
                    }
                }
                
                if (!$exists) {
                    $shareholders[] = [
                        'name' => $name,
                        'type' => 'individual',
                        'id_number' => $idNumber,
                        'share_percentage' => is_numeric($percentage) && $percentage <= 100 ? (float) $percentage : null,
                        'role' => 'shareholder',
                    ];
                }
            }
        }
        
        // Fallback nếu không tìm được
        if (empty($shareholders)) {
            $shareholders = $this->extractShareholdersFallback($section);
        }
        
        return $shareholders;
    }
    
    /**
     * Extract tên cổ đông từ text phía trước dữ liệu
     */
    private function extractShareholderName(string $text): ?string
    {
        // Tìm pattern: STT + TÊN VIẾT HOA (trên nhiều dòng)
        // Ví dụ: "1 VŨ DANH\n  CHUNG" hoặc "2 NGUYỄN\n  NGỌC THANH\n  HUYỀN"
        
        $nameWords = [];
        
        // Tìm từ STT cuối cùng
        if (preg_match_all('/(\d)\s+([A-ZÀÁẢÃẠĂẰẮẲẴẶÂẦẤẨẪẬĐÈÉẺẼẸÊỀẾỂỄỆÌÍỈĨỊÒÓỎÕỌÔỒỐỔỖỘƠỜỚỞỠỢÙÚỦŨỤƯỪỨỬỮỰỲÝỶỸỴVŨÙƯ]+)/u', $text, $sttMatches, PREG_SET_ORDER)) {
            // Lấy match cuối cùng
            $lastMatch = end($sttMatches);
            $sttPos = mb_strrpos($text, $lastMatch[0]);
            
            // Lấy text từ STT đến cuối
            $nameSection = mb_substr($text, $sttPos);
            
            // Tìm tất cả từ viết HOA trong section này
            if (preg_match_all('/([A-ZÀÁẢÃẠĂẰẮẲẴẶÂẦẤẨẪẬĐÈÉẺẼẸÊỀẾỂỄỆÌÍỈĨỊÒÓỎÕỌÔỒỐỔỖỘƠỜỚỞỠỢÙÚỦŨỤƯỪỨỬỮỰỲÝỶỸỴVŨÙƯ]{2,})/u', $nameSection, $wordMatches)) {
                foreach ($wordMatches[1] as $word) {
                    // Loại bỏ các từ không phải tên (từ khóa trong table)
                    if (preg_match('/^(?:C[OỔ]|PH[AẦ]N|PHỔ|THÔNG|L[ƯU]U|ĐÃI|BI[ỂE]U|QUY[ÉE]T|HOÀN|L[AẠ]I|CÁC|KHÁC|VP|NHÀ|ĐƯỜNG|KHU|PH[ƯU][ỜO]NG|THÀNH|VI[EỆ]T|NAM|HÀ|N[ỘỌ]I|SỐ|STT|BÁN|ĐẢO|LINH|ĐÀM|LIỆT|PHỐ|THANH|MY|TÂY|CHÍ|MINH)$/ui', $word)) {
                        continue;
                    }
                    
                    // Chỉ lấy từ có độ dài hợp lý
                    if (mb_strlen($word) >= 2 && mb_strlen($word) <= 15) {
                        $nameWords[] = $word;
                    }
                    
                    // Tối đa 5 từ cho tên
                    if (count($nameWords) >= 5) {
                        break;
                    }
                }
            }
        }
        
        // Validate và format tên
        if (count($nameWords) < 2) {
            return null;
        }
        
        // Ghép tên 
        $name = implode(' ', $nameWords);
        
        // Chuẩn hóa Title Case trước
        $name = mb_convert_case($name, MB_CASE_TITLE, 'UTF-8');
        
        // Fix tên bị OCR sai - sử dụng str_replace trực tiếp
        $ocrFixes = [
            // Tên ghép dính
            'Vùũdanh' => 'Vũ Danh',
            'Vũũdanh' => 'Vũ Danh', 
            'Vuudanh' => 'Vũ Danh',
            // Họ
            'Nguyên' => 'Nguyễn',
            'Nguyen' => 'Nguyễn',
            'Nguyền' => 'Nguyễn',
            // Tên
            'Huyen' => 'Huyền',
            'Truong' => 'Trường',
            'Ngoc' => 'Ngọc',
            'Thanh' => 'Thanh',
            'Giang' => 'Giang',
            'Chung' => 'Chung',
        ];
        
        foreach ($ocrFixes as $wrong => $correct) {
            $name = str_ireplace($wrong, $correct, $name);
        }
        
        $name = preg_replace('/\s+/', ' ', $name);
        
        return trim($name);
    }
    /**
     * Fallback extract cổ đông
     */
    private function extractShareholdersFallback(string $text): array
    {
        $shareholders = [];
        
        // Pattern: Tìm CMND 9-12 số (bắt đầu bằng 0) với tỷ lệ % phía trước
        // OCR có thể nhận | thành Ì, I, l, /, etc và có thể thiếu số
        $pattern = '/(\d{1,3}[.,]\d{3})[^\d]*(0\d{8,11})/u';
        
        if (preg_match_all($pattern, $text, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) {
            foreach ($matches as $match) {
                $percentage = str_replace(',', '.', $match[1][0]);
                $idNumber = $match[2][0];
                $pos = $match[0][1];
                
                // Bỏ qua nếu giống số điện thoại
                if (preg_match('/^0[3-9]/', $idNumber)) {
                    continue;
                }
                
                // Lấy text phía trước để tìm tên
                $beforeText = mb_substr($text, max(0, $pos - 500), min($pos, 500));
                
                // Tìm các từ viết hoa (tên cổ đông)
                $nameWords = [];
                if (preg_match_all('/([A-ZÀÁẢÃẠĂẰẮẲẴẶÂẦẤẨẪẬĐÈÉẺẼẸÊỀẾỂỄỆÌÍỈĨỊÒÓỎÕỌÔỒỐỔỖỘƠỜỚỞỠỢÙÚỦŨỤƯỪỨỬỮỰỲÝỶỸỴVŨ]{2,})/u', $beforeText, $wordMatches)) {
                    foreach ($wordMatches[1] as $word) {
                        // Bỏ qua các từ không phải tên
                        if (preg_match('/^(?:C[OỔ]|PH[AẦ]N|PHỔ|THÔNG|L[ƯU]U|ĐÃI|BI[ỂE]U|QUY[ÉE]T|HOÀN|L[AẠ]I|CÁC|KHÁC|PHÒ?NG|NHÀ|ĐƯỜNG|KHU|PH[ƯU][ỜO]NG|THÀNH|VI[EỆ]T|NAM|HÀ|N[ỘỌ]I|VP|STT|TỔNG|PAGE|END)$/u', $word)) {
                            continue;
                        }
                        if (mb_strlen($word) >= 2 && mb_strlen($word) <= 15) {
                            $nameWords[] = $word;
                        }
                    }
                }
                
                // Lấy 2-5 từ cuối cùng làm tên
                $nameWords = array_slice($nameWords, -5);
                if (count($nameWords) < 2) {
                    continue;
                }
                
                $name = mb_convert_case(implode(' ', $nameWords), MB_CASE_TITLE, 'UTF-8');
                
                // Kiểm tra trùng lặp
                $exists = false;
                foreach ($shareholders as $sh) {
                    if ($sh['id_number'] === $idNumber) {
                        $exists = true;
                        break;
                    }
                }
                
                if (!$exists) {
                    $shareholders[] = [
                        'name' => $name,
                        'type' => 'individual',
                        'id_number' => $idNumber,
                        'share_percentage' => is_numeric($percentage) && $percentage <= 100 ? (float) $percentage : null,
                        'role' => 'shareholder',
                    ];
                }
                
                if (count($shareholders) >= 20) {
                    break;
                }
            }
        }
        
        return $shareholders;
    }

    /**
     * Helper: Parse date string thành Y-m-d format
     */
    private function parseDate(string $dateStr): ?string
    {
        $parts = preg_split('/[\/\-\.]/', $dateStr);
        if (count($parts) !== 3) {
            return null;
        }
        
        $day = (int) $parts[0];
        $month = (int) $parts[1];
        $year = (int) $parts[2];
        
        if ($day >= 1 && $day <= 31 && $month >= 1 && $month <= 12 && $year >= 1900 && $year <= 2100) {
            return sprintf('%04d-%02d-%02d', $year, $month, $day);
        }
        
        return null;
    }

    /**
     * Validate dữ liệu
     */
    private function validateData(array $data, string $gcsPath): void
    {
        if (empty($data['tax_code'])) {
            throw new \Exception("Không tìm thấy mã số thuế trong PDF: {$gcsPath}");
        }
        
        if (!preg_match('/^\d{10,13}$/', $data['tax_code'])) {
            throw new \Exception("Mã số thuế không hợp lệ: {$data['tax_code']}");
        }
        
        Log::info('PDF Parse Result', [
            'tax_code' => $data['tax_code'],
            'company_name' => $data['company_name'] ? mb_substr($data['company_name'], 0, 50) : null,
            'has_address' => !empty($data['address']),
            'has_phone' => !empty($data['phone']),
            'has_email' => !empty($data['email']),
            'has_legal_rep' => !empty($data['legal_representative']),
            'industries_count' => count($data['industries'] ?? []),
            'shareholders_count' => count($data['shareholders'] ?? []),
        ]);
    }

    /**
     * Parse GCS path từ URL
     */
    private function parseGcsPath(string $url): string
    {
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            throw new \Exception("URL không hợp lệ: {$url}");
        }
        
        $path = parse_url($url, PHP_URL_PATH);
        $path = ltrim($path, '/');
        
        if (empty($path)) {
            throw new \Exception("Không thể parse GCS path từ URL: {$url}");
        }
        
        return $path;
    }

    /**
     * Kiểm tra command có tồn tại không
     */
    private function commandExists(string $command): bool
    {
        $which = PHP_OS_FAMILY === 'Windows' ? 'where' : 'which';
        exec("{$which} {$command} 2>&1", $output, $returnVar);
        return $returnVar === 0;
    }

    /**
     * Xóa thư mục và toàn bộ nội dung
     */
    private function removeDirectory(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }
        
        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            is_dir($path) ? $this->removeDirectory($path) : @unlink($path);
        }
        @rmdir($dir);
    }
}
