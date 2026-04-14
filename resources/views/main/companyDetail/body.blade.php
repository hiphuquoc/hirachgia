@php
    $nameCompany    = !empty($item->name) ? $item->name : '--';
    $taxCodeCompany = !empty($item->tax_code) ? $item->tax_code : '--';
    $taxAdress      = !empty($item->tax_address) ? $item->tax_address : '--';
    // phân loại VIP & thường
    $subTitle       = !empty($item->type_vip)&&!empty($item->subtitle_vip) ? $item->subtitle_vip : config('data_language_1.'.$language.'.official_business_information');
    $backgroundImageOfVip   = '';
    $styleAdd       = '';
    if(!empty($item->type_vip)) {
        $backgroundImageOfVip = 'background:url(https://hoptackinhdoanh.storage.googleapis.com/storage/images/hinh-anh-bat-tay-doanh-nghiep-lam-an.webp) no-repeat;';
        $styleAdd   = 'style="scale:1.5;"';
    }
    if($item->tax_code=='1702204052') {
        $backgroundImageOfVip = 'background:url(https://hoptackinhdoanh.storage.googleapis.com/storage/images/hitour-banner.webp) no-repeat;';
        $styleAdd   = '';
    }
@endphp

<div class="companyDetailHeader" style="{{ $backgroundImageOfVip }}background-size:cover;background-position:center center;">
    <div class="companyDetailHeader-boxContent">
        <h1>{{ $nameCompany }}</h1>
        <p class="companyDetailHeader-boxContent-subtitle">{{ $subTitle }}</p>
        @if(!empty($item->type_vip))
            @php
                $logoCompany = config('image.default');
                if(!empty($item->file_cloud_logo)){
                    $logoCompany = \App\Helpers\Image::getUrlImageSmallByUrlImage($item->file_cloud_logo);
                }
            @endphp
            <div class="companyDetailHeader-boxContent-premium-badge">⭐ Doanh nghiệp vàng</div>
            <div class="companyDetailHeader-boxContent-logo">
                <img src="{{ $logoCompany }}" alt="logo {{ $nameCompany }}" title="logo {{ $nameCompany }}" loading="lazy" {!! $styleAdd !!} />
            </div>
        @endif
    </div>
</div>

