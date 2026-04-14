<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cookie;
// use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use App\Helpers\Url;
use App\Http\Controllers\ExchangeController;
use App\Http\Controllers\BlogController;
use App\Models\Industry;
use App\Models\Category;
use App\Models\Page;
use App\Models\CategoryBlog;
use App\Models\CompanyCount;
use App\Models\CompanyIndustry;
use App\Models\CompanyProvince;

use Illuminate\Support\Facades\Auth;

use App\Services\HtmlCacheService;
use App\Services\HeaderMainService;


class RoutingController extends Controller{

    public function routing(Request $request, HtmlCacheService $htmlCacheService)
    {
        // 1. Xử lý đường dẫn và giải mã URL
        $slug = $request->path();
        $decodedSlug = urldecode($slug);
        $tmpSlug = explode('/', $decodedSlug);

        // Loại bỏ phần tử rỗng và các phần không cần thiết (ví dụ: 'public')
        $arraySlug = array_filter($tmpSlug, function ($part) {
            return !empty($part) && $part !== 'public';
        });

        // Loại bỏ hashtag và query string từ phần cuối cùng của đường dẫn
        $lastKey = count($arraySlug) - 1;
        $arraySlug[$lastKey] = preg_replace('#([\?|\#]+).*$#imsU', '', end($arraySlug));
        $urlRequest = implode('/', $arraySlug);

        // 2. Kiểm tra xem URL có tồn tại trong cơ sở dữ liệu không
        $itemSeo = Url::checkUrlExists($urlRequest);

        // // Nếu URL không khớp, redirect về URL chính xác
        // if (!empty($itemSeo->slug_full) && $itemSeo->slug_full !== $urlRequest) {
        //     return Redirect::to($itemSeo->slug_full, 301);
        // }

        // 3. Nếu URL hợp lệ, xử lý tiếp
        if (!empty($itemSeo->type)) {
            // Thiết lập ngôn ngữ và cấu hình theo IP
            $language = $itemSeo->language;
            SettingController::settingLanguage($language);

            // Trang chi tiết doanh nghiệp (company_info): không cache HTML trang để tiết kiệm ổ cứng,
            // vẫn tải/xây dựng cache menu qua HeaderMainService trong fetchDataForRouting
            if ($itemSeo->type === 'company_info') {
                $htmlContent = $this->fetchDataForRouting($itemSeo, $language);
                echo $htmlContent ?? \App\Http\Controllers\ErrorController::error404();
                return;
            }

            // Tạo key cache
            $paramsSlug = request()->only('search', 'page');
            $cacheKey = self::buildNameCache($itemSeo->slug_full, $paramsSlug);

            // Dùng HtmlCacheService để lấy hoặc render
            $htmlContent = $htmlCacheService->getOrRender($cacheKey, function () use ($itemSeo, $language) {
                return $this->fetchDataForRouting($itemSeo, $language);
            });

            echo $htmlContent;
        } else {
            return \App\Http\Controllers\ErrorController::error404();
        }
    }

    /**
     * Hàm hỗ trợ để lấy dữ liệu cho routing và render HTML
     *
     * @param $itemSeo
     * @param $language
     * @param string $menuHtml - HTML của menu được truyền từ bên ngoài
     * @return string|null
     */
    private function fetchDataForRouting($itemSeo, $language, string $menuHtml = ''): ?string
    {
        // Breadcrumb - truyền thêm itemSeo để xử lý trường hợp trang hiện tại không có trong breadcrumb (như post_info có hậu tố ngẫu nhiên)
        $breadcrumb = Url::buildBreadcrumb($itemSeo->slug_full, $itemSeo);

        // Thông tin cơ bản
        $modelName = config('tablemysql.' . $itemSeo->type . '.model_name');
        if (!$modelName) return null;

        $modelInstance = resolve("\App\Models\\$modelName");
        $idSeo = $itemSeo->id;

        // lấy html header main menu
        $menuHtml = app(HeaderMainService::class)->getMenuHtml($language);

        // Lấy dữ liệu chính
        $item = $modelInstance::select('*')
            ->whereHas('seos', function ($query) use ($idSeo) {
                $query->where('seo_id', $idSeo);
            })
            ->with('seo', 'seos')
            ->first();

        if (!$item) return null;

        // Thêm menuHtml và breadcrumb vào dữ liệu chung
        $sharedData = compact('menuHtml', 'breadcrumb');

        // dd($itemSeo->type);

        // Xử lý theo từng loại type
        switch ($itemSeo->type) {
            case 'tag_info':
            case 'page_info':
                return $this->handlePageInfo($item, $itemSeo, $language, $sharedData);

            case 'post_info':
                return $this->handlePostInfo($item, $itemSeo, $language, $sharedData);

            case 'category_blog':
                return $this->handleCategoryBlog($item, $itemSeo, $language, $sharedData);

            case 'blog_info':
                return $this->handleBlogInfo($item, $itemSeo, $language, $sharedData);

            case 'category_place':
                return $this->handleCategoryPlace($item, $itemSeo, $language, $sharedData);

            case 'place_info':
                return $this->handlePlaceInfo($item, $itemSeo, $language, $sharedData);



            case 'company_info':
                return $this->handleCompanyInfo($item, $itemSeo, $language, $sharedData);

            case 'company_province':
                return $this->handleCompanyProvince($item, $itemSeo, $language, $sharedData);

            case 'company_industry':
                return $this->handleCompanyIndustry($item, $itemSeo, $language, $sharedData);

            case 'company_time':
                return $this->handleCompanyTime($item, $itemSeo, $language, $sharedData);

            default:
                foreach (config("main_" . config('app.name') . ".category_type") as $typeConfig) {
                    if ($itemSeo->type === $typeConfig['key']) {
                        return $this->handleCategoryType($item, $itemSeo, $language, $sharedData);
                    }
                }
        }

        return null; // Trường hợp không khớp type nào
    }

