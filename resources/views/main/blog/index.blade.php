@extends('layouts.main')
@push('cssFirstView')
    <!-- trường hợp là local thì dùng vite để chạy npm run dev lúc code -->
    @if(config('app.env')=='local')
        @vite('resources/sources/main/category-blog-first-view.scss')
    @else
        @php
            $manifest           = json_decode(file_get_contents(public_path('build/manifest.json')), true);
            $cssFirstView       = $manifest['resources/sources/main/category-blog-first-view.scss']['file'];
        @endphp
        <style type="text/css">
            {!! file_get_contents(asset('build/' . $cssFirstView)) !!}
        </style>
    @endif
@endpush
@push('headCustom')
<!-- ===== START:: SCHEMA ===== -->
    <!-- STRAT:: Title - Description - Social -->
    @php
        $highPrice          = 0;
        $lowPrice           = $highPrice;
    @endphp
    @include('main.schema.social', ['item' => $item, 'lowPrice' => $lowPrice, 'highPrice' => $highPrice])
    <!-- END:: Title - Description - Social -->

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
    @include('main.schema.itemlist', ['data' => $blogs])
    <!-- END:: FAQ Schema --> --}}

    <!-- STRAT:: FAQ Schema -->
    @include('main.schema.faq', ['data' => $itemSeo])
    <!-- END:: FAQ Schema -->
<!-- ===== END:: SCHEMA ===== -->
@endpush
@section('content')

    <!-- breadcrumb -->
    @include('main.snippets.breadcrumb', ['marginLeftForLogo' => true])

    <!-- content -->
    <div class="pageContent">
        
        <!-- thân trang -->
        <div class="layoutPageCategoryBlog container">
            <div class="layoutPageCategoryBlog_main">
                <!-- tiêu đề -->
                <h1 class="titlePage">{{ $itemSeo->title }}</h1>
                <!-- thông tin bài viết -->
                <div class="headLineTitle customSpacing">
                    @foreach($item->seos as $seo)
                        @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language)
                            
                            <div class="headLineTitle_item">
                                <svg><use xlink:href="#icon_user"></use></svg>
                                <div>Admin</div>
                            </div>

                            <div class="headLineTitle_item">
                                <svg><use xlink:href="#icon_clock_bold"></use></svg>
                                <div>{!! date('d \t\h\á\n\g m, Y', strtotime($seo->infoSeo->created_at)) !!}</div>
                            </div>

                            {{-- <div class="headLineTitle_item">
                                <svg><use xlink:href="#icon_eye_bold"></use></svg>
                                <div>{{ \App\Helpers\Number::formatViews($item->viewed) }}</div>
                            </div> --}}

                            @break
                        @endif
                    @endforeach
                </div>
                <!-- nội dung -->
                <div id="js_buildTocContentMain_element" class="contentBox">
                    @php
                        $htmlContent = \Illuminate\Support\Facades\Blade::render($htmlContent);
                    @endphp
                    {!! $htmlContent !!}
                </div>
            </div>
            <!-- sidebar -->
            <div class="layoutPageCategoryBlog_sidebar">
                <!-- bai viết nổi bật -->
                @if(!empty($blogFeatured)&&$blogFeatured->count()>0)
                    <div class="blogSiderbarBox oneColumn">
                        <div class="blogSiderbarBox_head">
                            {{ config('data_language_1.'.$language.'.featured_articles') }}
                        </div>
                        <div class="blogSiderbarBox_box">
                            @include('main.categoryBlog.blogFeatured', [
                                'blogs'     => $blogFeatured, 
                                'language'  => $language,
                            ])
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- blog liên quan -->
        <!-- bài đăng liên quan -->
        <div class="sectionBox">
            <div class="container">
                <div class="sectionBox_title">
                    <h2>Bài viết liên quan</h2>
                </div>
                <!-- box danh sách dự án -->
                <div class="sectionBox_box">
                    @include('main.categoryBlog.blogFeatured', [
                        'blogs'     => $blogRelated, 
                        'language'  => $language,
                    ])
                </div>
            </div>
        </div>

    </div>

@endsection
@push('modal')
    {{-- <!-- Message Add to Cart -->
    <div id="js_addToCart_idWrite">
        @include('main.cart.cartMessage', [
            'title'     => null,
            'option'    => null,
            'quantity'  => 0,
            'price'     => 0,
            'image'     => null,
            'language'  => $language
        ])
    </div> --}}
@endpush
@push('bottom')
    <!-- Header bottom -->
    {{-- @include('main.snippets.headerBottom') --}}
    <!-- === START:: Zalo Ring === -->
    {{-- @include('main.snippets.zaloRing') --}}
    <!-- === END:: Zalo Ring === -->
@endpush
@push('scriptCustom')
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            /* build tocContent khi scroll gần tới */
            const elementBuildTocContent = $('#js_buildTocContentMain_element');
            /* build toc content */
            if(elementBuildTocContent.length){
                if (!elementBuildTocContent.hasClass('loaded')) {
                    buildTocContentMain('js_buildTocContentMain_element');
                }
            }  
            
            // Đếm view
            updateCountViews();
        });
    </script>
@endpush