@if(!empty($user))
    @php
        $userName = $user->name ?? 'User';
        $userInitial = mb_strtoupper(mb_substr($userName, 0, 1));
        $currentRoute = request()->route() ? request()->route()->getName() : '';
        $currentPath = request()->path();
        
        // Menu items quản lý tài khoản
        $accountMenuItems = [
            [
                'url' => route('user.posts.index'),
                'icon' => 'icon_file',
                'label' => config('data_language_1.'.$language.'.my_posts') ?? 'Tin đăng của tôi',
                'active' => str_starts_with($currentRoute, 'user.posts') || str_starts_with($currentPath, 'user/posts'),
                'badge' => null,
            ],
            [
                'url' => route('user.wallet.index'),
                'icon' => 'icon_wallet',
                'label' => config('data_language_1.'.$language.'.wallet') ?? 'Ví tiền',
                'active' => str_starts_with($currentRoute, 'user.wallet') || str_starts_with($currentPath, 'user/wallet'),
                'badge' => !empty($user->wallet_balance) ? \App\Helpers\Number::formatCurrency($user->wallet_balance) : null,
            ],
        ];
        
        // Menu items hỗ trợ & dịch vụ
        $serviceMenuItems = [
            // [
            //     'url' => '/huong-dan-dang-tin',
            //     'icon' => 'icon_book_open',
            //     'label' => 'Hướng dẫn đăng tin',
            //     'external' => false,
            // ],
            [
                'url' => '/bang-gia-tin-dang',
                'icon' => 'icon_money_bill_wave',
                'label' => 'Bảng giá tin đăng',
                'external' => false,
                'highlight' => true,
            ],
            [
                'url' => '/dich-vu-viet-tin-dang-chuyen-nghiep',
                'icon' => 'icon_pen_nib',
                'label' => 'Dịch vụ viết tin đăng',
                'external' => false,
                'tag' => 'HOT',
            ],
        ];
    @endphp
    <div class="loginBoxMobile" onClick="toggleMenuListMobile();">
        <div class="loginBoxMobile_trigger">
            <div class="loginBoxMobile_avatar">
                @if(!empty($user->avatar))
                    <img src="{{ $user->avatar }}" alt="{{ $userName }}" />
                @else
                    <span>{{ $userInitial }}</span>
                @endif
                <div class="loginBoxMobile_avatar_status"></div>
            </div>
            <div class="loginBoxMobile_name maxLine_1">{{ $userName }}</div>
        </div>
        <div class="loginBoxMobile_modal" id="loginBoxMobileModal">
            {{-- Header --}}
            <div class="loginBoxMobile_modal_header">
                <div class="loginBoxMobile_modal_header_avatar">
                    @if(!empty($user->avatar))
                        <img src="{{ $user->avatar }}" alt="{{ $userName }}" />
                    @else
                        <span>{{ $userInitial }}</span>
                    @endif
                </div>
                <div class="loginBoxMobile_modal_header_info">
                    <div class="loginBoxMobile_modal_header_info_name">{{ $userName }}</div>
                    <div class="loginBoxMobile_modal_header_info_email maxLine_1">{{ $user->email ?? '' }}</div>
                </div>
                <div class="loginBoxMobile_modal_header_close" onClick="event.stopPropagation(); toggleMenuListMobile();">
                    <svg><use xlink:href="#icon_close"></use></svg>
                </div>
            </div>
            
            {{-- Quick Action - Đăng tin mới --}}
            <div class="loginBoxMobile_modal_action">
                <a href="{{ route('user.posts.create') }}" class="loginBoxMobile_modal_actionBtn">
                    <svg><use xlink:href="#icon_plus"></use></svg>
                    <span>{{ config('data_language_1.'.$language.'.create_new_post') ?? 'Đăng tin mới' }}</span>
                </a>
            </div>
            
            <div class="loginBoxMobile_modal_divider"></div>
            
            {{-- Menu Quản lý tài khoản --}}
            <div class="loginBoxMobile_modal_section">
                <div class="loginBoxMobile_modal_section_title">Quản lý</div>
                <div class="loginBoxMobile_modal_menu">
                    @foreach($accountMenuItems as $item)
                        <a href="{{ $item['url'] }}" class="loginBoxMobile_modal_item {{ $item['active'] ? 'loginBoxMobile_modal_item--active' : '' }}">
                            <div class="loginBoxMobile_modal_item_icon">
                                <svg><use xlink:href="#{{ $item['icon'] }}"></use></svg>
                            </div>
                            <div class="loginBoxMobile_modal_item_content">
                                <div class="loginBoxMobile_modal_item_text">{{ $item['label'] }}</div>
                                @if($item['badge'])
                                    <div class="loginBoxMobile_modal_item_badge">{{ $item['badge'] }}</div>
                                @endif
                            </div>
                            @if($item['active'])
                                <div class="loginBoxMobile_modal_item_indicator"></div>
                            @else
                                <svg class="loginBoxMobile_modal_item_arrow"><use xlink:href="#icon_chevronRight"></use></svg>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
            
            <div class="loginBoxMobile_modal_divider"></div>
            
            {{-- Menu Hỗ trợ & Dịch vụ --}}
            <div class="loginBoxMobile_modal_section">
                <div class="loginBoxMobile_modal_section_title">Hỗ trợ & Dịch vụ</div>
                <div class="loginBoxMobile_modal_menu">
                    @foreach($serviceMenuItems as $item)
                        <a href="{{ $item['url'] }}" class="loginBoxMobile_modal_item {{ !empty($item['highlight']) ? 'loginBoxMobile_modal_item--highlight' : '' }}" {{ !empty($item['external']) ? 'target="_blank"' : '' }}>
                            <div class="loginBoxMobile_modal_item_icon {{ !empty($item['highlight']) ? 'loginBoxMobile_modal_item_icon--highlight' : '' }}">
                                <svg><use xlink:href="#{{ $item['icon'] }}"></use></svg>
                            </div>
                            <div class="loginBoxMobile_modal_item_content">
                                <div class="loginBoxMobile_modal_item_text">{{ $item['label'] }}</div>
                                @if(!empty($item['tag']))
                                    <div class="loginBoxMobile_modal_item_tag">{{ $item['tag'] }}</div>
                                @endif
                            </div>
                            <svg class="loginBoxMobile_modal_item_arrow"><use xlink:href="#icon_chevronRight"></use></svg>
                        </a>
                    @endforeach
                </div>
            </div>
            
            <div class="loginBoxMobile_modal_divider"></div>
            
            {{-- Đăng xuất --}}
            <div class="loginBoxMobile_modal_menu">
                <a href="{{ route('admin.logout') }}" class="loginBoxMobile_modal_item loginBoxMobile_modal_item--danger">
                    <div class="loginBoxMobile_modal_item_icon">
                        <svg><use xlink:href="#icon_right_from_bracket"></use></svg>
                    </div>
                    <div class="loginBoxMobile_modal_item_text">{{ config('data_language_1.'.$language.'.logout') ?? 'Đăng xuất' }}</div>
                </a>
            </div>
        </div>
        <div class="loginBoxMobile_backdrop" id="loginBoxMobileBackdrop" onClick="event.stopPropagation(); toggleMenuListMobile();"></div>
    </div>
    <script type="text/javascript">
        function toggleMenuListMobile(){
            const modal = document.getElementById('loginBoxMobileModal');
            const backdrop = document.getElementById('loginBoxMobileBackdrop');
            const isOpen = modal.classList.contains('active');
            
            if(!isOpen){
                modal.classList.add('active');
                backdrop.classList.add('active');
                document.body.style.overflow = 'hidden';
            } else {
                modal.classList.remove('active');
                backdrop.classList.remove('active');
                document.body.style.overflow = '';
            }
        }
    </script>
@else 
    @php
        $loginByLanguage = config('data_language_1.'.$language.'.login') ?? 'Đăng nhập';
    @endphp
    <div onClick="toggleModalCustomerLoginForm('modalLoginFormCustomerBox');">
        <div class="headerBottom_item_icon">
            <svg><use xlink:href="#icon_sign_in_alt"></use></svg>
        </div>
        <div class="headerBottom_item_text"><div class="maxLine_1" style="width:100%;">{{ $loginByLanguage }}</div></div>
    </div>
@endif
