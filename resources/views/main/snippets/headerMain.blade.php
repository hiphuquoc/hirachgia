<!-- START:: Menu Desktop -->
<header id="js_addClassWhenScrolledPast" class="headerMain">
    <div class="container">
        <!-- Logo -->
        <div class="headerMain_logo">
                    <a href="/" title="{{ config('data_language_1.'.$language.'.home') }}" class="logoMain">
                        <div class="logoMain_logo"></div>
                    </a>
        </div>

        <!-- Navigation Links - Desktop -->
        <nav class="headerMain_nav hide-990">
            <ul class="headerMain_menu">
                <!-- Về chúng tôi -->
                @if(!empty($infoPageAboutUs))      
                    @foreach($infoPageAboutUs->seos as $seo)
                        @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language)
                            @php
                                $title = $seo->infoSeo->title ?? null;
                            @endphp
                            <li class="headerMain_menu_item">
                                <a href="/{{ $seo->infoSeo->slug_full }}" title="{{ $title }}" class="headerMain_menu_link">
                                    <span>{{ $title }}</span>
                                </a>
                            </li>
                        @break
                        @endif
                    @endforeach
                @endif

                <!-- Khám phá -->
                <li class="headerMain_menu_item headerMain_menu_item--hasDropdown">
                    <div class="headerMain_menu_link">
                        <span>Khám phá</span>
                        <svg class="headerMain_menu_arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 9l6 6 6-6"/>
                        </svg>
                    </div>
                    <div class="headerMain_dropdown">
                        <div class="headerMain_dropdown_inner">
                            @if(!empty($categoryPlaces))
                                @foreach($categoryPlaces as $catPlace)
                                    @php
                                        $title = null;
                                        $slug = '#';
                                        $icon = $catPlace->icon ?? null;
                                        foreach($catPlace->seos as $s) {
                                            if(!empty($s->infoSeo->language) && $s->infoSeo->language == $language) {
                                                $title = $s->infoSeo->title;
                                                $slug = '/' . $s->infoSeo->slug_full;
                                                break;
                                            }
                                        }
                                    @endphp
                                    @if($title)
                                    <a href="{{ $slug }}" title="{{ $title }}" class="headerMain_dropdown_item">
                                        @if($icon)
                                        <span class="headerMain_dropdown_icon">
                                            <svg><use xlink:href="#{{ $icon }}"></use></svg>
                                        </span>
                                        @endif
                                        <span class="headerMain_dropdown_text">{{ $title }}</span>
                                    </a>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                </li>

                <!-- Dịch vụ -->
                <li class="headerMain_menu_item headerMain_menu_item--hasDropdown">
                    <div class="headerMain_menu_link">
                        <span>{{ config('data_language_1.'.$language.'.services') }}</span>
                        <svg class="headerMain_menu_arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 9l6 6 6-6"/>
                        </svg>
                    </div>
                    <div class="headerMain_dropdown headerMain_dropdown--services">
                        <div class="headerMain_dropdown_inner">
                            @foreach($categories as $category)
                                @foreach($category->seos as $seo)
                                    @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language)
                                        @php
                                            $categoryTitle = $seo->infoSeo->title ?? null;
                                            $sortedTags = $category->tags->sortByDesc(function ($tag) {
                                                return $tag->infoTag->seo->ordering ?? 0;
                                            });
                                        @endphp
                                        <div class="headerMain_dropdown_group">
                                            <div class="headerMain_dropdown_group_title">{{ $categoryTitle }}</div>
                                            <div class="headerMain_dropdown_group_items">
                                                @foreach($sortedTags as $tag)
                                                    @foreach($tag->infoTag->seos as $tagSeo)
                                                        @if(!empty($tagSeo->infoSeo->language)&&$tagSeo->infoSeo->language==$language)
                                                            @php
                                                                $tagTitle = $tagSeo->infoSeo->title ?? null;
                                                                $icon = $tag->infoTag->icon ?? null;
                                                            @endphp
                                                            <a href="/{{ $tagSeo->infoSeo->slug_full ?? '' }}" title="{{ $tagTitle }}" class="headerMain_dropdown_item">
                                                                @if($icon)
                                                                <span class="headerMain_dropdown_icon">
                                                                    <svg><use xlink:href="#{{ $icon }}"></use></svg>
                                                                </span>
                                                                @endif
                                                                <span class="headerMain_dropdown_text">{{ $tagTitle }}</span>
                                                            </a>
                                                            @break
                                                        @endif
                                                    @endforeach
                                                @endforeach
                                            </div>
                                        </div>
                                        @break
                                    @endif
                                @endforeach
                            @endforeach
                        </div>
                    </div>   
                </li>


                <!-- Danh bạ doanh nghiệp --> 
                @if(!empty($infoPageCompany))      
                    @foreach($infoPageCompany->seos as $seo)
                        @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language)
                            @php
                                $title = 'Doanh nghiệp';
                            @endphp
                            <li class="headerMain_menu_item">
                                <a href="/{{ $seo->infoSeo->slug_full }}" title="{{ $title }}" class="headerMain_menu_link">
                                    <span>{{ $title }}</span>
                                </a>
                            </li>
                        @break
                        @endif
                    @endforeach
                @endif

                <!-- Cảnh báo -->
                @if(!empty($infoPageReport))
                    @foreach($infoPageReport->seos as $seo)
                        @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language)
                            <li class="headerMain_menu_item">
                                <a href="/{{ $seo->infoSeo->slug_full }}" title="Cảnh báo" class="headerMain_menu_link">
                                    <span>Cảnh báo</span>
                                </a>
                            </li>
                            @break
                        @endif
                    @endforeach
                @endif

                <!-- Tin tức - Kiến thức -->
                @if(!empty($categoryBlogParent))
                    @foreach($categoryBlogParent->seos as $seo)
                        @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language)
                            @php
                                $title  = $seo->infoSeo->title ?? null;
                            @endphp
                            <li class="headerMain_menu_item headerMain_menu_item--hasDropdown">
                                <a href="/{{ $seo->infoSeo->slug_full }}" title="{{ $title }}" class="headerMain_menu_link">
                                    <span>{{ $title }}</span>
                                    <svg class="headerMain_menu_arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M6 9l6 6 6-6"/>
                                    </svg>
                                </a>
                                <div class="headerMain_dropdown">
                                    <div class="headerMain_dropdown_inner">
                                        @foreach($categoryBlogParent->childs as $categoryBlog)
                                            @foreach($categoryBlog->seos as $s)
                                                @if(!empty($s->infoSeo->language)&&$s->infoSeo->language==$language)
                                                    @php
                                                        $childTitle = $s->infoSeo->title ?? null;
                                                        $icon = $categoryBlog->icon ?? null;
                                                    @endphp
                                                    <a href="/{{ $s->infoSeo->slug_full ?? '' }}" title="{{ $childTitle }}" class="headerMain_dropdown_item">
                                                        @if($icon)
                                                        <span class="headerMain_dropdown_icon">
                                                            <svg><use xlink:href="#{{ $icon }}"></use></svg>
                                                        </span>
                                                        @endif
                                                        <span class="headerMain_dropdown_text">{{ $childTitle }}</span>
                                                    </a>
                                                    @break
                                                @endif
                                            @endforeach
                                        @endforeach
                                    </div>
                                </div>
                            </li>
                            @break
                        @endif
                    @endforeach
                @endif
            </ul>
        </nav>

        <!-- Actions -->
        <div class="headerMain_actions">
            <!-- Login Box Container (Removed as requested) -->
            <!-- <div id="js_checkLoginAndSetShow_button" class="headerMain_actionItem headerMain_actionItem--login"></div> -->
            
            <!-- Create Post Button - Desktop -->
            <a href="{{ route('user.posts.create') }}" class="buttonCreatePost hide-990" style="color: #ffffff !important; background: var(--hr-primary, #0c5ecf) !important;" onclick="handleCreatePostClick(event); return false;" title="{{ config('data_language_1.'.$language.'.create_post') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #ffffff !important;">
                    <path d="M12 5v14m-7-7h14"/>
                </svg>
                <span class="buttonCreatePost_text" style="color: #ffffff !important;">Đăng</span>
            </a>

            <!-- Mobile Actions Group -->
            <div class="headerMain_mobileActions show-990">
                <!-- Login Box đã được load vào desktop container, CSS sẽ xử lý hiển thị trên mobile -->
                
                <!-- Menu Toggle -->
                <button type="button" class="headerMain_menuToggle" onclick="openCloseElemt('nav-mobile');" aria-label="Menu">
                    <span class="headerMain_menuToggle_bar"></span>
                    <span class="headerMain_menuToggle_bar"></span>
                    <span class="headerMain_menuToggle_bar"></span>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- START:: Menu Mobile -->
