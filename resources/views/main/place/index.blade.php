@extends('layouts.main')

@push('cssFirstView')
    <!-- dùng stylesheet của trang chủ cho formart chung -->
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

    <!-- HEADER (Đồng bộ trang chủ) -->
    @include('main.home.menu')

    <!-- BREADCRUMB -->
    @include('main.snippets.breadcrumb', ['marginLeftForLogo' => false])

    <!-- ╔══════════════════════════════════════╗ -->
    <!-- ║      PLACE DETAIL — HERO SECTION     ║ -->
    <!-- ╚══════════════════════════════════════╝ -->
    <section class="hr-place-hero">
        <div class="container">
            <div class="hr-place-hero__grid">

                <!-- === GALLERY === -->
                <div class="hr-place-gallery" id="placeGallery">
                    @php
                        $galleryImages = [];
                        if(!empty($item->files) && $item->files->count() > 0){
                            foreach($item->files as $file){
                                $galleryImages[] = \App\Helpers\Image::getUrlImageLargeByUrlImage($file->file_path);
                            }
                        }
                        // Nếu không có gallery, dùng ảnh đại diện SEO
                        if(empty($galleryImages) && !empty($itemSeo->image)){
                            $galleryImages[] = \App\Helpers\Image::getUrlImageCloud($itemSeo->image);
                        }
                        $totalImages = count($galleryImages);
                    @endphp

                    @if($totalImages > 0)
                    <div class="hr-place-gallery__main" id="galleryMain">
                        <img id="galleryMainImage" 
                             src="{{ $galleryImages[0] }}" 
                             alt="{{ $itemSeo->title ?? '' }}" 
                             class="hr-place-gallery__main-img" />
                        
                        @if($totalImages > 1)
                        <!-- Navigation Arrows -->
                        <button class="hr-place-gallery__nav hr-place-gallery__nav--prev" id="galleryPrev" aria-label="Ảnh trước">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        </button>
                        <button class="hr-place-gallery__nav hr-place-gallery__nav--next" id="galleryNext" aria-label="Ảnh tiếp">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                        <!-- Counter -->
                        <div class="hr-place-gallery__counter" id="galleryCounter">1 / {{ $totalImages }}</div>
                        @endif

                        <!-- Fullscreen button -->
                        <button class="hr-place-gallery__fullscreen" id="galleryFullscreenBtn" aria-label="Xem toàn màn hình">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 3H5a2 2 0 00-2 2v3m18 0V5a2 2 0 00-2-2h-3m0 18h3a2 2 0 002-2v-3M3 16v3a2 2 0 002 2h3"></path></svg>
                        </button>
                    </div>

                    @if($totalImages > 1)
                    <div class="hr-place-gallery__thumbs" id="galleryThumbs">
                        @foreach($galleryImages as $index => $img)
                        <div class="hr-place-gallery__thumb {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}">
                            <img src="{{ $img }}" alt="{{ $itemSeo->title ?? '' }}" loading="lazy" />
                        </div>
                        @endforeach
                    </div>
                    @endif
                    @else
                    <div class="hr-place-gallery__main hr-place-gallery__main--empty">
                        <div class="hr-place-gallery__placeholder">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;opacity:0.3">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                <polyline points="21 15 16 10 5 21"></polyline>
                            </svg>
                            <span>Chưa có hình ảnh</span>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- === INFO CARD === -->
                <div class="hr-place-info">
                    <!-- Categories -->
                    @if(!empty($item->categories) && $item->categories->isNotEmpty())
                    <div class="hr-place-info__cats">
                        @foreach($item->categories as $cat)
                            @if(!empty($cat->infoCategory) && !empty($cat->infoCategory->seo))
                            <a href="/{{ $cat->infoCategory->seo->slug_full ?? '#' }}" class="hr-place-info__cat-tag">
                                {{ $cat->infoCategory->seo->title ?? '' }}
                            </a>
                            @endif
                        @endforeach
                    </div>
                    @endif

                    <h1 class="hr-place-info__title">{{ $itemSeo->title ?? 'Địa điểm' }}</h1>

                    @if(!empty($itemSeo->description))
                    <p class="hr-place-info__desc">{{ $itemSeo->description }}</p>
                    @endif

                    <div class="hr-place-info__details">
                        @if(!empty($item->address))
                        <div class="hr-place-info__detail-item">
                            <div class="hr-place-info__detail-icon hr-place-info__detail-icon--location">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            </div>
                            <div>
                                <span class="hr-place-info__detail-label">Địa chỉ</span>
                                <span class="hr-place-info__detail-value">{{ $item->address }}</span>
                            </div>
                        </div>
                        @endif

                        @if(!empty($item->phone))
                        <div class="hr-place-info__detail-item">
                            <div class="hr-place-info__detail-icon hr-place-info__detail-icon--phone">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"></path></svg>
                            </div>
                            <div>
                                <span class="hr-place-info__detail-label">Liên hệ</span>
                                <a href="tel:{{ $item->phone }}" class="hr-place-info__detail-value hr-place-info__detail-value--link">{{ $item->phone }}</a>
                            </div>
                        </div>
                        @endif

                        @if(!empty($item->working_time))
                        <div class="hr-place-info__detail-item">
                            <div class="hr-place-info__detail-icon hr-place-info__detail-icon--time">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            </div>
                            <div>
                                <span class="hr-place-info__detail-label">Giờ hoạt động</span>
                                <span class="hr-place-info__detail-value">{{ $item->working_time }}</span>
                            </div>
                        </div>
                        @endif

                        @if(!empty($item->price))
                        <div class="hr-place-info__detail-item">
                            <div class="hr-place-info__detail-icon hr-place-info__detail-icon--price">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"></path></svg>
                            </div>
                            <div>
                                <span class="hr-place-info__detail-label">Mức giá</span>
                                <span class="hr-place-info__detail-value">{{ $item->price }}</span>
                            </div>
                        </div>
                        @endif

                        @if(!empty($item->website))
                        <div class="hr-place-info__detail-item">
                            <div class="hr-place-info__detail-icon hr-place-info__detail-icon--web">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"></path></svg>
                            </div>
                            <div>
                                <span class="hr-place-info__detail-label">Website</span>
                                <a href="{{ $item->website }}" target="_blank" rel="nofollow" class="hr-place-info__detail-value hr-place-info__detail-value--link">{{ parse_url($item->website, PHP_URL_HOST) ?? $item->website }}</a>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Share / Action buttons -->
                    <div class="hr-place-info__actions">
                        @if(!empty($item->map))
                        <a href="https://maps.google.com/?q={{ urlencode($item->address ?? $itemSeo->title) }}" target="_blank" class="hr-btn hr-btn--primary hr-btn--sm">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            Chỉ đường
                        </a>
                        @endif
                        @if(!empty($item->phone))
                        <a href="tel:{{ $item->phone }}" class="hr-btn hr-btn--outline hr-btn--sm">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"></path></svg>
                            Gọi ngay
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ╔══════════════════════════════════════╗ -->
    <!-- ║      NỘI DUNG + SIDEBAR BẢN ĐỒ      ║ -->
    <!-- ╚══════════════════════════════════════╝ -->
    <section class="hr-place-content">
        <div class="container">
            <div class="hr-place-content__grid">

                <!-- Main Content -->
                <div class="hr-place-content__main">
                    @if(!empty($htmlContent))
                    <div class="hr-place-content__article">
                        <h2 class="hr-place-content__heading">Giới thiệu</h2>
                        <div class="contentBox">
                            {!! $htmlContent !!}
                        </div>
                    </div>
                    @else
                    <div class="hr-place-content__empty">
                        <p>Nội dung chi tiết đang được cập nhật...</p>
                    </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <aside class="hr-place-content__sidebar">
                    @if(!empty($item->map))
                    <div class="hr-place-sidebar__card">
                        <h3 class="hr-place-sidebar__title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:18px;height:18px"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            Bản đồ
                        </h3>
                        <div class="hr-place-sidebar__map">
                            {!! $item->map !!}
                        </div>
                    </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>

    <!-- ╔══════════════════════════════════════╗ -->
    <!-- ║       ĐỊA ĐIỂM LIÊN QUAN            ║ -->
    <!-- ╚══════════════════════════════════════╝ -->
    @if(!empty($relatedPlaces) && $relatedPlaces->isNotEmpty())
    <section class="hr-section hr-section--alt hr-food">
        <div class="container">
            <div class="hr-section__header">
                <div class="hr-section__title-group">
                    <span class="hr-section__subtitle">Khám phá thêm</span>
                    <h2 class="hr-section__title">Địa điểm liên quan</h2>
                </div>
            </div>
            <div class="hr-food__grid">
                @foreach($relatedPlaces as $place)
                <div class="hr-card hr-food-card">
                    <div class="hr-card__image-box">
                        <a href="/{{ $place->seo->slug_full ?? '#' }}">
                            @php
                                $imageSrc = !empty($place->seo->image) ? \App\Helpers\Image::getUrlImageCloud($place->seo->image) : 'https://picsum.photos/400/300?random='.$loop->index;
                            @endphp
                            <img src="{{ $imageSrc }}" alt="{{ $place->seo->title ?? '' }}" class="hr-card__image">
                        </a>
                    </div>
                    <div class="hr-card__content">
                        <h3 class="hr-card__title"><a href="/{{ $place->seo->slug_full ?? '#' }}">{{ $place->seo->title ?? '' }}</a></h3>
                        <div class="hr-card__meta">
                            @if(!empty($place->address))
                            <span class="hr-card__meta-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:12px;height:12px"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                {{ $place->address }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- FOOTER (Đồng bộ trang chủ) -->
    @include('main.home.footer')

</div>

<!-- ╔══════════════════════════════════════╗ -->
<!-- ║       FULLSCREEN ZOOM MODAL          ║ -->
<!-- ╚══════════════════════════════════════╝ -->
@push('modal')
<div class="hr-zoom-modal" id="zoomModal" aria-hidden="true">
    <button class="hr-zoom-modal__close" id="zoomClose" aria-label="Đóng">&times;</button>
    <div class="hr-zoom-modal__content">
        <img class="hr-zoom-modal__image" id="zoomImage" src="" alt="Zoom" />
        <div class="hr-zoom-modal__counter" id="zoomCounter"></div>
    </div>
    <div class="hr-zoom-modal__nav-row">
        <button class="hr-zoom-modal__nav" id="zoomPrev" aria-label="Trước">&#10094;</button>
        <button class="hr-zoom-modal__nav" id="zoomNext" aria-label="Sau">&#10095;</button>
    </div>
    <div class="hr-zoom-modal__thumbs" id="zoomThumbs"></div>
</div>
@endpush

@push('scriptCustom')
<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function() {
    // === GALLERY LOGIC ===
    const galleryImages = @json($galleryImages ?? []);
    const totalImages = galleryImages.length;
    if(totalImages < 1) return;

    let currentIndex = 0;
    const mainImg = document.getElementById('galleryMainImage');
    const counterEl = document.getElementById('galleryCounter');
    const thumbsContainer = document.getElementById('galleryThumbs');
    const prevBtn = document.getElementById('galleryPrev');
    const nextBtn = document.getElementById('galleryNext');

    function updateGallery(index) {
        currentIndex = index;
        if(mainImg) {
            mainImg.style.opacity = '0';
            setTimeout(() => {
                mainImg.src = galleryImages[index];
                mainImg.style.opacity = '1';
            }, 150);
        }
        if(counterEl) counterEl.textContent = (index + 1) + ' / ' + totalImages;
        if(thumbsContainer) {
            thumbsContainer.querySelectorAll('.hr-place-gallery__thumb').forEach((t, i) => {
                t.classList.toggle('active', i === index);
                if(i === index) {
                    t.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                }
            });
        }
    }

    if(prevBtn) prevBtn.addEventListener('click', () => updateGallery((currentIndex - 1 + totalImages) % totalImages));
    if(nextBtn) nextBtn.addEventListener('click', () => updateGallery((currentIndex + 1) % totalImages));
    
    // Thumbnail clicks
    if(thumbsContainer) {
        thumbsContainer.querySelectorAll('.hr-place-gallery__thumb').forEach(thumb => {
            thumb.addEventListener('click', () => updateGallery(parseInt(thumb.dataset.index)));
        });
    }

    // Swipe on main image
    const galleryMain = document.getElementById('galleryMain');
    if(galleryMain) {
        let startX = 0;
        galleryMain.addEventListener('touchstart', e => startX = e.touches[0].clientX);
        galleryMain.addEventListener('touchend', e => {
            const diff = startX - e.changedTouches[0].clientX;
            if(Math.abs(diff) > 50) {
                diff > 0 ? updateGallery((currentIndex + 1) % totalImages) : updateGallery((currentIndex - 1 + totalImages) % totalImages);
            }
        });
    }

    // === FULLSCREEN ZOOM ===
    const zoomModal = document.getElementById('zoomModal');
    const zoomImage = document.getElementById('zoomImage');
    const zoomCounter = document.getElementById('zoomCounter');
    const zoomThumbs = document.getElementById('zoomThumbs');
    const zoomClose = document.getElementById('zoomClose');
    const zoomPrev = document.getElementById('zoomPrev');
    const zoomNext = document.getElementById('zoomNext');
    const fullscreenBtn = document.getElementById('galleryFullscreenBtn');
    let zoomIndex = 0;

    function openZoom(index) {
        zoomIndex = index;
        syncZoom();
        buildZoomThumbs();
        zoomModal.classList.add('active');
        zoomModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeZoom() {
        zoomModal.classList.remove('active');
        zoomModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function syncZoom() {
        if(zoomImage) zoomImage.src = galleryImages[zoomIndex];
        if(zoomCounter) zoomCounter.textContent = (zoomIndex + 1) + ' / ' + totalImages;
        // Update zoom thumb active
        if(zoomThumbs) {
            zoomThumbs.querySelectorAll('.hr-zoom-thumb').forEach((t, i) => {
                t.classList.toggle('active', i === zoomIndex);
                if(i === zoomIndex) t.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            });
        }
    }

    function buildZoomThumbs() {
        if(!zoomThumbs) return;
        zoomThumbs.innerHTML = '';
        galleryImages.forEach((img, i) => {
            const div = document.createElement('div');
            div.className = 'hr-zoom-thumb' + (i === zoomIndex ? ' active' : '');
            div.innerHTML = '<img src="' + img + '" alt="" />';
            div.addEventListener('click', () => { zoomIndex = i; syncZoom(); });
            zoomThumbs.appendChild(div);
        });
    }

    // Open zoom on main image click or fullscreen button
    if(mainImg) mainImg.addEventListener('click', () => openZoom(currentIndex));
    if(fullscreenBtn) fullscreenBtn.addEventListener('click', () => openZoom(currentIndex));
    if(zoomClose) zoomClose.addEventListener('click', closeZoom);
    if(zoomModal) zoomModal.addEventListener('click', e => { if(e.target === zoomModal) closeZoom(); });
    if(zoomPrev) zoomPrev.addEventListener('click', e => { e.stopPropagation(); zoomIndex = (zoomIndex - 1 + totalImages) % totalImages; syncZoom(); });
    if(zoomNext) zoomNext.addEventListener('click', e => { e.stopPropagation(); zoomIndex = (zoomIndex + 1) % totalImages; syncZoom(); });

    // Keyboard
    document.addEventListener('keydown', e => {
        if(zoomModal && zoomModal.classList.contains('active')) {
            if(e.key === 'ArrowLeft') { zoomIndex = (zoomIndex - 1 + totalImages) % totalImages; syncZoom(); }
            if(e.key === 'ArrowRight') { zoomIndex = (zoomIndex + 1) % totalImages; syncZoom(); }
            if(e.key === 'Escape') closeZoom();
        }
    });
});
</script>
@endpush
@endsection
