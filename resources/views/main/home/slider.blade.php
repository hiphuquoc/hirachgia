@push('cssFirstView')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
    .hr-slider .swiper-pagination-bullet { width: 10px; height: 10px; background: rgba(255,255,255,0.5); opacity: 1; margin: 0 6px !important; }
    .hr-slider .swiper-pagination-bullet-active { background: var(--hr-primary, #0c5ecf); width: 24px; border-radius: 5px; transition: all 0.3s; }
    .hr-slider .swiper-button-next, .hr-slider .swiper-button-prev { color: rgba(255,255,255,0.5); transition: 0.3s; }
    .hr-slider .swiper-button-next:hover, .hr-slider .swiper-button-prev:hover { color: #fff; transform: scale(1.1); }
    
    /* Force UI Fixes explicitly */
    .hr-slider .hr-slider__title { line-height: 1.35 !important; text-shadow: 0 2px 10px rgba(0,0,0,0.3) !important; margin-bottom: 1.25rem !important; }
    .hr-slider .hr-slider__title .text-highlight { text-shadow: 0 2px 5px rgba(0,0,0,0.5) !important; }
    .hr-slider .hr-slider__desc { line-height: 1.75 !important; margin-bottom: 2.25rem !important; text-shadow: 0 1px 4px rgba(0,0,0,0.5) !important; }
    .hr-slider .hr-slider__actions { margin-top: 2rem !important; gap: 1rem !important; }
    .hr-slider .hr-btn { font-size: 1rem !important; padding: 0.8rem 1.8rem !important; }
    .hr-slider .hr-btn--primary { background: var(--hr-primary) !important; color: #ffffff !important; border: 2px solid var(--hr-primary) !important; text-shadow: none !important; }
    .hr-slider .hr-btn--primary:hover { background: var(--hr-primary-dark) !important; border-color: var(--hr-primary-dark) !important; box-shadow: 0 6px 20px rgba(12, 94, 207, 0.4) !important; }
    .hr-slider .hr-btn--outline { border: 2px solid rgba(255, 255, 255, 0.8) !important; color: #ffffff !important; background: rgba(0, 0, 0, 0.15) !important; backdrop-filter: blur(4px) !important; text-shadow: none !important; }
    .hr-slider .hr-btn--outline:hover { background: #ffffff !important; border-color: #ffffff !important; color: var(--hr-dark) !important; }
    
    @media (max-width: 768px) {
        .hr-slider { height: 480px !important; }
        .hr-slider .hr-slider__title { font-size: 2.35rem !important; line-height: 1.35 !important; }
        .hr-slider .hr-slider__desc { font-size: 1rem !important; line-height: 1.6 !important; }
        .hr-slider .hr-slider__actions { flex-direction: column !important; width: 100% !important; max-width: 320px !important; }
        .hr-slider .hr-slider__actions .hr-btn { width: 100% !important; justify-content: center !important; }
    }
</style>
@endpush

<!-- Cấu trúc HTML của Slider -->
<div class="hr-slider swiper hr-home-slider">
    <div class="hr-slider__wrapper swiper-wrapper">
        @if(!empty($sliders) && $sliders->isNotEmpty())
            @foreach($sliders as $slider)
                <div class="hr-slider__item swiper-slide">
                    @php
                        // Xử lý link ảnh
                        if (!empty($slider->image)) {
                            if (strpos($slider->image, 'http') === 0) {
                                $imageUrl = $slider->image;
                            } else {
                                $cdnDomain = config('main_' . env('APP_NAME') . '.google_cloud_storage.cdn_domain', env('GOOGLE_CLOUD_URL') . '/');
                                $imageUrl = rtrim($cdnDomain, '/') . '/' . ltrim($slider->image, '/');
                            }
                        } else {
                            $imageUrl = 'https://picsum.photos/1920/800?random=1';
                        }
                    @endphp
                    <div class="hr-slider__bg" style="background-image: url('{{ $imageUrl }}');"></div>
                    <div class="hr-slider__overlay"></div>
                    <div class="hr-slider__content container {{ !empty($slider->position) ? 'text-'.$slider->position : '' }}" style="{{ $slider->position == 'center' ? 'align-items: center; text-align: center;' : ($slider->position == 'right' ? 'align-items: flex-end; text-align: right;' : '') }}">
                        @if(!empty($slider->tag))
                            <span class="hr-slider__badge">{{ $slider->tag }}</span>
                        @endif
                        <h1 class="hr-slider__title">{!! $slider->title !!}</h1>
                        @if(!empty($slider->description))
                            <p class="hr-slider__desc">{!! nl2br(e($slider->description)) !!}</p>
                        @endif
                        <div class="hr-slider__actions" style="margin-top: 2rem; {{ $slider->position == 'center' ? 'justify-content: center;' : ($slider->position == 'right' ? 'justify-content: flex-end;' : '') }}">
                            @if(!empty($slider->button_text))
                                <a href="{{ $slider->button_link ?? '#' }}" class="hr-btn hr-btn--primary">
                                    {{ $slider->button_text }} 
                                    @if(!empty($slider->button_icon))
                                        <i class="fa-solid fa-{{ $slider->button_icon }}"></i>
                                    @endif
                                </a>
                            @endif
                            @if(!empty($slider->button2_text))
                                <a href="{{ $slider->button2_link ?? '#' }}" class="hr-btn hr-btn--outline">{{ $slider->button2_text }}</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <!-- Placeholder nếu chưa có slider -->
            <div class="hr-slider__item swiper-slide">
                <div class="hr-slider__bg" style="background-image: url('https://picsum.photos/1920/800?random=1');"></div>
                <div class="hr-slider__overlay"></div>
                <div class="hr-slider__content container">
                    <span class="hr-slider__badge">Khám phá Rạch Giá</span>
                    <h1 class="hr-slider__title">Thành phố biển <br/><span class="text-highlight">Phương Nam</span></h1>
                    <p class="hr-slider__desc">Nơi hội tụ bản sắc văn hóa độc đáo, ẩm thực phong phú và nhịp sống năng động của vùng đất miền Tây trù phú.</p>
                    <div class="hr-slider__actions">
                        <a href="#" class="hr-btn hr-btn--primary">Trải nghiệm ngay <i class="fa-solid fa-arrow-right"></i></a>
                        <a href="#" class="hr-btn hr-btn--outline">Đọc tin tức</a>
                    </div>
                </div>
            </div>
            
            <div class="hr-slider__item swiper-slide">
                <div class="hr-slider__bg" style="background-image: url('https://picsum.photos/1920/800?random=2');"></div>
                <div class="hr-slider__overlay"></div>
                <div class="hr-slider__content container" style="align-items: center; text-align: center;">
                    <span class="hr-slider__badge">Cơ Hội Đầu Tư</span>
                    <h1 class="hr-slider__title">Trang vàng <br/><span class="text-highlight">Doanh Nghiệp</span></h1>
                    <p class="hr-slider__desc">Cổng thông tin kết nối giao thương uy tín hàng đầu khu vực.</p>
                    <div class="hr-slider__actions" style="justify-content: center;">
                        <a href="/cong-ty" class="hr-btn hr-btn--primary">Xem danh bạ <i class="fa-solid fa-search"></i></a>
                    </div>
                </div>
            </div>
        @endif
    </div>
    
    <!-- If we need navigation buttons -->
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
    
    <!-- If we need pagination -->
    <div class="swiper-pagination"></div>
</div>

@push('scriptCustom')
<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if(typeof Swiper !== 'undefined') {
            const homeSlider = new Swiper('.hr-home-slider', {
                loop: true,
                effect: 'fade',
                fadeEffect: {
                    crossFade: true
                },
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                grabCursor: true,
            });
        }
    });
</script>
@endpush