<div class="companyDetailContent">
    <div class="companyDetail-info-grid">
        <!-- thông tin cơ bản -->
        <div class="companyDetail-info-card">
            <h3>
                <svg><use xlink:href="#icon_id_card_clip"></use></svg>
                Thông tin cơ bản
            </h3>
            <div class="companyDetail-info-item">
                <span class="companyDetail-info-label">Mã số thuế:</span>
                <span class="companyDetail-info-value taxCode-highlight">{{ $taxCodeCompany }}</span>
            </div>
            <div class="companyDetail-info-item">
                <span class="companyDetail-info-label">Tiếng Anh:</span>
                <span class="companyDetail-info-value">{{ !empty($item->international_name) ? $item->international_name : '--' }}</span>
            </div>
            <div class="companyDetail-info-item">
                <span class="companyDetail-info-label">Tên viết tắt:</span>
                <span class="companyDetail-info-value">{{ !empty($item->short_name) ? $item->short_name : '--' }}</span>
            </div>
            <div class="companyDetail-info-item">
                <span class="companyDetail-info-label">Ngày cấp:</span>
                @php
                    $issueDate = !empty($item->issue_date) ? date('d/m/Y', strtotime($item->issue_date)) : '--';
                @endphp
                <span class="companyDetail-info-value">{{ $issueDate }}</span>
            </div>
            <div class="companyDetail-info-item">
                <span class="companyDetail-info-label">Cập nhật:</span>
                @php
                    $lastUpdate = !empty($item->last_updated) ? date('H:i:s d/m/Y', strtotime($item->last_updated)) : '--';
                @endphp
                <span class="companyDetail-info-value">{{ $item->last_updated ?? '--' }}</span>
            </div>
        </div>

        <!-- thông tin liên hệ -->
        <div class="companyDetail-info-card">
            <h3>
                <svg><use xlink:href="#icon_phone_volume"></use></svg>
                Thông tin liên hệ
            </h3>
            <div class="companyDetail-info-item">
                <span class="companyDetail-info-label">Đại diện:</span>
                <span class="companyDetail-info-value"><strong>{{ !empty($item->legal_representative) ? $item->legal_representative : '--' }}</strong></span>
            </div>
            <div class="companyDetail-info-item">
                <span class="companyDetail-info-label">Địa chỉ:</span>
                <span class="companyDetail-info-value">{{ $taxAdress }}</span>
            </div>
            {{-- <div class="companyDetail-info-item">
                <span class="companyDetail-info-label">Điện thoại:</span>
                @if(!empty($item->type_vip))
                    <span class="companyDetail-info-value"><strong><a href="tel:{{ $item->phone }}">{{ !empty($item->phone) ? $item->phone : '--' }}</a></strong></span>
                @else 
                    <span class="companyDetail-info-value"><strong>{{ !empty($item->phone) ? $item->phone : '--' }}</strong></span>
                @endif
            </div> --}}
            <!-- điện thoại -->
            @php
                $fullPhone = $item->phone ?? '';
                $maskedPhone = $fullPhone ? \App\Helpers\Charactor::maskPhone($fullPhone) : '--';
                $shouldHidePhone = !empty($item->hide_contact) && $item->hide_contact == 1;
            @endphp
            <div class="companyDetail-info-item">
                <span class="companyDetail-info-label">Điện thoại:</span>
                @if(!empty($fullPhone))
                    <span class="companyDetail-info-value">
                        <a href="tel:{{ $fullPhone }}" 
                           class="companyPhoneReveal" 
                           data-company-id="{{ $item->id }}"
                           data-phone-full="{{ $fullPhone }}"
                           data-phone-masked="{{ $maskedPhone }}"
                           onclick="revealCompanyPhone(this, event)">
                            <strong><span class="companyPhoneReveal_text">{{ $shouldHidePhone ? $maskedPhone : $fullPhone }}</span></strong>
                            @if($shouldHidePhone)
                                <span class="companyPhoneReveal_hint">Nhấn để hiện số</span>
                            @endif
                        </a>
                    </span>
                @else
                    <span class="companyDetail-info-value"><strong>--</strong></span>
                @endif
            </div>
            {{-- <div class="companyDetail-info-item">
                <span class="companyDetail-info-label">Email:</span>
                @php
                    if(!empty($item->email)){
                        if(!empty($item->type_vip)){
                            $xhtmlEmail = '<span class="companyDetail-info-value"><strong><a href="mailto:'.$item->email.'">'.$item->email.'</a></strong></span>';
                        }else {
                            $xhtmlEmail = '<span class="companyDetail-info-value"><strong>'.$item->email.'</strong></span>';
                        }  
                    }else {
                        $xhtmlEmail = '<span class="companyDetail-info-value"><strong>--</strong></span>';
                    }
                @endphp
                {!! $xhtmlEmail !!}
            </div> --}}
            <!-- email -->
            @php
                $fullEmail = $item->email ?? '';
                $maskedEmail = $fullEmail ? \App\Helpers\Charactor::maskEmail($fullEmail) : '--';
                $shouldHideEmail = !empty($item->hide_contact) && $item->hide_contact == 1;
            @endphp
            <div class="companyDetail-info-item">
                <span class="companyDetail-info-label">Email:</span>
                @if(!empty($fullEmail))
                    <span class="companyDetail-info-value">
                        <a href="mailto:{{ $fullEmail }}" 
                           class="companyEmailReveal" 
                           data-company-id="{{ $item->id }}"
                           data-email-full="{{ $fullEmail }}"
                           data-email-masked="{{ $maskedEmail }}"
                           onclick="revealCompanyEmail(this, event)">
                            <strong><span class="companyEmailReveal_text">{{ $shouldHideEmail ? $maskedEmail : $fullEmail }}</span></strong>
                            @if($shouldHideEmail)
                                <span class="companyEmailReveal_hint">Nhấn để hiện email</span>
                            @endif
                        </a>
                    </span>
                @else
                    <span class="companyDetail-info-value"><strong>--</strong></span>
                @endif
            </div>
            <!-- website -->
            <div class="companyDetail-info-item">
                <span class="companyDetail-info-label">Website:</span>
                @if(!empty($item->website))
                    @php
                        $websiteUrl = $item->website;
                        if (!preg_match('/^https?:\/\//', $websiteUrl)) {
                            $websiteUrl = 'https://' . $websiteUrl;
                        }
                    @endphp
                    <span class="companyDetail-info-value">
                        <strong>
                            <a href="{{ $websiteUrl }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="companyLinkClick"
                               data-company-id="{{ $item->id }}"
                               data-link-type="website"
                               onclick="trackCompanyLinkClick(this, 'website')">
                                {{ $item->website }}
                            </a>
                        </strong>
                    </span>
                @else
                    <span class="companyDetail-info-value"><strong>--</strong></span>
                @endif
            </div>
        </div>

        <!-- thông tin hóa đơn -->
        <div class="companyDetail-info-card">
            <h3>
                <svg><use xlink:href="#icon_file"></use></svg>
                Thông tin hóa đơn
            </h3>
            <div class="companyDetail-info-item">
                <span>*nhấn vào từng ô để tự động sao chép (copy) thông tin</span>
            </div>
            <div class="companyDetail-info-item">
                <span class="companyDetail-info-label">Tên đơn vị:</span>
                <span class="companyDetail-info-invoice">{{ $nameCompany }}</span>
            </div>
            <div class="companyDetail-info-item">
                <span class="companyDetail-info-label">Mã số thuế:</span>
                <span class="companyDetail-info-invoice">{{ $taxCodeCompany }}</span>
            </div>
            <div class="companyDetail-info-item">
                <span class="companyDetail-info-label">Địa chỉ:</span>
                <span class="companyDetail-info-invoice">{{ $taxAdress }}</span>
            </div>
        </div>

        <!-- kết nối -->
        <div class="companyDetail-info-card">
            <h3>
                <svg><use xlink:href="#icon_qrcode"></use></svg>
                Kết nối
            </h3>
            <span>*Đây là mã QR kết nối hồ sơ doanh nghiệp này - Bạn có thể tải về để chia sẻ trên Zalo, email, profile v.v..</span>

            <div style="text-align:center">
                <img src="{{ config('image.default') }}"
                    id="createQRLink_idWrite"
                    class="companyDetail-info-card-qrcode"
                    alt="QR kết nối với {{ $nameCompany }}"
                    loading="lazy"
                />
                <div class="qrcode-instruction">📥 Nhấn vào mã QR để tải về</div>
            </div>
        </div>

    </div>

    <!-- quảng cáo - Doanh nghiệp vàng -->
    <div class="upgrade-callout-box">
        <h3>🌟 Nâng cấp thành <span class="highlight">⭐ Doanh nghiệp Vàng</span> – Tăng doanh thu từ kết nối chất lượng!</h3>

        <p>
            Hơn <strong>10.000+ doanh nghiệp</strong> trên toàn quốc đã nâng cấp để tiếp cận hàng ngàn khách hàng tiềm năng mỗi ngày. 
            Đừng để cơ hội kết nối và phát triển bị bỏ lỡ chỉ vì một hồ sơ thông thường.
        </p>

        <ul>
            <li>🎯 <strong>Kết nối hàng ngàn khách hàng - đối tác tiềm năng</strong> đang tìm kiếm dịch vụ của bạn mỗi ngày qua hệ thống gợi ý thông minh</li>
            <li>🔗 <strong>Backlink chất lượng cao từ website uy tín</strong> – thúc đẩy thứ hạng Google, tăng lưu lượng truy cập tự nhiên cho website doanh nghiệp</li>
            <li>✨ Giao diện chuyên nghiệp với logo, hình ảnh, video – <strong>nổi bật giữa hàng ngàn đối thủ</strong></li>
            <li>🚀 <strong>Ưu tiên hiển thị đầu tiên</strong> khi khách hàng tìm kiếm và duyệt danh sách đối tác</li>
            <li>✅ Gắn huy hiệu <strong>"Doanh nghiệp Vàng"</strong> – khẳng định uy tín, tăng tỷ lệ chuyển đổi khách hàng</li>
            <li>📞 Tích hợp liên hệ nhanh, giới thiệu đội ngũ, sản phẩm, dự án – <strong>chốt đơn nhanh hơn</strong></li>
        </ul>

        <div class="lifetime-offer-box">
            🔥 <strong>Ưu đãi đặc biệt:</strong> Chỉ <span class="price">280.000đ</span> – <strong>Sử dụng trọn đời</strong>, không phí gia hạn. 
            Nâng cấp một lần, thu hút khách hàng mãi mãi!
        </div>

        <div class="upgrade-callout-box_actions">
            <a href="https://hoptackinhdoanh.com/danh-ba-doanh-nghiep/cong-ty-tnhh-du-lich-bien-dao-hitour" class="cta-button cta-button--secondary" target="_blank">
                👉 Xem demo hồ sơ Doanh nghiệp Vàng
            </a>
            
            @auth
                @php
                    $user = Auth::user();
                    $canUpgrade = false;
                    $canEdit = false;
                    
                    // Kiểm tra quyền sở hữu (email hoặc phone match)
                    $emailMatch = !empty($item->email) && !empty($user->email) && 
                                 strtolower(trim($item->email)) === strtolower(trim($user->email));
                    $phoneMatch = !empty($item->phone) && !empty($user->phone) && 
                                 $item->phone === $user->phone;
                    $isOwner = $emailMatch || $phoneMatch;
                    
                    if ($isOwner) {
                        $canUpgrade = empty($item->type_vip);
                        $canEdit = !empty($item->type_vip);
                    }
                @endphp
                
                @if($canUpgrade)
                    <a href="{{ route('user.company-upgrade.index', ['company_id' => $item->id]) }}" class="cta-button cta-button--primary">
                        ⭐ Nâng cấp ngay
                    </a>
                @elseif($canEdit)
                    <button type="button" class="cta-button cta-button--primary" onclick="openEditCompanyModal({{ $item->id }})">
                        ✏️ Chỉnh sửa thông tin
                    </button>
                @else
                    <a href="{{ route('user.company-upgrade.index', ['company_id' => $item->id]) }}" class="cta-button cta-button--primary">
                        ⭐ Nâng cấp ngay
                    </a>
                @endif
            @else
                <button type="button" class="cta-button cta-button--primary" onclick="handleUpgradeClick()">
                    🔐 Đăng nhập để nâng cấp
                </button>
            @endauth
        </div>
    </div>

    <!-- nghành nghề -->
    <div class="companyDetail-business-activities">
        <h3>
            <svg><use xlink:href="#icon_list_ol"></use></svg>
            Ngành nghề kinh doanh
        </h3>
        <div class="companyDetail-activities-grid">

            @if(!empty($item->industries)&&$item->industries->isNotEmpty()&&!empty($item->main_industry_code))
                @php
                    // biến xác định có main chưa
                    $flagHasMain        = false;
                @endphp
                @foreach($item->industries as $industry)
                    @if(!empty($industry->infoIndustry->code)&&!empty($industry->infoIndustry->description))
                        @php
                            $classMain      = '';
                            if(!empty($industry->infoIndustry->description)&&$industry->infoIndustry->code==$item->main_industry_code){
                                $classMain  = 'main';
                                $flagHasMain = true;
                            }
                        @endphp
                        <div class="companyDetail-activity-item {{ $classMain }}">
                            <span class="activity-code">{{ $industry->infoIndustry->code }}</span>{{ $industry->infoIndustry->description }}
                        </div>
                    @endif
                @endforeach
                @if($flagHasMain==false)
                    <div class="companyDetail-activity-item main">
                        <span class="activity-code">{{ $item->main_industry_code ?? '--' }}</span>{{ $item->main_industry_text ?? '--' }}
                    </div>
                @endif
            @else 
                <div>{{ config('data_language_1.'.$language.'.not_infomation_yet') }}</div>
            @endif
            
        </div>
    </div>

    @if($item->type_vip)
        <!-- Sản phẩm và dịch vụ -->
        <div class="companyDetail-custom">
            <h3>
                <svg><use xlink:href="#icon_bullhorn"></use></svg>
                Sản phẩm và dịch vụ
            </h3>
            <div class="companyDetail-custom-boxContent">
                @if(!empty($item->services)&&$item->services->isNotEmpty())
                    @include('main.companyDetail.service')
                @else 
                    <div>Hiện doanh nghiệp chưa cập nhật dịch vụ!</div>
                @endif
            </div>
        </div>

        <!-- tin đăng trên sàn -->
        <div class="companyDetail-custom">
            <h3>
                <svg><use xlink:href="#icon_bullhorn"></use></svg>
                Tin đăng của doanh nghiệp
            </h3>
            <div class="companyDetail-custom-boxContent">
                @if(!empty($item->posts)&&$item->posts->isNotEmpty())
                    @include('main.companyDetail.post')
                @else 
                    <div>Hiện doanh nghiệp chưa đăng tin trên sàn!</div>
                @endif
            </div>
        </div>
    @endif

    <!-- ghi chú -->
    <div class="companyDetail-contact">
        @php
            $province   = '--';
            if(!empty($taxAdress)){
                $tmp    = explode(',', $taxAdress);
                $province = trim(end($tmp));
            }
        @endphp
        <p>Mọi thắc mắc vui lòng liên hệ <strong>{{ $nameCompany }}</strong> tại địa chỉ: <strong>{{ $taxAdress }}</strong> hoặc cơ quan quản lý thuế <strong>{{ $province }}</strong></p>
    </div>
