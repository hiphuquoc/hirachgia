<!-- News Section - Tin tức -->
<section class="hr-section hr-news">
    <div class="container">
        <div class="hr-section__header">
            <div class="hr-section__title-group">
                <span class="hr-section__subtitle">Nhịp sống đô thị</span>
                <h2 class="hr-section__title">Sự kiện & <span class="text-highlight">Tin tức</span></h2>
            </div>
            <a href="#" class="hr-btn hr-btn--link">Xem tất cả <i class="fa-solid fa-angle-right"></i></a>
        </div>
        
        <div class="hr-news__layout">
            <div>
                <article class="hr-card hr-news-card hr-news-card--large">
                    <div class="hr-news-card__img-box">
                        <img src="https://picsum.photos/800/500?random=70" alt="News" class="hr-news-card__img">
                        <div class="hr-news-card__category">Cộng đồng</div>
                    </div>
                    <div class="hr-news-card__content">
                        <h3 class="hr-news-card__title"><a href="#">Khởi công xây dựng khu đô thị lấn biển Tây Bắc Rạch Giá mở rộng</a></h3>
                        <p class="hr-news-card__excerpt">Dự án khu đô thị lấn biển Tây Bắc Rạch Giá sẽ là điểm nhấn kiến trúc, tạo động lực phát triển kinh tế xã hội cho toàn khu vực đồng bằng sông Cửu Long trong thời gian tới.</p>
                        <div class="hr-news-card__meta">
                            <span><img src="https://i.pravatar.cc/100?img=11" alt="admin"> Admin</span>
                            <span><i class="fa-regular fa-calendar"></i> 20 Thg 10, 2026</span>
                        </div>
                    </div>
                </article>
            </div>
            <div>
                <div class="hr-news__list">
                    @for ($i = 1; $i <= 3; $i++)
                    <article class="hr-card hr-news-card hr-news-card--small">
                        <div class="hr-news-card__img-box">
                            <img src="https://picsum.photos/250/200?random={{ $i + 70 }}" alt="News" class="hr-news-card__img">
                        </div>
                        <div class="hr-news-card__content">
                            <h3 class="hr-news-card__title"><a href="#">Khai mạc lễ hội Nguyễn Trung Trực năm 2026 với nhiều hoạt động hấp dẫn {{ $i }}</a></h3>
                            <div class="hr-news-card__meta">
                                <span><i class="fa-regular fa-calendar"></i> 18 Thg 10, 2026</span>
                            </div>
                        </div>
                    </article>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</section>