<div id="nav-mobile" class="mobileNav">
    <div class="mobileNav_overlay" onclick="openCloseElemt('nav-mobile');"></div>
    <div class="mobileNav_drawer">
        <!-- Header -->
        <div class="mobileNav_header">
            <a href="/" title="{{ config('data_language_1.'.$language.'.home') }}" class="mobileNav_logo">
                <div class="logoMain_logo"></div>
            </a>
            <button type="button" class="mobileNav_close" onclick="openCloseElemt('nav-mobile');" aria-label="Đóng">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="mobileNav_content customScrollBar-y">
            <ul class="mobileNav_menu">
                <!-- Trang chủ -->
                <li class="mobileNav_item">
                    <a href="/" class="mobileNav_link" onclick="openCloseElemt('nav-mobile');">
                        <span class="mobileNav_icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </span>
                        <span class="mobileNav_text">{{ config('data_language_1.'.$language.'.home') }}</span>
                    </a>
                </li>

                <!-- Về chúng tôi -->
                @if(!empty($infoPageAboutUs))      
                    @foreach($infoPageAboutUs->seos as $seo)
                        @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language)
                            @php
                                $title = $seo->infoSeo->title ?? null;
                            @endphp
                            <li class="mobileNav_item">
                                <a href="/{{ $seo->infoSeo->slug_full }}" class="mobileNav_link" onclick="openCloseElemt('nav-mobile');">
                                    <span class="mobileNav_icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </span>
                                    <span class="mobileNav_text">{{ $title }}</span>
                                </a>
                            </li>
                        @break
                        @endif
                    @endforeach
                @endif

                <!-- Khám phá -->
                <li class="mobileNav_item mobileNav_item--hasSubmenu">
                    <div class="mobileNav_link" onclick="toggleMobileSubmenu(this);">
                        <span class="mobileNav_icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <span class="mobileNav_text">Khám phá</span>
                        <span class="mobileNav_toggle">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 5v14m-7-7h14"/>
                            </svg>
                        </span>
                    </div>
                    <ul class="mobileNav_submenu">
                        @if(!empty($categoryPlaces))
                            @foreach($categoryPlaces as $catPlace)
                                @php
                                    $title = null;
                                    $slug = '#';
                                    foreach($catPlace->seos as $s) {
                                        if(!empty($s->infoSeo->language) && $s->infoSeo->language == $language) {
                                            $title = $s->infoSeo->title;
                                            $slug = '/' . $s->infoSeo->slug_full;
                                            break;
                                        }
                                    }
                                @endphp
                                @if($title)
                                <li>
                                    <a href="{{ $slug }}" onclick="openCloseElemt('nav-mobile');">
                                        {{ $title }}
                                    </a>
                                </li>
                                @endif
                            @endforeach
                        @endif
                    </ul>
                </li>

                <!-- Dịch vụ -->
                <li class="mobileNav_item mobileNav_item--hasSubmenu">
                    <div class="mobileNav_link" onclick="toggleMobileSubmenu(this);">
                        <span class="mobileNav_icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                        </span>
                        <span class="mobileNav_text">{{ config('data_language_1.'.$language.'.services') }}</span>
                        <span class="mobileNav_toggle">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 5v14m-7-7h14"/>
                            </svg>
                        </span>
                    </div>
                    <ul class="mobileNav_submenu">
                        @foreach($categories as $category)
                            @php
                                $sortedTags = $category->tags->sortByDesc(function ($tag) {
                                    return $tag->infoTag->seo->ordering ?? 0;
                                });
                            @endphp
                            @foreach($sortedTags as $tag)
                                @foreach($tag->infoTag->seos as $seo)
                                    @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language)
                                        @php
                                            $title = $seo->infoSeo->title ?? null;
                                        @endphp
                                        <li>
                                            <a href="/{{ $seo->infoSeo->slug_full ?? null }}" onclick="openCloseElemt('nav-mobile');">
                                                {{ $title }}
                                            </a>
                                        </li>
                                        @break
                                    @endif
                                @endforeach
                            @endforeach
                        @endforeach
                    </ul>
                </li>


                <!-- Danh bạ doanh nghiệp -->
                @if(!empty($infoPageCompany))      
                    @foreach($infoPageCompany->seos as $seo)
                        @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language)
                            @php
                                $title = 'Doanh nghiệp';
                            @endphp
                            <li class="mobileNav_item">
                                <a href="/{{ $seo->infoSeo->slug_full }}" class="mobileNav_link" onclick="openCloseElemt('nav-mobile');">
                                    <span class="mobileNav_icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                    </span>
                                    <span class="mobileNav_text">{{ $title }}</span>
                                </a>
                            </li>
                        @break
                        @endif
                    @endforeach
                @endif

                <!-- Cảnh báo -->
                @if(!empty($infoPageReport))
                    @foreach($infoPageReport->seos as $seo)
                        @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language)
                            <li class="mobileNav_item">
                                <a href="/{{ $seo->infoSeo->slug_full }}" class="mobileNav_link" onclick="openCloseElemt('nav-mobile');">
                                    <span class="mobileNav_icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                    </span>
                                    <span class="mobileNav_text">Cảnh báo</span>
                                </a>
                            </li>
                            @break
                        @endif
                    @endforeach
                @endif

                <!-- Tin tức - Kiến thức -->
                @if(!empty($categoryBlogParent))
                    @foreach($categoryBlogParent->seos as $seo)
                        @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language)
                            @php
                                $title  = $seo->infoSeo->title ?? null;
                            @endphp
                            <li class="mobileNav_item mobileNav_item--hasSubmenu">
                                <div class="mobileNav_link" onclick="toggleMobileSubmenu(this);">
                                    <span class="mobileNav_icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                        </svg>
                                    </span>
                                    <span class="mobileNav_text">{{ $title }}</span>
                                    <span class="mobileNav_toggle">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M12 5v14m-7-7h14"/>
                                        </svg>
                                    </span>
                                </div>
                                <ul class="mobileNav_submenu">
                                    @foreach($categoryBlogParent->childs as $categoryBlog)
                                        @foreach($categoryBlog->seos as $s)
                                            @if(!empty($s->infoSeo->language)&&$s->infoSeo->language==$language)
                                                @php
                                                    $childTitle = $s->infoSeo->title ?? null;
                                                @endphp
                                                <li>
                                                    <a href="/{{ $s->infoSeo->slug_full ?? '' }}" onclick="openCloseElemt('nav-mobile');">
                                                        {{ $childTitle }}
                                                    </a>
                                                </li>
                                                @break 
                                            @endif
                                        @endforeach
                                    @endforeach
                                </ul>
                            </li>
                            @break
                        @endif
                    @endforeach
                @endif
            </ul>
        </nav>

        <!-- Actions CTA -->
        <div class="mobileNav_cta">
            <!-- Login Container - (Removed as requested) -->
            <div class="mobileNav_login" style="display: none !important;">
                <!-- <div id="js_checkLoginAndSetShow_button_mobile" class="mobileNav_loginContainer"></div> -->
            </div>
            
            <!-- Create Post Button -->
            <a href="{{ route('user.posts.create') }}" class="mobileNav_createBtn" style="color: #ffffff !important;" onclick="handleCreatePostClick(event); openCloseElemt('nav-mobile'); return false;" title="{{ config('data_language_1.'.$language.'.create_post') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="color: #ffffff !important;">
                    <path d="M12 5v14m-7-7h14"/>
                </svg>
                <span style="color: #ffffff !important;">Đăng</span>
            </a>
        </div>
    </div>
