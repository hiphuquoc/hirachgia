@if(!empty($user))
    @php
        $userName = $user->name ?? 'User';
        $userInitial = mb_strtoupper(mb_substr($userName, 0, 1));
        $menuSections = \App\Helpers\UserMenuHelper::getMenuSections();
    @endphp
    <div class="loginBox loginBox--loggedIn">
        <div class="loginBox_trigger">
            <div class="loginBox_avatar">
                @if(!empty($user->avatar))
                    <img src="{{ $user->avatar }}" alt="{{ $userName }}" />
                @else
                    <span>{{ $userInitial }}</span>
                @endif
                <div class="loginBox_avatar_status"></div>
            </div>
            <div class="loginBox_info">
                <div class="loginBox_info_name maxLine_1">{{ $userName }}</div>
            </div>
            <svg class="loginBox_chevron"><use xlink:href="#icon_chevronDown"></use></svg>
        </div>
        <div class="loginBox_dropdown">
            {{-- Header với thông tin user --}}
            <a href="{{ route('user.dashboard.index') }}" class="loginBox_dropdown_header">
                <div class="loginBox_dropdown_header_avatar">
                    @if(!empty($user->avatar))
                        <img src="{{ $user->avatar }}" alt="{{ $userName }}" />
                    @else
                        <span>{{ $userInitial }}</span>
                    @endif
                </div>
                <div class="loginBox_dropdown_header_info">
                    <div class="loginBox_dropdown_header_info_name">{{ $userName }}</div>
                    <div class="loginBox_dropdown_header_info_email maxLine_1">{{ $user->email ?? '' }}</div>
                </div>
                <!-- <svg class="loginBox_dropdown_header_arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 18l6-6-6-6"/>
                </svg> -->
            </a>
            
            {{-- Nút đóng dropdown --}}
            <button type="button" class="loginBox_dropdown_header_close" onclick="closeLoginBoxDropdown(this, event);" aria-label="Đóng menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>
            
            {{-- Quick Action - Đăng tin mới --}}
            <div class="loginBox_dropdown_action">
                @include('user.components.action-button', [
                    'url' => route('user.posts.create'),
                    'text' => config('data_language_1.'.$language.'.create_new_post') ?? 'Đăng tin mới',
                    'icon' => '<path d="M12 4.5v15m7.5-7.5h-15"/>',
                    'type' => 'link',
                    'variant' => 'primary',
                    'size' => 'md',
                    'class' => 'loginBox_dropdown_actionBtn'
                ])
            </div>
            
            <!-- <div class="loginBox_dropdown_divider"></div> -->
            
            {{-- Scrollable Content Wrapper --}}
            <div class="loginBox_dropdown_content">
                @foreach($menuSections as $sectionKey => $section)
                    @php
                        $menuItems = \App\Helpers\UserMenuHelper::getMenuItems($sectionKey);
                        // Lọc các items không hiển thị trong dropdown
                        $menuItems = array_filter($menuItems, function($item) {
                            return $item['show_in_dropdown'] !== false;
                        });
                    @endphp
                    
                    @if(!empty($menuItems))
                        <div class="loginBox_dropdown_section">
                            <div class="loginBox_dropdown_section_title">{{ $section['title'] }}</div>
                            <div class="loginBox_dropdown_menu">
                                @foreach($menuItems as $item)
                                    <a href="{{ $item['url'] }}" 
                                       class="loginBox_dropdown_item {{ $item['active'] ? 'loginBox_dropdown_item--active' : '' }} {{ $item['highlight'] ? 'loginBox_dropdown_item--highlight' : '' }}" 
                                       {{ $item['external'] ? 'target="_blank"' : '' }}>
                                        <div class="loginBox_dropdown_item_icon {{ $item['highlight'] ? 'loginBox_dropdown_item_icon--highlight' : '' }}">
                                            @if($item['icon'])
                                                <svg><use xlink:href="#{{ $item['icon'] }}"></use></svg>
                                            @elseif($item['svg'])
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    {!! $item['svg'] !!}
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="loginBox_dropdown_item_content">
                                            <div class="loginBox_dropdown_item_text">{{ $item['label'] }}</div>
                                            @if($item['badge'])
                                                <div class="loginBox_dropdown_item_badge">{{ $item['badge'] }}</div>
                                            @endif
                                            @if(isset($item['balance']))
                                                <div class="loginBox_dropdown_item_balance">{{ $item['balance'] }}</div>
                                            @endif
                                            @if($item['tag'])
                                                <div class="loginBox_dropdown_item_tag">{{ $item['tag'] }}</div>
                                            @endif
                                        </div>
                                        @if($item['active'])
                                            <div class="loginBox_dropdown_item_indicator"></div>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
            
            <div class="loginBox_dropdown_divider"></div>
            
            {{-- Đăng xuất --}}
            <div class="loginBox_dropdown_menu loginBox_dropdown_menu--footer">
                <a href="{{ route('admin.logout') }}" class="loginBox_dropdown_item loginBox_dropdown_item--danger">
                    <div class="loginBox_dropdown_item_icon">
                        <svg><use xlink:href="#icon_right_from_bracket"></use></svg>
                    </div>
                    <div class="loginBox_dropdown_item_text">{{ config('data_language_1.'.$language.'.logout') ?? 'Đăng xuất' }}</div>
                </a>
            </div>
        </div>
        <div class="loginBox_backdrop"></div>
    </div>
@else 
    <div class="loginBox" onClick="toggleModalCustomerLoginForm('modalLoginFormCustomerBox');" title="{{ config('data_language_1.'.$language.'.login') ?? 'Đăng nhập' }}">
        <svg><use xlink:href="#icon_sign_in_alt"></use></svg>
    </div>
@endif
