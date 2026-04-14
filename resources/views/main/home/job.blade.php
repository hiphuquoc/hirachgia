<!-- Job Section - Việc làm -->
<section class="hr-section hr-job">
    <div class="container">
        <div class="hr-section__header">
            <div class="hr-section__title-group">
                <span class="hr-section__subtitle">Phát triển sự nghiệp</span>
                <h2 class="hr-section__title">Tuyển dụng <span class="text-highlight">Việc làm</span></h2>
            </div>
            <a href="#" class="hr-btn hr-btn--link">Hàng ngàn việc làm tốt <i class="fa-solid fa-angle-right"></i></a>
        </div>
        
        <div class="hr-job__grid">
            @for ($i = 1; $i <= 6; $i++)
            <div class="hr-card hr-job-card {{ $i == 1 || $i == 2 ? 'hr-job-card--featured' : '' }}">
                <div class="hr-job-card__img-box">
                    <img src="https://picsum.photos/100/100?random={{ $i + 50 }}" alt="Company" class="hr-job-card__img">
                </div>
                <div class="hr-job-card__content">
                    <h3 class="hr-job-card__title">Chuyên viên tư vấn tài chính {{ $i }}</h3>
                    <div class="hr-job-card__company">Công ty BĐS Biển Tây</div>
                    <div class="hr-job-card__salary">10 - 15 Triệu</div>
                    <div class="hr-job-card__tags">
                        <span class="hr-job-card__tag">Kinh doanh</span>
                        <span class="hr-job-card__tag"><i class="fa-solid fa-location-dot"></i> Rạch Giá</span>
                    </div>
                </div>
                <button class="hr-job-card__save" title="Lưu việc làm"><i class="fa-regular fa-bookmark"></i></button>
            </div>
            @endfor
        </div>
    </div>
</section>
