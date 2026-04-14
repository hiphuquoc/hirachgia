<!-- Footer -->
<footer class="hr-footer">
    <div class="hr-footer__top">
        <div class="container">
            <div class="hr-footer__grid">
                <div>
                    <div class="hr-footer__brand">
                        <a href="/" class="hr-header__logo">
                            <div class="hr-logo-icon">HR</div>
                            <div class="hr-logo-text">
                                <span class="hr-logo-title">Hỉ Rạch Giá</span>
                            </div>
                        </a>
                        <p>Cổng thông tin địa phương Rạch Giá - Kiên Giang. Nơi kết nối doanh nghiệp, dịch vụ và cộng đồng với những thông tin mới nhất và hữu ích nhất.</p>
                    </div>
                    <div class="hr-footer__social">
                        <a href="#" class="hr-social-btn"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="hr-social-btn"><i class="fa-brands fa-youtube"></i></a>
                        <a href="#" class="hr-social-btn"><i class="fa-brands fa-tiktok"></i></a>
                    </div>
                </div>
                
                <div>
                    @php
                        $foodSlug = '#';
                        if (!empty($categoryFood)) {
                            foreach($categoryFood->seos as $s) {
                                if(!empty($s->infoSeo->language) && $s->infoSeo->language == $language) {
                                    $foodSlug = '/' . $s->infoSeo->slug_full;
                                    break;
                                }
                            }
                        }
                        $tourSlug = '#';
                        if (!empty($categoryTour)) {
                            foreach($categoryTour->seos as $s) {
                                if(!empty($s->infoSeo->language) && $s->infoSeo->language == $language) {
                                    $tourSlug = '/' . $s->infoSeo->slug_full;
                                    break;
                                }
                            }
                        }
                    @endphp
                    <h4 class="hr-footer__heading">Khám phá</h4>
                    <ul class="hr-footer__links">
                        <li><a href="{{ $foodSlug }}">Địa điểm ăn uống</a></li>
                        <li><a href="#">Khu vui chơi, giải trí</a></li>
                        <li><a href="{{ $tourSlug }}">Review du lịch</a></li>
                        <li><a href="#">Đặc sản Rạch Giá</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="hr-footer__heading">Dịch vụ</h4>
                    <ul class="hr-footer__links">
                        <li><a href="#">Đăng tin rao vặt</a></li>
                        <li><a href="#">Bất động sản</a></li>
                        <li><a href="#">Tuyển dụng việc làm</a></li>
                        <li><a href="#">Tin khuyến mãi</a></li>
                    </ul>
                </div>
                
                <div class="hr-footer__app">
                    <h4 class="hr-footer__heading">Tải ứng dụng ngay</h4>
                    <p>Trải nghiệm tiện ích trọn vẹn trên ứng dụng di động Hỉ Rạch Giá.</p>
                    <div class="hr-footer__app-buttons">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="App Store">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play">
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="hr-footer__bottom">
        <div class="container">
            <p>&copy; 2026 Hỉ Rạch Giá. All rights reserved.</p>
            <div class="hr-footer__legal">
                <a href="#">Điều khoản</a>
                <a href="#">Chính sách bảo mật</a>
                <a href="#">Quy chế hoạt động</a>
            </div>
        </div>
    </div>
</footer>
