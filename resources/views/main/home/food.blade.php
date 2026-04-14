<!-- Food Section - Ăn uống -->
<section class="hr-section hr-food">
    <div class="container">
        <div class="hr-section__header">
            <div class="hr-section__title-group">
                <span class="hr-section__subtitle">Hương vị quê hương</span>
                <h2 class="hr-section__title">Địa điểm <span class="text-highlight">Ăn uống</span></h2>
            </div>
            @php
                $categorySlug = '#';
                if (!empty($categoryFood)) {
                    foreach($categoryFood->seos as $s) {
                        if(!empty($s->infoSeo->language) && $s->infoSeo->language == $language) {
                            $categorySlug = '/' . $s->infoSeo->slug_full;
                            break;
                        }
                    }
                }
            @endphp
            <a href="{{ $categorySlug }}" class="hr-btn hr-btn--link">Xem tất cả <i class="fa-solid fa-angle-right"></i></a>
        </div>
        
        <div class="hr-food__grid">
            @if(!empty($placesFood) && $placesFood->isNotEmpty())
                @foreach($placesFood as $place)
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
                    <div class="hr-card hr-food-card">
                        <div class="hr-card__image-box">
                            <img src="{{ !empty($image) ? \App\Helpers\Image::getUrlImageCloud($image) : 'https://picsum.photos/400/300?random='.($loop->iteration + 10) }}" alt="{{ $title }}" class="hr-card__image">
                            <!-- TODO BADGES based on status/price -->
                            <div class="hr-card__badge-top"><i class="fa-solid fa-star"></i> 4.5</div>
                            <div class="hr-card__badge-bottom">{{ $place->status == 1 ? 'Đang mở cửa' : 'Tạm đóng cửa' }}</div>
                        </div>
                        <div class="hr-card__content">
                            <h3 class="hr-card__title"><a href="{{ $slug }}">{{ $title }}</a></h3>
                            <div class="hr-card__meta">
                                <span class="hr-card__meta-item"><i class="fa-solid fa-location-dot"></i> {{ $place->address ?? 'Rạch Giá' }}</span>
                                <span class="hr-card__meta-item"><i class="fa-solid fa-utensils"></i> Giá: {{ !empty($place->price) ? number_format($place->price) . 'đ' : 'Đang cập nhật' }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <p>Nội dung đang được cập nhật...</p>
            @endif
        </div>
    </div>
</section>
