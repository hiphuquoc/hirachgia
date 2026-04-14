@extends('layouts.main')
@push('cssFirstView')
    <!-- trường hợp là local thì dùng vite để chạy npm run dev lúc code -->
    @if(config('app.env')=='local')
        @vite('resources/sources/main/post-first-view.scss')
    @else
        @php
            $manifest           = json_decode(file_get_contents(public_path('build/manifest.json')), true);
            $cssFirstView       = $manifest['resources/sources/main/post-first-view.scss']['file'];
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
        <!-- phần chính bài đăng -->
        <div class="layoutPageCategoryBlog container">
            <div class="layoutPageCategoryBlog_main">
                <!-- tiêu đề h1 -->
                <h1 class="titlePage">{{ $itemSeo->title ?? null }}</h1>
                <!-- headline -->
                <div class="headLineTitle">
                    @if(!empty($item->exchangeOutstandings)&&$item->exchangeOutstandings->isNotEmpty())
                        @foreach($item->exchangeOutstandings as $exchangeOutstanding)
                            @foreach($exchangeOutstanding->infoExchangeTag->seos as $s)
                                @if(!empty($s->infoSeo->language)&&$s->infoSeo->language==$language)
                                    @php
                                        if($loop->index==3) break;
                                    @endphp
                                    <div class="headLineTitle_item">
                                        <svg><use xlink:href="#{{ $exchangeOutstanding->infoExchangeTag->icon ?? null }}"></use></svg>
                                        <div>{{ $s->infoSeo->title ?? null }}</div>
                                    </div>
                                    @break 
                                @endif 
                            @endforeach
                        @endforeach
                    @endif
                    <div class="headLineTitle_item">
                        <svg><use xlink:href="#icon_clock"></use></svg>
                        <div>{{ \App\Helpers\Number::timeAgoVi($item->updated_at) }}</div>
                    </div>
                    {{-- <div class="headLineTitle_item">
                        <svg><use xlink:href="#icon_eye_bold"></use></svg>
                        <div>{{ \App\Helpers\Number::formatViews($item->viewed) }}</div>
                    </div> --}}
                </div>
                <!-- bussiness box -->
                <div class="contentBox">
                    <div class="businessPlanDetailBox">
                        <div class="businessPlanDetailBox_gallery">
                            <!-- gallery box -->
                            @include('main.post.gallery')
                        </div>
                        <div class="businessPlanDetailBox_contentBox">
                            @php
                                $contents = [];
                                foreach($item->seos as $seo){
                                    if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language){
                                        $contents = $seo->infoSeo->postContents;
                                        break;
                                    }
                                }
                            @endphp
                            @include('main.post.content', [
                                'contents'  => $contents,
                            ])

                            <!-- tài liệu đính kèm -->
                            @if(!empty($itemSeo->attachments)&&$itemSeo->attachments->isNotEmpty())
                                <div id="tai-lieu-dinh-kem" class="businessPlanDetailBox_contentBox_item">
                                    <div class="businessPlanDetailBox_contentBox_item_title">
                                        <svg><use xlink:href="#icon_paperclip"></use></svg>
                                        <h2>Tài liệu đính kèm</h2>
                                    </div>
                                    <div class="businessPlanDetailBox_contentBox_item_content">
                                        <div class="attachmentBox">
                                            @foreach($itemSeo->attachments as $attachment)
                                                <a href="{{ \App\Helpers\Image::getUrlImageCloud($attachment->file_cloud) }}" target="_blank" class="attachmentBox_item">
                                                    <div class="attachmentBox_item_title maxLine_2">
                                                        {{ $attachment->title }}
                                                    </div>
                                                    <div class="attachmentBox_item_extension">
                                                        {{ $attachment->file_extension }}
                                                    </div>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                </div>
            </div>
            <div class="layoutPageCategoryBlog_sidebar hide-990">
                @include('main.post.sideBar', [
                    'contents'  => $contents,
                    'contact'   => $item->contact,
                ])
            </div>
        </div>
        <!-- bài đăng liên quan -->
        <div class="sectionBox">
            <div class="container">
                <div class="sectionBox_title">
                    <h2>Tin đăng liên quan</h2>
                </div>
                <!-- box danh sách dự án -->
                <div class="sectionBox_box">
                    @include('main.exchange.bussinessBox', ['post' => [], 'typeLayout' => 'grid'])
                </div>
            </div>
        </div>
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
    <!-- box thông tin liên hệ mobile -->
    @php
        $contactName = $item->contact->name ?? null;
        $imageAvatar = config('image.icon_default');
        if(!empty($item->contact->avatar_file_cloud)) {
            $imageAvatar = \App\Helpers\Image::getUrlImageCloud($item->contact->avatar_file_cloud);
        }
        
        // Mask phone number - sử dụng helper Charactor
        $fullPhone = $item->contact->phone ?? '';
        $maskedPhoneMobile = $fullPhone ? \App\Helpers\Charactor::maskPhone($fullPhone) : '---';
    @endphp
    <div class="founderBoxMobile" data-post-id="{{ $item->id }}">
        <div class="container">
            <div class="founderBoxMobile_item avatar">
                <div class="founderBoxMobile_item_image" style="background:url('{{ $imageAvatar }}') no-repeat;background-size:100%;"></div>
            </div>
            @if(!empty($item->contact->zalo))
                <a href="https://zalo.me/{{ $item->contact->zalo }}" target="_blank" class="founderBoxMobile_item zalo" onclick="trackZaloClick({{ $item->id }})">
                    <div class="founderBoxMobile_item_image"></div>
                    <div>Zalo</div>
                </a>
            @endif
            <a href="tel:{{ $fullPhone }}" class="founderBoxMobile_item phoneNumber phoneRevealBtnMobile" 
                    data-post-id="{{ $item->id }}"
                    data-phone-full="{{ $fullPhone }}"
                    data-phone-masked="{{ $maskedPhoneMobile }}"
                    onclick="revealPhoneMobile(this, event)">
                <svg class="founderBoxMobile_item_image"><use xlink:href="#icon_phone_volume"></use></svg>
                <span class="phoneTextMobile">{{ $maskedPhoneMobile }}</span>
            </a>
            <button type="button" class="founderBoxMobile_item share" onclick="toggleMobileShare()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                <div>Chia sẻ</div>
            </button>
        </div>
        
        {{-- Mobile share popup --}}
        <div class="founderBoxMobile_sharePopup" id="mobileSharePopup">
            <div class="founderBoxMobile_sharePopup_overlay" onclick="toggleMobileShare()"></div>
            <div class="founderBoxMobile_sharePopup_content">
                <div class="founderBoxMobile_sharePopup_content_header">
                    <span>Chia sẻ tin này</span>
                    <button type="button" onclick="toggleMobileShare()">&times;</button>
                </div>
                <div class="founderBoxMobile_sharePopup_content_buttons">
                    <button type="button" class="shareBtnMobile" onclick="sharePost('facebook', {{ $item->id }})">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        <span>Facebook</span>
                    </button>
                    <button type="button" class="shareBtnMobile" onclick="sharePost('zalo', {{ $item->id }})">
                        <svg viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="11"/><text x="12" y="16" text-anchor="middle" fill="white" font-size="10" font-weight="bold">Z</text></svg>
                        <span>Zalo</span>
                    </button>
                    <button type="button" class="shareBtnMobile" onclick="sharePost('twitter', {{ $item->id }})">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        <span>Twitter</span>
                    </button>
                    <button type="button" class="shareBtnMobile" onclick="copyPostLink({{ $item->id }})">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        <span>Sao chép link</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- === START:: Zalo Ring === -->
    {{-- @include('main.snippets.zaloRing') --}}
    <!-- === END:: Zalo Ring === -->