    private function handlePageInfo($item, $itemSeo, $language, array $sharedData)
    {
        // Trường hợp đặc biệt: Về chúng tôi
        if (!empty($item->type->code) && $item->type->code === 'about_us') {
            $dataContent = CategoryMoneyController::buildTocContentMain($itemSeo->contents, $language);

            return view('main.page.about-us', array_merge([
                'item' => $item,
                'itemSeo' => $itemSeo,
                'language' => $language,
                'dataContent' => $dataContent,
            ], $sharedData))->render();
        }
        
        // Trường hợp đặc biệt: danh bạ doanh nghiệp
        if (!empty($item->type->code) && $item->type->code === 'company_directory') {
            // lấy danh sách company_province
            $provinces  = CompanyProvince::select('*')
                            ->get();
            // lấy danh sách company_industry
            $industries = CompanyIndustry::select('*')
                            ->with('infoIndustry.children')
                            ->get();
            return view('main.company.index', array_merge([
                'item' => $item,
                'itemSeo' => $itemSeo,
                'provinces' => $provinces,
                'industries'    => $industries,
                'language' => $language,
            ], $sharedData))->render();
        }

        // Trường hợp đặc biệt: Cảnh báo lừa đảo
        if (!empty($item->type->code) && $item->type->code === 'report_page') {
            return view('main.report.index', array_merge([
                'item' => $item,
                'itemSeo' => $itemSeo,
                'language' => $language,
            ], $sharedData))->render();
        }

        // Trường hợp đặc biệt: Hỗ trợ & bảng giá
        if (!empty($item->type->code) && $item->type->code === 'support') {
            $dataContent = CategoryMoneyController::buildTocContentMain($itemSeo->contents, $language);

            $sidebarPages = Page::select('*')
                ->whereHas('type', fn($query) => $query->where('code', 'support'))
                ->where('show_sidebar', 1)
                ->with('seo', 'seos')
                ->get();

            return view('main.support.index', array_merge([
                'item' => $item,
                'itemSeo' => $itemSeo,
                'dataContent' => $dataContent,
                'sidebarPages' => $sidebarPages,
                'language' => $language,
            ], $sharedData))->render();
        }

        // Mặc định: trang thông thường
        $addTocContent = [];
        if (!empty($itemSeo->faqs) && $itemSeo->faqs->isNotEmpty()) {
            $addTocContent[] = [
                'id' => 'cau-hoi-thuong-gap',
                'name' => 'h2',
                'title' => config("data_language_1.{$language}.question_and_answer"),
            ];
        }

        $dataContent = CategoryMoneyController::buildTocContentMain($itemSeo->contents, $language, $addTocContent);
        $services = Category::select('*')->with('seo', 'seos', 'tags')->get();

        return view('main.page.index', array_merge([
            'item' => $item,
            'itemSeo' => $itemSeo,
            'dataContent' => $dataContent,
            'services' => $services,
            'language' => $language,
        ], $sharedData))->render();
    }

    private function handlePostInfo($item, $itemSeo, $language, array $sharedData)
    {
        return view('main.post.index', array_merge([
            'item' => $item,
            'itemSeo' => $itemSeo,
            'language' => $language,
        ], $sharedData))->render();
    }

