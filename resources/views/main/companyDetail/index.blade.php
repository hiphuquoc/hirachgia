@extends('layouts.main')
@push('cssFirstView')
    <!-- trường hợp là local thì dùng vite để chạy npm run dev lúc code -->
    @if(config('app.env')=='local')
        @vite('resources/sources/main/company-detail-first-view.scss')
    @else
        @php
            $manifest           = json_decode(file_get_contents(public_path('build/manifest.json')), true);
            $cssFirstView       = $manifest['resources/sources/main/company-detail-first-view.scss']['file'];
        @endphp
        <style type="text/css">
            {!! file_get_contents(asset('build/' . $cssFirstView)) !!}
        </style>
    @endif
@endpush
@push('headCustom')
<!-- ===== START:: SCHEMA ===== -->
    <!-- STRAT:: Title - Description - Social -->
    @include('main.schema.breadcrumb', compact('breadcrumb'))
    <!-- END:: Title - Description - Social -->

    <!-- STRAT:: Organization Schema -->
    @include('main.schema.organization')
    <!-- END:: Organization Schema -->

    <!-- STRAT:: Article Schema -->
    @include('main.schema.article', compact('item'))
    <!-- END:: Article Schema -->

    <!-- STRAT:: Article Schema -->
    @include('main.schema.creativeworkseries', compact('item'))
    <!-- END:: Article Schema -->
    
    {{-- <!-- STRAT:: FAQ Schema -->
    @include('main.schema.itemlist', ['data' => $categories])
    <!-- END:: FAQ Schema --> --}}

    <!-- STRAT:: Title - Description - Social -->
    @include('main.schema.social', ['item' => $item, 'lowPrice' => 1, 'highPrice' => 5])
    <!-- END:: Title - Description - Social -->

    <!-- STRAT:: FAQ Schema -->
    @include('main.schema.faq', ['data' => $itemSeo])
    <!-- END:: FAQ Schema -->
<!-- ===== END:: SCHEMA ===== -->
@endpush
@section('content')

    @include('main.snippets.breadcrumb', ['marginLeftForLogo' => true])

    <div class="pageContent">
        {{-- <!-- phần chính bài đăng -->
        <div class="layoutPageCategoryBlog container">
            <div class="layoutPageCategoryBlog_main">
                
            </div>
            <div class="layoutPageCategoryBlog_sidebar hide-990">
            </div>
        </div> --}}
        <div class="container">
            {{-- <!-- tiêu đề h1 -->
            <h1 class="titlePage">{{ $itemSeo->title ?? null }}</h1>
            <!-- headline -->
            <div class="headLineTitle">

                <div class="headLineTitle_item">
                    <svg><use xlink:href="#icon_map_pin"></use></svg>
                    <div>Long An</div>
                </div>
                
            </div> --}}
            <!-- thông tin doanh nghiệp -->
            <div class="contentBox {{ !empty($item->type_vip) ? 'vipCompany' : '' }}">
                <div class="companyDetail fade-in">
                    @include('main.companyDetail.body', compact('item'))
                </div>
            </div>
        </div>

        {{-- <!-- Doanh nghiệp cùng nghành -->
        <div class="sectionBox">
            <div class="container">
                <div class="sectionBox_title">
                    <h2>Doanh nghiệp nổi bật</h2>
                </div>
                <!-- box danh sách dự án -->
                <div class="sectionBox_box">

                </div>
            </div>
        </div> --}}
    </div>
    
@endsection
@push('modal')
    {{-- <!-- Message Add to Cart -->
    <div id="js_addToCart_idWrite">
        @include('main.cart.cartMessage', [
            'title'     => '',
            'option'    => null,
            'quantity'  => 0,
            'price'     => 0,
            'image'     => null,
            'language'  => $language
        ])
    </div> --}}
