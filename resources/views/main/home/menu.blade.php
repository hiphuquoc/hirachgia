<!-- Header / Menu Chính -->
<header class="hr-header">
    <div class="hr-header__top">
        <div class="container">
            <div class="hr-header__contact">
                <span class="hr-contact-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"></path></svg> 
                    Hotline: <strong>1900 1234</strong>
                </span>
                <span class="hr-contact-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg> 
                    admin@hirachgia.dev
                </span>
            </div>
            <div class="hr-header__tools">
                <a href="#" class="hr-tool-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg> 
                    Đăng nhập
                </a>
                <span class="hr-separator">|</span>
                <a href="#" class="hr-tool-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg> 
                    Đăng ký
                </a>
            </div>
        </div>
    </div>
    <div class="hr-header__main">
        <div class="container">
            <a href="/" class="hr-header__logo">
                <div class="hr-logo-icon">HR</div>
                <div class="hr-logo-text">
                    <span class="hr-logo-title">Hỉ Rạch Giá</span>
                    <span class="hr-logo-slogan">Kết nối thành phố biển</span>
                </div>
            </a>
            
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
            <nav class="hr-header__nav">
                <ul class="hr-nav">
                    <li><a href="/" class="active">Trang chủ</a></li>
                    <li><a href="{{ $foodSlug }}">Ăn uống</a></li>
                    <li><a href="{{ $tourSlug }}">Tham quan</a></li>
                    <li><a href="#">Rao vặt</a></li>
                    <li><a href="#">Nhà đất</a></li>
                    <li><a href="#">Việc làm</a></li>
                    <li><a href="#">Tin tức</a></li>
                </ul>
            </nav>
            
            <div class="hr-header__actions">
                <!-- Xóa button tìm kiếm theo yêu cầu -->
                <!-- <button class="hr-btn-icon"><i class="fa-solid fa-magnifying-glass"></i></button> -->
                
                <a href="{{ route('user.posts.create') }}" class="hr-btn hr-btn--primary hr-btn--sm btn-create-post-header" style="color: #ffffff !important; background: var(--hr-primary, #0c5ecf) !important; border: 0 !important; font-weight: 700 !important; box-shadow: 0 4px 15px rgba(12, 94, 207, 0.3) !important;">
                    <svg style="width: 16px; height: 16px; margin-right: 6px; fill: #ffffff !important;"><use xlink:href="#icon_pen_to_square"></use></svg> <span style="color: #ffffff !important;">Đăng tin</span>
                </a>
                
                <button class="hr-btn-icon">
                    <svg style="width: 22px; height: 22px; fill: currentColor;"><use xlink:href="#icon_bars"></use></svg>
                </button>
            </div>
        </div>
    </div>
</header>

<style>
/* ĐỒNG BỘ: Thiết kế khối hr-header__top sang trọng và hiện đại */
.hr-header__top {
    background: #f8f9fc !important;
    border-bottom: 1px solid rgba(0, 0, 0, 0.04) !important;
    color: #4a5568 !important;
    font-size: 0.8125rem !important;
    font-weight: 500 !important;
    letter-spacing: 0.2px;
}
.hr-header__top .container {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    height: 38px !important;
}
.hr-header__contact {
    display: flex !important;
    align-items: center !important;
    gap: 24px !important;
}
.hr-contact-item {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
}
.hr-contact-item svg {
    width: 14px !important;
    height: 14px !important;
    color: var(--hr-primary, #0c5ecf) !important;
    stroke-width: 2.5 !important;
}
.hr-contact-item strong {
    font-weight: 700 !important;
    color: #1a202c !important;
}
.hr-header__tools {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
}
.hr-tool-link {
    color: #4a5568 !important;
    text-decoration: none !important;
    transition: all 0.2s ease !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
}
.hr-tool-link svg {
    width: 14px !important;
    height: 14px !important;
    color: #a0aec0 !important;
    transition: color 0.2s ease !important;
    stroke-width: 2 !important;
}
.hr-tool-link:hover {
    color: var(--hr-primary, #0c5ecf) !important;
}
.hr-tool-link:hover svg {
    color: var(--hr-primary, #0c5ecf) !important;
}
.hr-separator {
    color: #cbd5e0 !important;
    font-size: 0.75rem !important;
}

@media (max-width: 768px) {
    .hr-header__top { display: none !important; }
}

/* Đảm bảo Button Đăng tin luôn nổi bật và chữ TRẮNG tuyệt đối */
.hr-header__actions .btn-create-post-header {
    background: linear-gradient(135deg, var(--hr-primary, #0c5ecf) 0%, #1565C0 100%) !important;
    color: #ffffff !important;
    border: none !important;
    padding: 0.6rem 1.4rem !important;
    border-radius: 50px !important;
    transition: all 0.3s ease !important;
    display: inline-flex;
    align-items: center;
}
.hr-header__actions .btn-create-post-header i,
.hr-header__actions .btn-create-post-header span {
    color: #ffffff !important;
}
.hr-header__actions .btn-create-post-header:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(12, 94, 207, 0.4) !important;
    color: #ffffff !important;
}
</style>
