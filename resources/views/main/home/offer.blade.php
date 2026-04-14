<!-- Offer Section - Ưu đãi -->
<section class="hr-section hr-offer">
    <div class="container">
        <div class="hr-section__header">
            <div class="hr-section__title-group">
                <span class="hr-section__subtitle">Mua sắm tiết kiệm</span>
                <h2 class="hr-section__title">Chương trình <span class="text-highlight-alt">Ưu đãi</span></h2>
            </div>
        </div>
        
        <div class="hr-offer__slider">
            @for ($i = 1; $i <= 3; $i++)
            <div class="hr-card hr-offer-card">
                <div class="offer-card-row">
                    <div class="offer-card-img">
                        <img src="https://picsum.photos/400/300?random={{ $i + 60 }}" alt="Voucher" class="hr-offer-card__img">
                        <div class="hr-offer-card__discount">-30%</div>
                    </div>
                    <div class="offer-card-body">
                        <div class="hr-offer-card__content">
                            <h3 class="hr-offer-card__title">Giảm giá 30% khi thanh toán qua VNPay {{ $i }}</h3>
                            <p class="hr-offer-card__desc">Áp dụng cho tất cả dịch vụ ăn uống tại nhà hàng Biển Đông, hóa đơn từ 500k.</p>
                            <div class="hr-offer-card__timer">
                                <span><i class="fa-regular fa-clock"></i> Còn 3 ngày</span>
                                <a href="#" class="hr-btn hr-btn--sm hr-btn--primary">Nhận ngay</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>
