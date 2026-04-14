<div class="footerBox">
    
    <div class="footerBox_contentTop">
        <div class="container">
            <div class="expandable-content collapsed" id="expandableContent">
                <p><strong><a href="/" aria-label="hợp tác kinh doanh">Hoptackinhdoanh.com</a></strong> là nền tảng hợp tác kinh doanh chuyên sâu tại Việt Nam, nơi kết nối các <strong>ý tưởng khởi nghiệp</strong>, <strong>dự án tiềm năng</strong>, <strong>nhà đầu tư</strong>, <strong>cộng sự</strong> và <strong>đối tác chiến lược</strong> trên một hệ sinh thái số toàn diện. Dù bạn là người đang tìm kiếm cơ hội đầu tư, muốn phát triển dự án mới, hay cần cố vấn để mở rộng doanh nghiệp, <strong><a href="/" aria-label="hợp tác kinh doanh">Hoptackinhdoanh.com</a></strong> là nơi giúp bạn tìm thấy nguồn lực phù hợp và giải pháp thực tiễn.</p>
                <p>Chúng tôi quy tụ hàng trăm dự án và ý tưởng đến từ nhiều lĩnh vực như <strong>công nghệ</strong>, <strong>thương mại</strong>, <strong>giáo dục</strong>, <strong>nông nghiệp</strong>, <strong>dịch vụ sáng tạo</strong>,… Trong mỗi chuyên mục, người dùng có thể dễ dàng tìm thấy các <strong>dự án đang gọi vốn</strong>, <strong>tìm cộng sự</strong>, <strong>chuyển nhượng mô hình</strong>, <strong>nhượng quyền kinh doanh</strong> hoặc <strong>mời gọi hợp tác đầu tư</strong>.</p>
                <p>Nền tảng được trang bị hệ thống bộ lọc thông minh theo <strong>ngành nghề</strong>, <strong>quy mô</strong>, <strong>nhu cầu hợp tác</strong>, <strong>mức gọi vốn</strong>, giúp bạn dễ dàng chọn lọc và kết nối với đối tác phù hợp nhất trong hàng ngàn cơ hội được cập nhật liên tục.</p>
                <p><strong><a href="/" aria-label="hợp tác kinh doanh">Hoptackinhdoanh.com</a></strong> cũng cung cấp hệ thống <strong>dịch vụ hỗ trợ kinh doanh trọn gói</strong> từ <strong>tư vấn pháp lý</strong>, <strong>kế hoạch kinh doanh</strong>, <strong>xây dựng thương hiệu</strong>, <strong>chuyển đổi số</strong> cho đến <strong>phát triển sản phẩm</strong> và <strong>gọi vốn</strong>. Người dùng có thể đăng dự án, nhận tư vấn chuyên sâu từ đội ngũ chuyên gia và tạo hồ sơ minh bạch để tăng độ tin cậy với cộng đồng đầu tư.</p>
                <p>Chuyên mục <strong>Kiến thức & Kinh nghiệm</strong> cung cấp <strong>bài viết thực tiễn</strong>, <strong>tài liệu mẫu</strong>, <strong>phân tích thị trường</strong> và <strong>hướng dẫn phát triển dự án</strong> giúp bạn tự tin hơn trên hành trình khởi nghiệp hoặc mở rộng quy mô kinh doanh.</p>
                <p><strong><a href="/" aria-label="hợp tác kinh doanh">Hoptackinhdoanh.com</a> – Nền tảng hợp tác kinh doanh đáng tin cậy, kết nối nguồn lực, chia sẻ cơ hội, kiến tạo thành công.</strong></p>
            </div>
            <div class="expand-toggle" id="expandToggle">
                <span class="expand-text">Xem thêm</span>
                <span class="expand-icon">▼</span>
            </div>
        </div>
    </div>

    <div class="footerBox_main">
        <div class="container">
            <div class="footerBox_main_info">
                <div class="footerBox_main_info_logo">
                    <img src="https://hoptackinhdoanh.storage.googleapis.com/storage/images/logo-hoptackinhdoanh-with-text.webp?1233" alt="logo {{ strtoupper(config('main_'.config('app.name').'.author_name')) }}" title="logo {{ strtoupper(config('main_'.config('app.name').'.author_name')) }}" loading="lazy" />
                </div>
                <div class="footerBox_main_info_title">
                    {{ strtoupper(config('main_'.config('app.name').'.company_full_name')) }}
                </div>
                <div class="footerBox_main_info_desc">
                    {{ config('main_'.config('app.name').'.company_info') }}
                </div>
                <div class="footerBox_main_info_list">
                    <div class="footerBox_main_info_list_item">
                        <div class="footerBox_main_info_list_item_icon">
                            <svg><use xlink:href="#icon_location_dot"></use></svg>
                        </div>
                        <div class="footerBox_main_info_list_item_text">
                            {{ config('main_'.config('app.name').'.company_address') }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="footerBox_main_orther">
                <div class="footerBox_main_orther_contact">
                    <div class="footerBox_main_orther_contact_item">
                        <div class="footerBox_main_orther_contact_item_icon">
                            <svg><use xlink:href="#icon_phone_volume"></use></svg>
                        </div>
                        <div class="footerBox_main_orther_contact_item_text">
                            <div class="footerBox_main_orther_contact_item_text_title">
                                Hotline
                            </div>
                            @php
                                $stringHotline = config('main_'.config('app.name').'.hotline');
                            @endphp
                            <a href="tel:{{ \App\Helpers\Number::normalizePhoneNumber($stringHotline) }}" class="footerBox_main_orther_contact_item_text_desc">
                                {{ $stringHotline }}
                            </a>
                        </div>
                    </div>
                    <div class="footerBox_main_orther_contact_item">
                        <div class="footerBox_main_orther_contact_item_icon">
                            <svg><use xlink:href="#icon_handshake"></use></svg>
                        </div>
                        <div class="footerBox_main_orther_contact_item_text">
                            <div class="footerBox_main_orther_contact_item_text_title">
                                Hợp tác đặc biệt
                            </div>
                            <a href="mailto:{{ config('main_'.config('app.name').'.email') }}" class="footerBox_main_orther_contact_item_text_desc">
                                {{ config('main_'.config('app.name').'.email') }}
                            </a>
                        </div>
                    </div>
                    <div class="footerBox_main_orther_contact_item">
                        <div class="footerBox_main_orther_contact_item_icon">
                            <svg><use xlink:href="#icon_flag"></use></svg>
                        </div>
                        <div class="footerBox_main_orther_contact_item_text">
                            <div class="footerBox_main_orther_contact_item_text_title">
                                Báo cáo & Khiếu nại
                            </div>
                            <a href="mailto:{{ config('main_'.config('app.name').'.email_report') }}" class="footerBox_main_orther_contact_item_text_desc">
                                {{ config('main_'.config('app.name').'.email_report') }}
                            </a>
                        </div>
                    </div>
                </div>
                <div class="footerBox_main_orther_menuList">
                    <div class="footerBox_main_orther_menuList_column">
                        <div class="footerBox_main_orther_menuList_column_title">
                            Truy cập nhanh
                        </div>
                        <div class="footerBox_main_orther_menuList_column_list">
                            @php
                                $listPageShow   = \App\Models\Page::select('page_info.*')
                                                    ->where('show_sidebar', 1)
                                                    ->join('seo', 'seo.id', '=', 'page_info.seo_id')
                                                    ->with('seo', 'seos')
                                                    ->orderBy('seo.ordering', 'DESC')
                                                    ->get();
                            @endphp
                            @foreach($listPageShow as $page)
                                @foreach($page->seos as $seo)
                                    @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language)
                                        @php
                                            $title = $seo->infoSeo->title ?? null;
                                        @endphp
                                        <a href="/{{ $seo->infoSeo->slug_full }}" title="{{ $title }}" class="footerBox_main_orther_menuList_column_list_item">
                                            {{ $title }}
                                        </a>
                                    @break
                                    @endif
                                @endforeach
                            @endforeach
                        </div>
                    </div>

                    <div class="footerBox_main_orther_menuList_column">
                        <div class="footerBox_main_orther_menuList_column_title">
                            Dịch vụ
                        </div>
                        <div class="footerBox_main_orther_menuList_column_list">
                            <a href="{{ route('user.pricing.index') }}" title="Bảng giá tin đăng" class="footerBox_main_orther_menuList_column_list_item">
                                Bảng giá tin đăng
                            </a>
                            <a href="{{ route('user.writing-service.index') }}" title="Dịch vụ viết tin" class="footerBox_main_orther_menuList_column_list_item">
                                Dịch vụ viết tin
                            </a>
                        </div>
                    </div>
                    <div class="footerBox_main_orther_menuList_column">
                        <div class="registryEmailBox">
                            <div class="registryEmailBox_title">
                                Đăng ký nhận thông tin mới nhất từ chúng tôi
                            </div>
                            <div class="registryEmailBox_input">
                                <form id="registryEmail" method="GET" onsubmit="submitFormRegistryEmail('registryEmail'); return false;">
                                    <div class="registryEmailBox_input_wrapper">
                                    <input 
                                        type="email" 
                                        name="registry_email" 
                                        placeholder="Email của bạn...." 
                                        required 
                                    />
                                        <div class="registryEmailBox_input_icon">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                                <polyline points="22,6 12,13 2,6"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <button type="submit" style="display: none;"></button>
                                </form>
                            </div>
                            <div class="registryEmailBox_button">
                                @include('user.components.action-button', [
                                    'type' => 'button',
                                    'text' => 'Đăng ký',
                                    'icon' => '<path d="M5 12h14M12 5l7 7-7 7"/>',
                                    'variant' => 'primary',
                                    'size' => 'md',
                                    'onclick' => "submitFormRegistryEmail('registryEmail')",
                                    'class' => 'registryEmailBox_button_action',
                                    'iconRight' => true,
                                    'iconAnimation' => 'translate'
                                ])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</div>