    private function handleCompanyProvince($item, $itemSeo, $language, array $sharedData)
    {
        // Lấy cả hai số lượng trong một truy vấn
        $counts = CompanyCount::select('reference_type', 'total')
            ->whereIn('reference_type', ['province_info', 'company_province', 'company_gold_of_province'])
            ->whereIn('reference_id', [$item->infoProvince->id, $item->id, $item->id])
            ->get()
            ->pluck('total', 'reference_type');

        // Lấy số lượng, mặc định là 0 nếu không tìm thấy
        $countCommunes      = $counts['province_info'] ?? 0;
        $countCompanies     = $counts['company_province'] ?? 0;
        $countVipCompanies  = $counts['company_gold_of_province'] ?? 0;
        // Tính countCompanyGold bằng 1/10 của countCompanies, làm tròn đến hàng trăm
        $countCompanyGold   = round($countCompanies / 10, -2);

        return view('main.companyProvince.index', array_merge([
            'item' => $item,
            'itemSeo' => $itemSeo,
            'countCommunes' => $countCommunes,
            'countCompanies' => $countCompanies,
            'countVipCompanies' => $countVipCompanies,
            'language' => $language,
        ], $sharedData))->render();
    }

    private function handleCompanyIndustry($item, $itemSeo, $language, array $sharedData)
    {
        // Lấy cả hai số lượng trong một truy vấn
        $counts = CompanyCount::select('reference_type', 'total')
            ->whereIn('reference_type', ['company_industry', 'company_gold_of_industry'])
            ->whereIn('reference_id', [$item->id, $item->id])
            ->get()
            ->pluck('total', 'reference_type');
        $countCompanies = $counts['company_industry'] ?? 0;
        $countVipCompanies = $counts['company_gold_of_industry'] ?? 0;

        // lấy các nghành nghề con đệ quy
        $childIndustries        = Industry::getAllChildIndustriesByCode($item->infoIndustry->code)->count();

        return view('main.companyIndustry.index', array_merge([
            'item' => $item,
            'itemSeo' => $itemSeo,
            'countCompanies' => $countCompanies,
            'countVipCompanies' => $countVipCompanies,
            'language' => $language,
            'childIndustries'   => $childIndustries,
        ], $sharedData))->render();
    }

    private function handleCompanyTime($item, $itemSeo, $language, array $sharedData)
    {
        return view('main.companyTime.index', array_merge([
            'item' => $item,
            'itemSeo' => $itemSeo,
            'language' => $language,
        ], $sharedData))->render();
    }

    private function handleCategoryBlog($item, $itemSeo, $language, array $sharedData) 
    {
        $params = [
            'sort_by' => Cookie::get('sort_by') ?? null,
            'array_category_blog_id' => CategoryBlog::getTreeCategoryByInfoCategory($item, [])->pluck('id')->prepend($item->id)->toArray(),
        ];
    
        $blogs = \App\Http\Controllers\CategoryBlogController::getBlogs($params, $language)['blogs'];
        $blogFeatured = BlogController::getBlogFeatured($language);

        return view('main.categoryBlog.index', array_merge([
            'item' => $item,
            'itemSeo' => $itemSeo,
            'language' => $language,
            'blogs' => $blogs, 
            'blogFeatured' => $blogFeatured, 
        ], $sharedData))->render();
    }

    private function handleBlogInfo($item, $itemSeo, $language, array $sharedData) 
    {
        // lấy danh sách post liên quan
        $arrayIdCategoryBlog    = $item->categories->pluck('category_blog_id')->toArray();
        if(class_exists('\App\Http\Controllers\BlogController') && method_exists('\App\Http\Controllers\BlogController', 'getBlogRelatedByBlogId')) {
            $blogRelated            = BlogController::getBlogRelatedByBlogId($item->id, $arrayIdCategoryBlog, $language);
            $blogFeatured           = BlogController::getBlogFeatured($language);
        } else {
            $blogRelated = collect();
            $blogFeatured = collect();
        }

        // xây dựng toccontent 
        $dataContent            = CategoryMoneyController::buildTocContentMain($itemSeo->contents, $language);
        $htmlContent            = str_replace('<div id="tocContentMain"></div>', '<div id="tocContentMain">' . $dataContent['toc_content'] . '</div>', $dataContent['content']);

        return view('main.blog.index', array_merge([
            'item' => $item, 
            'itemSeo' => $itemSeo, 
            'blogFeatured' => $blogFeatured, 
            'blogRelated' => $blogRelated, 
            'language' => $language, 
            'htmlContent' => $htmlContent,
        ], $sharedData))->render();
    }

    private function handleCategoryPlace($item, $itemSeo, $language, array $sharedData) 
    {
        $arrayIdCategoryPlace = \App\Models\CategoryPlace::getTreeCategoryByInfoCategory($item, [])->pluck('id')->prepend($item->id)->toArray();
        
        $places = \App\Models\Place::select('*')
                ->whereHas('seos.infoSeo', function($q) use ($language) {
                     $q->where('language', $language); 
                })
                ->whereHas('categories', function($q) use ($arrayIdCategoryPlace) {
                     $q->whereIn('category_place_id', $arrayIdCategoryPlace);
                })
                ->where('status', 1)
                ->with('seo', 'seos', 'categories.infoCategory')
                ->orderBy('id', 'DESC')
                ->paginate(12);

        $htmlContent = '';
        if(!empty($itemSeo->contents) && class_exists('\App\Http\Controllers\CategoryMoneyController')) {
             $dataContent    = CategoryMoneyController::buildTocContentMain($itemSeo->contents, $language);
             $htmlContent    = $dataContent['content'] ?? '';
        }

        return view('main.categoryPlace.index', array_merge([
            'item' => $item,
            'itemSeo' => $itemSeo,
            'language' => $language,
            'places' => $places, 
            'htmlContent' => $htmlContent,
        ], $sharedData))->render();
    }