</div>

<script>
function toggleMobileSubmenu(element) {
    const parent = element.closest('.mobileNav_item--hasSubmenu');
    const submenu = parent.querySelector('.mobileNav_submenu');
    const toggle = element.querySelector('.mobileNav_toggle svg');
    
    if (submenu.classList.contains('mobileNav_submenu--open')) {
        submenu.classList.remove('mobileNav_submenu--open');
        toggle.innerHTML = '<path d="M12 5v14m-7-7h14"/>';
    } else {
        submenu.classList.add('mobileNav_submenu--open');
        toggle.innerHTML = '<path d="M18 12H6"/>';
    }
}
</script>

@push('cssFirstView')
<style>
/* ==========================================================
   HEADER MAIN UX/UI ENHANCEMENTS & OVERRIDES
   ========================================================== */
/* Header Default (Transparent over Slider/Dark BG) */
.headerMain:not(.fixed) {
    background: transparent !important;
    border-bottom: 1px solid rgba(255,255,255,0.1) !important;
}

/* Header Text Links overriding any black globals */
.headerMain:not(.fixed) .headerMain_menu_link span {
    color: #ffffff !important;
    text-shadow: 0 1px 3px rgba(0,0,0,0.4) !important;
    transition: all 0.3s;
}
.headerMain:not(.fixed) .headerMain_menu_link:hover span {
    color: var(--hr-primary, #0c5ecf) !important;
}

/* Header Fixed (Scrolled down) - Glassmorphism */
.headerMain.fixed {
    background: rgba(255, 255, 255, 0.95) !important;
    backdrop-filter: blur(10px) !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08) !important;
}
.headerMain.fixed .headerMain_menu_link span {
    color: #1a1a1a !important; /* Dark text on white BG */
}
.headerMain.fixed .headerMain_menu_link:hover span {
    color: var(--hr-primary, #0c5ecf) !important;
}

/* ==========================================================
   FIX "CHỮ ĐEN TRÊN NỀN TỐI" CHO CÁC BUTTONS 
   ========================================================== */
/* Nút Đăng Tin (Create Post Button) */
.headerMain .buttonCreatePost {
    background: linear-gradient(135deg, var(--hr-primary, #0c5ecf) 0%, #1565C0 100%) !important;
    color: #ffffff !important; 
    border: none !important;
    box-shadow: 0 4px 15px rgba(12, 94, 207, 0.3) !important;
    border-radius: 50px !important;
    padding: 0.6rem 1.4rem !important;
    height: auto !important;
}
.headerMain .buttonCreatePost .buttonCreatePost_text,
.headerMain .buttonCreatePost svg {
    color: #ffffff !important; /* Force white text */
}
.headerMain .buttonCreatePost:hover {
    background: linear-gradient(135deg, #1565C0 0%, #0D47A1 100%) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(12, 94, 207, 0.4) !important;
}

/* Nút Đăng Nhập / Profile (Ajax Loaded Boxes) */
.headerMain:not(.fixed) #js_checkLoginAndSetShow_button * {
    color: #ffffff !important;
}
.headerMain:not(.fixed) .loginBoxMobile_name {
    color: #ffffff !important;
    text-shadow: 0 1px 3px rgba(0,0,0,0.5) !important;
}

/* Nút Hamburger (Mobile Menu Toggle) */
.headerMain:not(.fixed) .headerMain_menuToggle_bar {
    background-color: #ffffff !important;
    box-shadow: 0 1px 2px rgba(0,0,0,0.3) !important;
}
.headerMain.fixed .headerMain_menuToggle_bar {
    background-color: #1a1a1a !important;
}

/* Mobile Actions Create Post Override */
.mobileNav_createBtn {
    background: linear-gradient(135deg, var(--hr-primary, #0c5ecf) 0%, #1565C0 100%) !important;
    color: #ffffff !important;
    border-radius: 50px !important;
}
.mobileNav_createBtn span,
.mobileNav_createBtn svg {
    color: #ffffff !important;
}
</style>
@endpush