<div class="copyright">
    <div class="container">{!! config('data_language_1.'.$language.'.copyright') !!}</div>
</div>
@push('scriptCustom')
    <script type="text/javascript">
        // Expandable content functionality - wrapped in IIFE to avoid conflicts
        (function() {
        const expandableContent = document.getElementById('expandableContent');
        const expandToggle = document.getElementById('expandToggle');
            
            if (!expandableContent || !expandToggle) {
                return; // Elements don't exist, exit early
            }
            
        const expandText = expandToggle.querySelector('.expand-text');
        const expandIcon = expandToggle.querySelector('.expand-icon');

        expandToggle.addEventListener('click', function() {
            const isExpanded = expandableContent.classList.contains('expanded');
            
            if (isExpanded) {
                // Collapse
                expandableContent.classList.remove('expanded');
                expandableContent.classList.add('collapsed');
                    if (expandText) expandText.textContent = 'Xem thêm';
                expandToggle.classList.remove('expanded');
                
                // Smooth scroll to top of content
                expandableContent.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'start' 
                });
            } else {
                // Expand
                expandableContent.classList.remove('collapsed');
                expandableContent.classList.add('expanded');
                    if (expandText) expandText.textContent = 'Thu gọn';
                expandToggle.classList.add('expanded');
            }
        });

        // Auto-collapse on page load
            if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            expandableContent.classList.add('collapsed');
        });
            } else {
                expandableContent.classList.add('collapsed');
            }

        // Smooth scroll behavior for better UX
        expandToggle.addEventListener('click', function(e) {
            // Add ripple effect
            const button = this;
            const rect = button.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            button.style.setProperty('--x', x + 'px');
            button.style.setProperty('--y', y + 'px');
        });
        })();

        /* tính năng registry email ở footer */
        function submitFormRegistryEmail(idForm) {
            event.preventDefault();
            const language  = $('#language').val();
            const inputEmail = $('#' + idForm).find('[name*=registry_email]');
            const valueEmail = inputEmail.val();
            if (isValidEmail(valueEmail)) {
                fetch("/registryEmail?registry_email=" + encodeURIComponent(valueEmail) + "&language=" + encodeURIComponent(language), {
                    method: 'GET',
                    mode: 'cors'
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(response => {
                    inputEmail.val('');
                    /* bật thông báo */
                    setMessageModal(response.title, response.content);
                })
                .catch(error => {
                    console.error("Fetch request failed:", error);
                });
            } else {
                inputEmail.val('');
                inputEmail.attr('placeholder', 'Email không hợp lệ!');
            }
        }
    </script>
@endpush