@endpush
@push('bottom')
    @auth
        @php
            $user = Auth::user();
            $canUpgrade = false;
            $canEdit = false;
            
            // Kiểm tra quyền sở hữu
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
        
        @if($canUpgrade || $canEdit)
            <!-- Modal Upgrade Company -->
            <div id="upgradeCompanyModal" class="modal" style="display: none;">
                <div class="modal-overlay" onclick="closeUpgradeModal()"></div>
                <div class="modal-content">
                    <div class="modal-header">
                        <h3>💰 Nâng cấp Doanh nghiệp Vàng</h3>
                        <button type="button" class="modal-close" onclick="closeUpgradeModal()">×</button>
                    </div>
                    <div class="modal-body">
                        <div class="upgrade-info">
                            <p><strong>Giá nâng cấp:</strong> <span class="price-highlight">280.000đ</span></p>
                            <p><strong>Số dư ví hiện tại:</strong> <span id="currentWalletBalance">{{ number_format($user->wallet_balance, 0, ',', '.') }}đ</span></p>
                            <p id="balanceWarning" class="text-warning" style="display: none;">
                                ⚠️ Số dư ví không đủ. Vui lòng <a href="{{ route('user.wallet.deposit.form') }}">nạp thêm tiền</a>.
                            </p>
                        </div>
                        <div class="upgrade-benefits">
                            <h4>Lợi ích khi nâng cấp:</h4>
                            <ul>
                                <li>✅ Gắn huy hiệu "Doanh nghiệp Vàng"</li>
                                <li>✅ Ưu tiên hiển thị đầu tiên</li>
                                <li>✅ Tùy chỉnh logo, mô tả, website</li>
                                <li>✅ Đăng sản phẩm và dịch vụ</li>
                                <li>✅ Sử dụng trọn đời, không phí gia hạn</li>
                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeUpgradeModal()">Hủy</button>
                        <button type="button" class="btn btn-primary" id="confirmUpgradeBtn" onclick="confirmUpgrade({{ $item->id }})">
                            Xác nhận nâng cấp
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Modal Edit Company -->
            <div id="editCompanyModal" class="modal" style="display: none;">
                <div class="modal-overlay" onclick="closeEditCompanyModal()"></div>
                <div class="modal-content">
                    <div class="modal-header">
                        <h3>✏️ Chỉnh sửa thông tin Doanh nghiệp</h3>
                        <button type="button" class="modal-close" onclick="closeEditCompanyModal()">×</button>
                    </div>
                    <form id="editCompanyForm" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="subtitle_vip">Mô tả ngắn (Subtitle)</label>
                                <textarea 
                                    id="subtitle_vip" 
                                    name="subtitle_vip" 
                                    class="form-control" 
                                    rows="3" 
                                    maxlength="500"
                                    placeholder="Nhập mô tả ngắn về doanh nghiệp..."
                                >{{ $item->subtitle_vip ?? '' }}</textarea>
                                <small class="form-text text-muted">Tối đa 500 ký tự</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="website">Website</label>
                                <input 
                                    type="url" 
                                    id="website" 
                                    name="website" 
                                    class="form-control" 
                                    value="{{ $item->website ?? '' }}"
                                    placeholder="https://example.com"
                                />
                            </div>
                            
                            <div class="form-group">
                                <label for="file_cloud_logo">Logo doanh nghiệp</label>
                                <input 
                                    type="file" 
                                    id="file_cloud_logo" 
                                    name="file_cloud_logo" 
                                    class="form-control" 
                                    accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                                    onchange="previewLogo(this)"
                                />
                                <small class="form-text text-muted">Định dạng: JPG, PNG, GIF, WEBP. Tối đa 5MB</small>
                                <div id="logoPreview" class="logo-preview" style="margin-top: 10px; display: none;">
                                    <img id="logoPreviewImg" src="" alt="Logo preview" style="max-width: 200px; max-height: 200px;" />
                                </div>
                                @if(!empty($item->file_cloud_logo))
                                    <div class="current-logo" style="margin-top: 10px;">
                                        <p><strong>Logo hiện tại:</strong></p>
                                        <img src="{{ \App\Helpers\Image::getUrlImageCloud($item->file_cloud_logo) }}" alt="Current logo" style="max-width: 200px; max-height: 200px;" />
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" onclick="closeEditCompanyModal()">Hủy</button>
                            <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <script>
                let currentCompanyId = {{ $item->id }};
                
                function openUpgradeModal(companyId) {
                    currentCompanyId = companyId;
                    checkWalletBalance();
                    const modal = document.getElementById('upgradeCompanyModal');
                    if (modal) {
                        modal.style.display = 'flex';
                        document.body.style.overflow = 'hidden';
                    }
                }
                
                function closeUpgradeModal() {
                    const modal = document.getElementById('upgradeCompanyModal');
                    if (modal) {
                        modal.style.display = 'none';
                        document.body.style.overflow = '';
                    }
                }
                
                function openEditCompanyModal(companyId) {
                    currentCompanyId = companyId;
                    const modal = document.getElementById('editCompanyModal');
                    if (modal) {
                        modal.style.display = 'flex';
                        document.body.style.overflow = 'hidden';
                    }
                }
                
                function closeEditCompanyModal() {
                    const modal = document.getElementById('editCompanyModal');
                    if (modal) {
                        modal.style.display = 'none';
                        document.body.style.overflow = '';
                    }
                }
                
                function checkWalletBalance() {
                    const balance = {{ $user->wallet_balance }};
                    const price = 280000;
                    const warningEl = document.getElementById('balanceWarning');
                    const confirmBtn = document.getElementById('confirmUpgradeBtn');
                    
                    if (balance < price) {
                        warningEl.style.display = 'block';
                        confirmBtn.disabled = true;
                        confirmBtn.classList.add('disabled');
                    } else {
                        warningEl.style.display = 'none';
                        confirmBtn.disabled = false;
                        confirmBtn.classList.remove('disabled');
                    }
                }
                
                function confirmUpgrade(companyId) {
                    if (confirm('Bạn có chắc chắn muốn nâng cấp doanh nghiệp này lên Doanh nghiệp Vàng với giá 280.000đ?')) {
                        const btn = document.getElementById('confirmUpgradeBtn');
                        btn.disabled = true;
                        btn.textContent = 'Đang xử lý...';
                        
                        fetch(`/user/company/${companyId}/upgrade`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert(data.message);
                                if (data.redirect) {
                                    window.location.href = data.redirect;
                                } else {
                                    location.reload();
                                }
                            } else {
                                alert(data.message || 'Có lỗi xảy ra. Vui lòng thử lại.');
                                if (data.redirect) {
                                    window.location.href = data.redirect;
                                }
                                btn.disabled = false;
                                btn.textContent = 'Xác nhận nâng cấp';
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Có lỗi xảy ra. Vui lòng thử lại sau.');
                            btn.disabled = false;
                            btn.textContent = 'Xác nhận nâng cấp';
                        });
                    }
                }
                
                function previewLogo(input) {
                    if (input.files && input.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            document.getElementById('logoPreviewImg').src = e.target.result;
                            document.getElementById('logoPreview').style.display = 'block';
                        };
                        reader.readAsDataURL(input.files[0]);
                    }
                }
                
                document.getElementById('editCompanyForm').addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    const submitBtn = this.querySelector('button[type="submit"]');
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Đang lưu...';
                    
                    fetch(`/user/company/${currentCompanyId}/update`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            if (data.redirect) {
                                window.location.href = data.redirect;
                            } else {
                                location.reload();
                            }
                        } else {
                            alert(data.message || 'Có lỗi xảy ra. Vui lòng thử lại.');
                            submitBtn.disabled = false;
                            submitBtn.textContent = 'Lưu thay đổi';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Có lỗi xảy ra. Vui lòng thử lại sau.');
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Lưu thay đổi';
                    });
                });
            </script>
        @endif
    @endauth
    
    {{-- <!-- box thông tin liên hệ mobile -->
    @php
        $contactName = $item->contact->name ?? null;
        $imageAvatar = config('image.icon_default');
        if(!empty($item->contact->avatar_file_cloud)) {
            $imageAvatar = \App\Helpers\Image::getUrlImageCloud($item->contact->avatar_file_cloud);
        }   
    @endphp
    <div class="founderBoxMobile">
        <div class="container">
            <div class="founderBoxMobile_item avatar">
                <div class="founderBoxMobile_item_image" style="background:url('{{ $imageAvatar }}') no-repeat;background-size:100%;"></div>
            </div>
            @if(!empty($item->contact->zalo))
                <a href="https://zalo.me/{{ $item->contact->zalo }}" target="_blank" class="founderBoxMobile_item zalo">
                    <div class="founderBoxMobile_item_image"></div>
                    <div>Zalo</div>
                </a>
            @endif
            <a href="tel:{{ $item->contact->phone ?? '---' }}" class="founderBoxMobile_item phoneNumber">
                <svg class="founderBoxMobile_item_image"><use xlink:href="#icon_phone_volume"></use></svg>
                <div>{{ $item->contact->phone ?? '---' }}</div>
            </a>
        </div>
    </div> --}}

    <!-- === START:: Zalo Ring === -->
    {{-- @include('main.snippets.zaloRing') --}}
    <!-- === END:: Zalo Ring === -->