    private function handlePlaceInfo($item, $itemSeo, $language, array $sharedData) 
    {
        // Load gallery files
        $item->load('files', 'categories.infoCategory.seo');

        $htmlContent = '';
        if(!empty($itemSeo->contents) && class_exists('\App\Http\Controllers\CategoryMoneyController')) {
             $dataContent    = CategoryMoneyController::buildTocContentMain($itemSeo->contents, $language);
             $htmlContent    = $dataContent['content'] ?? '';
        }

        // Lấy các địa điểm liên quan (cùng category)
        $relatedPlaces = collect();
        $categoryIds = $item->categories->pluck('category_place_id')->toArray();
        if(!empty($categoryIds)){
            $relatedPlaces = \App\Models\Place::select('*')
                ->where('id', '!=', $item->id)
                ->where('status', 1)
                ->whereHas('categories', function($q) use ($categoryIds) {
                    $q->whereIn('category_place_id', $categoryIds);
                })
                ->whereHas('seos.infoSeo', function($q) use ($language) {
                    $q->where('language', $language);
                })
                ->with('seo')
                ->orderBy('id', 'DESC')
                ->limit(4)
                ->get();
        }

        return view('main.place.index', array_merge([
            'item' => $item, 
            'itemSeo' => $itemSeo, 
            'language' => $language, 
            'htmlContent' => $htmlContent,
            'relatedPlaces' => $relatedPlaces,
        ], $sharedData))->render();
    }



    private function handleCompanyInfo($item, $itemSeo, $language, array $sharedData)
    {
        return view('main.companyDetail.index', array_merge([
            'item' => $item,
            'itemSeo' => $itemSeo,
            'language' => $language,
        ], $sharedData))->render();
    }

    private function handleCategoryType($item, $itemSeo, $language, $breadcrumb) {
        $flagFree = in_array($itemSeo->slug, config('main_' . config('app.name') . '.url_free_wallpaper_category'));
        if ($flagFree) {
            return $this->handleFreeCategory($item, $itemSeo, $language, $breadcrumb);
        }
    
        return $this->handlePaidCategory($item, $itemSeo, $language, $breadcrumb);
    }
    
    private function handlePaidCategory($item, $itemSeo, $language, $breadcrumb) {
        // Khởi tạo các tham số tìm kiếm
        $arrayIdCategory    = Category::getArrayIdCategoryRelatedByIdCategory($item, [$item->id]);
        $viewBy             = request()->cookie('view_by') ?? 'each_set';
        $search             = request('search') ?? null;
        $params = [
            'array_category_info_id' => $arrayIdCategory,
            'view_by' => $viewBy,
            'filters' => request()->get('filters') ?? [],
            'loaded' => 0,
            'request_load' => 10,
            'sort_by' => Cookie::get('sort_by') ?? null,
            'search' => $search,
        ];
    
        // Lấy wallpapers từ controller
        $response = CategoryMoneyController::getWallpapers($params, $language);
    
        // Đảm bảo biến wallpapers luôn tồn tại
        $wallpapers = $response['wallpapers'] ?? [];
        $total = $response['total'] ?? 0;
        $loaded = $response['loaded'] ?? 0;
    
        // Xây dựng toc_content
        $dataContent = CategoryMoneyController::buildTocContentMain($itemSeo->contents, $language);
    
        // Render view
        return view('main.categoryMoney.index', compact(
            'item', 'itemSeo', 'breadcrumb', 'wallpapers', 'arrayIdCategory', 'total', 'loaded', 'language', 'viewBy', 'search', 'dataContent'
        ))->render();
    }
    
    public static function buildNameCache($slugFull, $params = []){
        $response     = '';
        if(!empty($slugFull)){
             /* xây dựng  slug */
             $tmp    = explode('/', $slugFull);
             $result = [];
             foreach($tmp as $t) if(!empty($t)) $result[] = $t;
             $response = implode('-', $result);
            /* duyệt params để lấy prefix hay # */
            if(!empty($params)){
                $part   = '';
                foreach($params as $key => $param) $part .= $key.'-'.$param;
                if(!empty($part)) $response = $response.'-'.$part;
            }
        }
        return $response;
    }
    
}
