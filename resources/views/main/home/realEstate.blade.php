<!-- Real Estate Section - Bất động sản -->
<section class="hr-section hr-realestate">
    <div class="container">
        <div class="hr-section__header">
            <div class="hr-section__title-group">
                <span class="hr-section__subtitle">Nhà đất trung tâm</span>
                <h2 class="hr-section__title">Sàn <span class="text-highlight">Bất Động Sản</span></h2>
            </div>
            <div class="hr-tabs">
                <button class="hr-tabs__btn active">Cho thuê</button>
                <button class="hr-tabs__btn">Mua bán</button>
                <button class="hr-tabs__btn">Dự án</button>
            </div>
        </div>
        
        <div class="hr-realestate__carousel">
            @for ($i = 1; $i <= 4; $i++)
            <div class="hr-card hr-re-card">
                <div class="hr-re-card__image-box">
                    <img src="https://picsum.photos/400/250?random={{ $i + 40 }}" alt="Bất Động Sản" class="hr-re-card__img">
                    <div class="hr-re-card__price">2.5 Tỷ</div>
                    <div class="hr-re-card__status hr-re-card__status--sale">Đang bán</div>
                </div>
                <div class="hr-re-card__content">
                    <h3 class="hr-re-card__title">Nhà mặt tiền đường Nguyễn Trung Trực {{ $i }}</h3>
                    <div class="hr-re-card__address"><i class="fa-solid fa-location-dot"></i> Nguyễn Trung Trực, P. Vĩnh Lạc</div>
                    <ul class="hr-re-card__features">
                        <li><i class="fa-solid fa-expand"></i> 100m²</li>
                        <li><i class="fa-solid fa-bed"></i> 3 PN</li>
                        <li><i class="fa-solid fa-bath"></i> 2 WC</li>
                        <li><i class="fa-solid fa-compass"></i> Đông Nam</li>
                    </ul>
                    <div class="hr-re-card__owner">
                        <img src="https://i.pravatar.cc/100?img={{ $i }}" alt="Môi giới" class="hr-re-card__owner-img">
                        <div class="hr-re-card__owner-info">
                            <span class="hr-re-card__owner-name">Trần Văn A</span>
                            <span class="hr-re-card__owner-since">Đã tham gia 2 năm</span>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
        </div>
        <div class="hr-realestate text-center">
            <a href="#" class="hr-btn hr-btn--outline hr-btn--w100">Tìm kiếm theo khu vực</a>
        </div>
    </div>
</section>