@endpush
@push('scriptCustom')
    <script type="text/javascript">

        // Add smooth scroll animation
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.companyDetailDetail-info-card, .companyDetailDetail-business-activities');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animation = 'fadeIn 0.8s ease-in';
                    }
                });
            });
            
            cards.forEach(card => {
                observer.observe(card);
            });

            // tải tin đăng doanh nghiệp VIP
            loadPostForPage();

            // lấy mã QR
            createQRLink("{{ config('app.url') }}/{{ $itemSeo->slug_full ?? '' }}", 'createQRLink_idWrite');

            // tải mã QR
            const qrImg = document.getElementById('createQRLink_idWrite');
            qrImg.addEventListener('click', function () {
                const svgData = atob(qrImg.src.split(',')[1]); // giải mã base64
                const svgBlob = new Blob([svgData], { type: 'image/svg+xml;charset=utf-8' });
                const url = URL.createObjectURL(svgBlob);

                const img = new Image();
                img.onload = function () {
                    const canvas = document.createElement('canvas');
                    canvas.width = img.width;
                    canvas.height = img.height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0);

                    // Convert canvas to PNG and trigger download
                    const pngUrl = canvas.toDataURL('image/png');
                    const a = document.createElement('a');
                    a.href = pngUrl;
                    a.download = 'qr-ho-so-doanh-nghiep.png';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);

                    // Giải phóng URL blob
                    URL.revokeObjectURL(url);
                };
                img.src = url;
            });

            // Gắn sự kiện click cho tất cả ô thông tin cần copy
            document.querySelectorAll('.companyDetail-info-invoice').forEach(function (el) {
                el.style.cursor = 'pointer';
                el.addEventListener('click', function (event) {
                    const text = el.innerText.trim();
                    const companyId = {{ $item->id }};
                    
                    // Xác định loại info dựa trên label hoặc nội dung
                    let infoType = 'mst';
                    const parentItem = el.closest('.companyDetail-info-item');
                    if (parentItem) {
                        const label = parentItem.querySelector('.companyDetail-info-label')?.textContent?.toLowerCase() || '';
                        if (label.includes('mã số thuế') || label.includes('mst')) {
                            infoType = 'mst';
                        } else if (label.includes('tên đơn vị') || label.includes('tên công ty')) {
                            infoType = 'name';
                        } else if (label.includes('địa chỉ')) {
                            infoType = 'address';
                        }
                    }

                    // Copy to clipboard
                    navigator.clipboard.writeText(text).then(() => {
                        showCopiedTooltip(event.pageX, event.pageY, 'Đã sao chép "' + text + '"');
                        
                        // Track copy action
                        fetch('/api/tracking/company/copy-info', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                company_id: companyId,
                                info_type: infoType
                            })
                        }).catch(err => console.log('Track copy error:', err));
                    }).catch(err => {
                        console.error('Clipboard error:', err);
                    });
                });
            });
            
            // Track page view
            trackCompanyView({{ $item->id }});
        });
        
        // Track company view
        function trackCompanyView(companyId) {
            fetch('/api/tracking/company/view', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ company_id: companyId })
            }).catch(err => console.log('Track view error:', err));
        }
        
        // Reveal phone number
        function revealCompanyPhone(element, event) {
            const companyId = parseInt(element.dataset.companyId);
            const phoneText = element.querySelector('.companyPhoneReveal_text');
            const fullPhone = element.dataset.phoneFull;
            const maskedPhone = element.dataset.phoneMasked;
            
            // Already revealed - let tel: link work
            if (element.classList.contains('revealed')) {
                return;
            }
            
            // Prevent tel: link on first click
            if (event) {
                event.preventDefault();
            }
            
            // Track phone reveal
            fetch('/api/tracking/company/phone-reveal', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ company_id: companyId })
            }).catch(err => console.log('Track phone reveal error:', err));
            
            // Reveal phone with animation
            if (phoneText) {
                phoneText.style.opacity = '0';
                setTimeout(() => {
                    phoneText.textContent = fullPhone;
                    phoneText.style.opacity = '1';
                }, 150);
            }
            
            // Hide hint
            const hint = element.querySelector('.companyPhoneReveal_hint');
            if (hint) {
                hint.style.display = 'none';
            }
            
            element.classList.add('revealed');
        }
        
        // Reveal email
        function revealCompanyEmail(element, event) {
            const companyId = parseInt(element.dataset.companyId);
            const emailText = element.querySelector('.companyEmailReveal_text');
            const fullEmail = element.dataset.emailFull;
            const maskedEmail = element.dataset.emailMasked;
            
            // Already revealed - let mailto: link work
            if (element.classList.contains('revealed')) {
                return;
            }
            
            // Prevent mailto: link on first click
            if (event) {
                event.preventDefault();
            }
            
            // Track email reveal
            fetch('/api/tracking/company/email-reveal', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ company_id: companyId })
            }).catch(err => console.log('Track email reveal error:', err));
            
            // Reveal email with animation
            if (emailText) {
                emailText.style.opacity = '0';
                setTimeout(() => {
                    emailText.textContent = fullEmail;
                    emailText.style.opacity = '1';
                }, 150);
            }
            
            // Hide hint
            const hint = element.querySelector('.companyEmailReveal_hint');
            if (hint) {
                hint.style.display = 'none';
            }
            
            element.classList.add('revealed');
        }
        
        // Track link click
        function trackCompanyLinkClick(element, linkType) {
            const companyId = parseInt(element.dataset.companyId);
            
            fetch('/api/tracking/company/click-link', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    company_id: companyId,
                    link_type: linkType
                })
            }).catch(err => console.log('Track link click error:', err));
        }

        function createQRLink(link, idWrite){
            const queryString = new URLSearchParams({ link }).toString();
            fetch('/createQRLink?' + queryString)
            .then(response => {
                if (!response.ok) throw new Error('Fetch lỗi');
                return response.json();
            })
            .then(data => {
                if (data.image) {
                    document.getElementById(idWrite).src = data.image;
                }
            })
            .catch(error => {
                console.error("Fetch request failed:", error);
            });
        }

        // Hiển thị tooltip tại vị trí chuột
        function showCopiedTooltip(x, y, message) {
            const tooltip = document.createElement('div');
            tooltip.className = 'copied-tooltip';
            tooltip.textContent = message;
            document.body.appendChild(tooltip);

            // Vị trí hiển thị
            tooltip.style.top = (y - 40) + 'px';
            tooltip.style.left = (x - tooltip.offsetWidth / 2) + 'px';

            // Tự xóa sau 5s
            setTimeout(() => {
                tooltip.remove();
            }, 3000);
        }

    </script>
@endpush
