<!-- Tour Section - Tham quan -->
<section class="hr-section hr-tour">
    <div class="container">
        <div class="hr-section__header">
            <div class="hr-section__title-group">
                <span class="hr-section__subtitle">Kỳ nghỉ tuyệt vời</span>
                <h2 class="hr-section__title">Địa điểm <span class="text-highlight">Tham quan</span></h2>
                <p class="hr-section__desc">Dạo bước quanh thành phố biển Rạch Giá, tận hưởng những khung cảnh nên thơ và tìm hiểu văn hóa bản địa độc đáo.</p>
            </div>
        </div>
        
        <div class="hr-tour__masonry">
            @if(!empty($placesTour) && $placesTour->isNotEmpty())
                @foreach($placesTour as $place)
                    @php
                        $title = null;
                        $slug = '#';
                        $image = $place->logo ?? '';
                        foreach($place->seos as $seo) {
                            if(!empty($seo->infoSeo->language) && $seo->infoSeo->language == $language) {
                                $title = $seo->infoSeo->title;
                                $slug = '/' . $seo->infoSeo->slug_full;
                                break;
                            }
                        }
                    @endphp
                    <div class="hr-card hr-tour-card hr-tour-card--{{ $loop->iteration }}">
                        <div class="hr-tour-card__inner">
                            <img src="{{ !empty($image) ? \App\Helpers\Image::getUrlImageCloud($image) : 'https://picsum.photos/600/800?random='.($loop->iteration + 20) }}" alt="{{ $title }}" class="hr-tour-card__img">
                            <div class="hr-tour-card__overlay"></div>
                            <div class="hr-tour-card__content">
                                <span class="hr-tour-card__label">{{ $categoryTour->seos[0]->infoSeo->title ?? 'Tham quan' }}</span>
                                <h3 class="hr-tour-card__title">{{ $title }}</h3>
                                <a href="{{ $slug }}" class="hr-tour-card__link">Khám phá <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <p>Nội dung đang được cập nhật...</p>
            @endif
        </div>
        
        <div class="hr-tour text-center">
            @php
                $categoryTourSlug = '#';
                if (!empty($categoryTour)) {
                    foreach($categoryTour->seos as $s) {
                        if(!empty($s->infoSeo->language) && $s->infoSeo->language == $language) {
                            $categoryTourSlug = '/' . $s->infoSeo->slug_full;
                            break;
                        }
                    }
                }
            @endphp
            <a href="{{ $categoryTourSlug }}" class="hr-btn hr-btn--outline">Xem thêm điểm đến</a>
        </div>
    </div>
</section>
