<!-- Classified Section - Rao vặt -->
<section class="hr-section hr-classified">
    <div class="container">
        <div class="hr-section__header">
            <div class="hr-section__title-group">
                <span class="hr-section__subtitle">Cần là có</span>
                <h2 class="hr-section__title">Chợ <span class="text-highlight">Rao vặt</span></h2>
            </div>
            <a href="#" class="hr-btn hr-btn--primary hr-btn--sm"><i class="fa-solid fa-plus"></i> Đăng tin miễn phí</a>
        </div>
        
        <div class="hr-classified__grid">
            @for ($i = 1; $i <= 6; $i++)
            <a href="#" class="hr-list-item hr-classified-item">
                <div class="hr-list-item__img-box">
                    <img src="https://picsum.photos/200/200?random={{ $i + 30 }}" alt="Rao vặt" class="hr-list-item__img">
                    @if($i == 1 || $i == 2)
                    <div class="hr-list-item__badge">Mới</div>
                    @endif
                </div>
                <div class="hr-list-item__content">
                    <h3 class="hr-list-item__title">Bán xe máy Honda Vision đời 2022 chính chủ {{ $i }}</h3>
                    <div class="hr-list-item__price">28.000.000 đ</div>
                    <div class="hr-list-item__meta">
                        <span><i class="fa-regular fa-clock"></i> 2 giờ trước</span>
                        <span><i class="fa-solid fa-location-dot"></i> P. Vĩnh Lạc</span>
                    </div>
                </div>
            </a>
            @endfor
        </div>
        <div class="hr-classified text-center">
            <a href="#" class="hr-btn hr-btn--outline hr-btn--w100">Xem tất cả rao vặt</a>
        </div>
    </div>
</section>