@endpush
@push('scriptCustom')
    <script type="text/javascript">
        // Post ID for tracking
        const POST_ID = {{ $item->id }};
        const CSRF_TOKEN = '{{ csrf_token() }}';
        
        document.addEventListener('DOMContentLoaded', function() {
            let interval;

            $(document).on('mouseenter', '.categoryGrid_box_item_image', function() {
                var $children = $(this).children('img');
                let currentIndex = 0;

                $children.eq(currentIndex).removeClass('active');
                currentIndex = (currentIndex + 1) % $children.length;
                $children.eq(currentIndex).addClass('active');

                interval = setInterval(function() {
                    $children.eq(currentIndex).removeClass('active');
                    currentIndex = (currentIndex + 1) % $children.length;
                    $children.eq(currentIndex).addClass('active');
                }, 2000);

            }).on('mouseleave', '.categoryGrid_box_item_image', function() {
                clearInterval(interval);
                var $children = $(this).children('img');
                $children.removeClass('active');
                $children.eq(0).addClass('active');
            });

            function initializeImages() {
                $('.categoryGrid_box_item_image').each(function() {
                    var $children = $(this).children('img');
                    $children.eq(0).addClass('active');
                });
            }

            initializeImages();

            // Track view
            trackView(POST_ID);

            // Loading related posts
            loadPostForPage();
        });

        function hideShowContent(elemtBtn){
            const elemtContent = $(elemtBtn).next();
            const displayContent = elemtContent.css('display');
            elemtContent.css('display', displayContent == 'none' ? 'block' : 'none');
        }
        
        // ============================================================================
        // TRACKING FUNCTIONS
        // ============================================================================
        
        // Track view
        function trackView(postId) {
            fetch('/api/tracking/view', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({ post_id: postId })
            }).catch(err => console.log('Track view error:', err));
        }
        
        // Track Zalo click
        function trackZaloClick(postId) {
            fetch('/api/tracking/zalo-click', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({ post_id: postId })
            }).catch(err => console.log('Track zalo error:', err));
        }
        
        // Reveal phone number (sidebar - desktop)
        function revealPhoneSidebar(element, event) {
            const postId = parseInt(element.dataset.postId) || POST_ID;
            const phoneNumber = element.querySelector('.phoneRevealBox_number');
            const fullPhone = element.dataset.phoneFull;
            
            // Already revealed - let tel: link work
            if (element.classList.contains('revealed')) {
                return;
            }
            
            // Prevent tel: link on first click
            if (event) {
                event.preventDefault();
            }
            
            // Track phone reveal
            fetch('/api/tracking/phone-reveal', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({ post_id: postId })
            }).catch(err => console.log('Track phone reveal error:', err));
            
            // Reveal phone with animation
            if (phoneNumber) {
                phoneNumber.style.opacity = '0';
                setTimeout(() => {
                    phoneNumber.textContent = fullPhone;
                    phoneNumber.style.opacity = '1';
                }, 150);
            }
            element.classList.add('revealed');
        }
        
        // Reveal phone number (mobile)
        function revealPhoneMobile(element, event) {
            const postId = parseInt(element.dataset.postId) || POST_ID;
            const phoneText = element.querySelector('.phoneTextMobile');
            const fullPhone = element.dataset.phoneFull;
            
            // Already revealed - let tel: link work
            if (element.classList.contains('revealed')) {
                return;
            }
            
            // Prevent tel: link on first click
            if (event) {
                event.preventDefault();
            }
            
            // Track phone reveal
            fetch('/api/tracking/phone-reveal', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({ post_id: postId })
            }).catch(err => console.log('Track phone reveal error:', err));
            
            // Reveal phone
            if (phoneText) {
                phoneText.textContent = fullPhone;
            }
            element.classList.add('revealed');
        }
        
        // Copy phone number
        function copyPhoneNumber(postId, phone) {
            navigator.clipboard.writeText(phone).then(() => {
                showToast('Đã sao chép số điện thoại!');
                
                // Track copy action
                fetch('/api/tracking/copy-phone', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({ post_id: postId })
                });
            }).catch(err => {
                console.error('Copy failed:', err);
            });
        }
        
        // Share post
        function sharePost(platform, postId) {
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);
            let shareUrl = '';
            
            switch (platform) {
                case 'facebook':
                    shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                    break;
                case 'zalo':
                    shareUrl = `https://zalo.me/share/social/?url=${url}&title=${title}`;
                    break;
                case 'twitter':
                    shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
                    break;
            }
            
            if (shareUrl) {
                window.open(shareUrl, '_blank', 'width=600,height=400');
            }
            
            // Track share
            fetch('/api/tracking/share', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({ post_id: postId, platform: platform })
            });
            
            // Close mobile popup
            const popup = document.getElementById('mobileSharePopup');
            if (popup) popup.classList.remove('active');
        }
        
        // Copy post link
        function copyPostLink(postId) {
            navigator.clipboard.writeText(window.location.href).then(() => {
                showToast('Đã sao chép liên kết!');
                
                // Track share
                fetch('/api/tracking/share', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({ post_id: postId, platform: 'copy_link' })
                });
            });
            
            // Close mobile popup
            const popup = document.getElementById('mobileSharePopup');
            if (popup) popup.classList.remove('active');
        }
        
        // Toggle mobile share popup
        function toggleMobileShare() {
            const popup = document.getElementById('mobileSharePopup');
            if (popup) {
                popup.classList.toggle('active');
            }
        }
        
        // Toast notification
        function showToast(message) {
            let toast = document.getElementById('toastNotification');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'toastNotification';
                toast.className = 'toastNotification';
                document.body.appendChild(toast);
            }
            toast.textContent = message;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3000);
        }
        
        // ============================================================================
        // REVEAL MASKED CONTACT IN CONTENT
        // ============================================================================
        
        // Reveal masked phone/email in content
        function revealMaskedContact(element, event) {
            // Already revealed - let the link work normally
            if (element.classList.contains('revealed')) {
                return;
            }
            
            // Prevent link navigation on first click
            if (event) {
                event.preventDefault();
            }
            
            const postId = element.dataset.postId || POST_ID;
            const type = element.dataset.type; // 'phone' or 'email'
            const fullValue = element.dataset.full;
            const fullText = element.dataset.fullText || fullValue;
            
            // Track reveal action
            const trackEndpoint = type === 'phone' ? '/api/tracking/content-phone-reveal' : '/api/tracking/content-email-reveal';
            
            fetch(trackEndpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({ post_id: parseInt(postId) })
            }).catch(err => console.log('Track error:', err));
            
            // Reveal the full value (use fullText for display, fullValue is for href)
            element.innerHTML = fullText;
            element.classList.add('revealed');
        }
    </script>
@endpush