</div>

<!-- footer -->
<div class="companyDetail-footer">
    <div class="companyDetail-footer-updated">
        <span>Cập nhật lần cuối vào {{ !empty($itemSeo->updated_at) ? date('d/m/Y', strtotime($itemSeo->updated_at)) : '--' }}</span>
        <div class="companyDetail-footer-button">
            <button class="button-report" onclick="setMessageModal('{{ config('data_language_1.'.$language.'.notice_construction_report_title') }}', '{{ config('data_language_1.'.$language.'.notice_construction_report_body') }}');">
                <i class="fas fa-sync-alt"></i> Báo cáo
            </button>
            <button class="button-update" onclick="updateInfo()">
                <i class="fas fa-sync-alt"></i> Cập nhật lại
            </button>
        </div>
    </div>
</div>

<script type="text/javascript">
    /**
     * Xử lý click vào nút nâng cấp/nạp tiền
     * Kiểm tra đăng nhập qua AJAX (vì trang có cache)
     */
    function handleUpgradeClick() {
        fetch('{{ route("ajax.checkLoginForUpgrade") }}', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.logged_in && data.redirect_url) {
                // Đã đăng nhập => redirect đến trang nạp tiền
                window.location.href = data.redirect_url;
            } else if (data.open_modal) {
                // Chưa đăng nhập => mở modal đăng nhập
                if (typeof toggleModalCustomerLoginForm === 'function') {
                    toggleModalCustomerLoginForm('modalLoginFormCustomerBox');
                } else {
                    console.error('toggleModalCustomerLoginForm function not found');
                }
            }
        })
        .catch(error => {
            console.error('Error checking login status:', error);
            // Fallback: mở modal đăng nhập nếu có lỗi
            if (typeof toggleModalCustomerLoginForm === 'function') {
                toggleModalCustomerLoginForm('modalLoginFormCustomerBox');
            }
        });
    }
</script>