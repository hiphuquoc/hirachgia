@extends('layouts.main')

@push('cssFirstView')
    <!-- dùng stylesheet của trang chủ cho grid nếu cần thiết -->
    @if(config('app.env')=='local')
        @vite('resources/sources/main/home-first-view.scss')
    @else
        @php
            $manifest           = json_decode(file_get_contents(public_path('build/manifest.json')), true);
            $cssFirstView       = $manifest['resources/sources/main/home-first-view.scss']['file'];
        @endphp
        <style type="text/css">
            {!! file_get_contents(asset('build/' . $cssFirstView)) !!}
        </style>
    @endif
@endpush

@section('content')
<div class="hirachgia-content">
    
    <!-- HEADER MỚI (Đồng bộ trang chủ) -->
    @include('main.home.menu')

    <!-- BREADCRUMB -->
    @include('main.snippets.breadcrumb', ['marginLeftForLogo' => false])

    <!-- MAIN SECTION -->
    <section class="hr-section hr-food" style="padding-top: 40px !important;">
        <div class="container">
            
            <div class="hr-section__header">
                <div class="hr-section__title-group">
                    <span class="hr-section__subtitle">Danh sách địa điểm</span>
                    <h1 class="hr-section__title">{{ $itemSeo->title ?? 'Khám phá Địa Điểm' }}</h1>
                </div>
            </div>

            <div class="hr-food__grid">
                @if(!empty($places) && $places->isNotEmpty())
                    @foreach($places as $place)
                        <div class="hr-card hr-food-card">
                            <div class="hr-card__image-box">
                                <a href="/{{ $place->seo->slug_full ?? '#' }}">
                                    @php
                                        $imageSrc = !empty($place->seo->image) ? \App\Helpers\Image::getUrlImageCloud($place->seo->image) : 'https://picsum.photos/400/300?random='.$loop->index;
                                    @endphp
                                    <img src="{{ $imageSrc }}" alt="{{ $place->seo->title ?? '' }}" class="hr-card__image">
                                </a>
                                <!-- Badge tạm -->
                                <div class="hr-card__badge-top"><i class="fa-solid fa-star"></i> 5.0</div>
                                @if(!empty($place->working_time))
                                    <div class="hr-card__badge-bottom">{{ $place->working_time }}</div>
                                @endif
                            </div>
                            <div class="hr-card__content">
                                <h3 class="hr-card__title"><a href="/{{ $place->seo->slug_full ?? '#' }}">{{ $place->seo->title ?? '' }}</a></h3>
                                <div class="hr-card__meta">
                                    @if(!empty($place->address))
                                        <span class="hr-card__meta-item" style="display:block; margin-bottom:5px;">
                                            <i class="fa-solid fa-location-dot"></i> {{ $place->address }}
                                        </span>
                                    @endif
                                    @if(!empty($place->price))
                                        <span class="hr-card__meta-item" style="display:block; margin-bottom:5px;">
                                            <i class="fa-solid fa-tag"></i> {{ $place->price }}
                                        </span>
                                    @endif
                                    @if(!empty($place->phone))
                                        <span class="hr-card__meta-item" style="display:block;">
                                            <i class="fa-solid fa-phone"></i> {{ $place->phone }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="alert alert-warning" style="grid-column: 1 / -1; width: 100%;">Hiện chưa có địa điểm nào trong chuyên mục này.</div>
                @endif
            </div>

            <!-- Phân trang -->
            @if(!empty($places) && $places->hasPages())
                <div style="margin-top: 30px;">
                    {{ $places->links() }}
                </div>
            @endif

        </div>
    </section>

    <!-- TRÌNH BÀY NỘI DUNG SEO TRANG (VIEW MORE) -->
    @if(!empty($htmlContent))
    <section class="hr-section mb-5">
        <div class="container">
            <div class="hr-content-box" style="background:#fff; border-radius:12px; padding:30px; box-shadow:0 4px 15px rgba(0,0,0,0.05); position:relative;">
                <div class="contentArea js-content-view-more" style="max-height: 250px; overflow: hidden; transition: max-height 0.3s ease;">
                    {!! $htmlContent !!}
                </div>
                <!-- Lớp gradient mờ -->
                <div class="js-content-gradient" style="position:absolute; bottom:60px; left:0; width:100%; height:100px; background:linear-gradient(to bottom, rgba(255,255,255,0), #fff); pointer-events:none;"></div>
                
                <div class="text-center" style="margin-top: 20px;">
                    <button class="hr-btn hr-btn--outline js-btn-view-more" style="min-width: 150px; border-radius: 50px;">
                        <span>Xem thêm</span> <i class="fa-solid fa-angle-down" style="margin-left: 5px;"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- FOOTER (Đồng bộ trang chủ) -->
    @include('main.home.footer')
</div>

@push('scriptCustom')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnViewMore = document.querySelector('.js-btn-view-more');
        const contentViewMore = document.querySelector('.js-content-view-more');
        const gradient = document.querySelector('.js-content-gradient');
        
        if(btnViewMore && contentViewMore) {
            // Nếu nội dung thực tế ngắn hơn 250px, ẩn nút xem thêm
            if(contentViewMore.scrollHeight <= 250) {
                btnViewMore.parentElement.style.display = 'none';
                if(gradient) gradient.style.display = 'none';
                contentViewMore.style.maxHeight = 'none';
            }
            
            btnViewMore.addEventListener('click', function() {
                if(contentViewMore.style.maxHeight === '250px' || contentViewMore.style.maxHeight === '') {
                    contentViewMore.style.maxHeight = contentViewMore.scrollHeight + 'px';
                    if(gradient) gradient.style.display = 'none';
                    this.querySelector('span').textContent = 'Thu gọn';
                    this.querySelector('i').classList.replace('fa-angle-down', 'fa-angle-up');
                } else {
                    contentViewMore.style.maxHeight = '250px';
                    if(gradient) gradient.style.display = 'block';
                    this.querySelector('span').textContent = 'Xem thêm';
                    this.querySelector('i').classList.replace('fa-angle-up', 'fa-angle-down');
                }
            });
        }
    });
</script>
@endpush
@endsection
