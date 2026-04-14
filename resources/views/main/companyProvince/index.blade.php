@extends('layouts.main')
@push('cssFirstView')
    <!-- trường hợp là local thì dùng vite để chạy npm run dev lúc code -->
    @if(config('app.env')=='local')
        @vite('resources/sources/main/company-first-view.scss')
    @else
        @php
            $manifest           = json_decode(file_get_contents(public_path('build/manifest.json')), true);
            $cssFirstView       = $manifest['resources/sources/main/company-first-view.scss']['file'];
        @endphp
        <style type="text/css">
            {!! file_get_contents(asset('build/' . $cssFirstView)) !!}
        </style>
    @endif
@endpush
@push('headCustom')
<!-- ===== START:: SCHEMA ===== -->
    <!-- STRAT:: Title - Description - Social -->
    @include('main.schema.breadcrumb', compact('breadcrumb'))
    <!-- END:: Title - Description - Social -->

    <!-- STRAT:: Organization Schema -->
    @include('main.schema.organization')
    <!-- END:: Organization Schema -->

    <!-- STRAT:: Article Schema -->
    @include('main.schema.article', compact('item'))
    <!-- END:: Article Schema -->

    <!-- STRAT:: Article Schema -->
    @include('main.schema.creativeworkseries', compact('item'))
    <!-- END:: Article Schema -->
    
    {{-- <!-- STRAT:: FAQ Schema -->
    @include('main.schema.itemlist', ['data' => $categories])
    <!-- END:: FAQ Schema --> --}}

    <!-- STRAT:: Title - Description - Social -->
    @include('main.schema.social', ['item' => $item, 'lowPrice' => 1, 'highPrice' => 5])
    <!-- END:: Title - Description - Social -->

    <!-- STRAT:: FAQ Schema -->
    @include('main.schema.faq', ['data' => $itemSeo])
    <!-- END:: FAQ Schema -->
<!-- ===== END:: SCHEMA ===== -->
@endpush
@section('content')

    @include('main.snippets.breadcrumb', ['marginLeftForLogo' => true])

    <div class="pageContent">
        {{-- <!-- phần chính bài đăng -->
        <div class="layoutPageCategoryBlog container">
            <div class="layoutPageCategoryBlog_main">
                
            </div>
            <div class="layoutPageCategoryBlog_sidebar hide-990">
            </div>
        </div> --}}
        <div class="container">
            <!-- box phần title -->
            @php
                $title          = $itemSeo->title ?? '';
                $description    = $itemSeo->description ?? '';
            @endphp
            <header class="companyPage-header">
                <h1>{{ $title }}</h1>
                <p>{{ $description }}</p>
            </header>
            <!-- thống kê doanh nghiệp toàn quốc -->
            @include('main.companyProvince.banner')
            <!-- Danh sách doanh nghiệp -->
            <div id="doanh-nghiep-theo-tinh-thanh" class="companyPage-business">
                <div class="companyPage-business-title">
                    <h2>Danh sách - trang {{ request()->get('page') ?? 1 }}</h2>
                    <div><span class="highLight">{{ number_format($countCompanies) }}</span> hồ sơ</div>
                </div>
                <div class="companyPage-business-list">
                    @for($i=1;$i<=config("main_" . config('app.name') . ".paginate.per_page");++$i)
                        <div id="js_loadCompanyForPage_{{ $i }}" class="companyPage-business-list-item loading">
                            @include('main.companyProvince.item')
                        </div>
                    @endfor
                </div>
            </div>
            <!-- Pagination -->
            <div id="js_loadCompanyForPage_paginate">
                <!-- tải ajax -->
            </div>
        </div>
        
    </div>
    
@endsection
@push('modal')
    {{-- <!-- Message Add to Cart -->
    <div id="js_addToCart_idWrite">
        @include('main.cart.cartMessage', [
            'title'     => '',
            'option'    => null,
            'quantity'  => 0,
            'price'     => 0,
            'image'     => null,
            'language'  => $language
        ])
    </div> --}}
@endpush
@push('bottom')
    {{-- <!-- box thông tin liên hệ mobile -->
    @php
        $contactName = $item->contact->name ?? null;
        $imageAvatar = config('image.icon_default');
        if(!empty($item->contact->avatar_file_cloud)) {
            $imageAvatar = \App\Helpers\Image::getUrlImageCloud($item->contact->avatar_file_cloud);
        }   
    @endphp
    <div class="founderBoxMobile">
        <div class="container">
            <div class="founderBoxMobile_item avatar">
                <div class="founderBoxMobile_item_image" style="background:url('{{ $imageAvatar }}') no-repeat;background-size:100%;"></div>
            </div>
            @if(!empty($item->contact->zalo))
                <a href="https://zalo.me/{{ $item->contact->zalo }}" target="_blank" class="founderBoxMobile_item zalo">
                    <div class="founderBoxMobile_item_image"></div>
                    <div>Zalo</div>
                </a>
            @endif
            <a href="tel:{{ $item->contact->phone ?? '---' }}" class="founderBoxMobile_item phoneNumber">
                <svg class="founderBoxMobile_item_image"><use xlink:href="#icon_phone_volume"></use></svg>
                <div>{{ $item->contact->phone ?? '---' }}</div>
            </a>
        </div>
    </div> --}}

    <!-- === START:: Zalo Ring === -->
    {{-- @include('main.snippets.zaloRing') --}}
    <!-- === END:: Zalo Ring === -->
@endpush
@push('scriptCustom')
    <script type="text/javascript">

        document.addEventListener('DOMContentLoaded', function() {
            
            // tải thông tin doanh nghiệp
            loadCompanyForPage();

        });

    </script>
@endpush
