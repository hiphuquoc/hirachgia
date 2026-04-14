@php
    // Load headerTop items
    $headerTops = \App\Models\HeaderTop::getActiveForRoute($language ?? 'vi', request()->path());
    
    // Convert to collection if single item
    if ($headerTops && !($headerTops instanceof \Illuminate\Support\Collection)) {
        $headerTops = collect([$headerTops]);
    } elseif (!$headerTops) {
        $headerTops = collect([]);
    }
    
    // Items will be filtered in JS
@endphp

@if($headerTops->count() > 0)

<style>
/* Modern Premium Header Top UI */
#headerTop_container.modern-header-top {
    position: relative;
    z-index: 105;
    width: 100%;
    /* Vibrant modern gradient background using application primary colors */
    background: linear-gradient(90deg, #114299, #0c5ecf, #0077ff, #0c5ecf, #114299);
    background-size: 200% auto;
    animation: gradientFlow 6s ease-in-out infinite;
    color: #ffffff;
    font-family: 'Inter', sans-serif;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

@keyframes gradientFlow {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

#headerTop_container.modern-header-top .container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 46px;
    padding: 6px 15px;
    position: relative;
    max-width: 1400px;
    margin: 0 auto;
}

#headerTop_container.modern-header-top .headerTop_slider {
    width: 100%;
    position: relative;
    height: 30px;
    overflow: hidden;
    max-width: 900px;
    margin: 0 auto;
}

#headerTop_container.modern-header-top .headerTop_slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transform: translateY(15px);
    transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* Bouncy smooth transition */
    display: flex;
    justify-content: center;
    align-items: center;
    pointer-events: none;
}

#headerTop_container.modern-header-top .headerTop_slide.active {
    opacity: 1;
    transform: translateY(0);
    pointer-events: auto;
}

/* Badge styling */
#headerTop_container.modern-header-top .headerTop_badge {
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 30px;
    padding: 4px 12px;
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    margin-right: 15px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    animation: badgePulseModern 2.5s infinite;
}

#headerTop_container.modern-header-top .headerTop_badge_icon {
    width: 14px;
    height: 14px;
    color: #ffd700; /* Gold */
}

@keyframes badgePulseModern {
    0% { box-shadow: 0 0 0 0 rgba(255,255,255,0.4); }
    70% { box-shadow: 0 0 0 8px rgba(255,255,255,0); }
    100% { box-shadow: 0 0 0 0 rgba(255,255,255,0); }
}

#headerTop_container.modern-header-top .headerTop_message_text {
    font-weight: 500 !important;
    color: #ffffff !important;
    font-size: 0.95rem !important;
    text-shadow: 0 1px 2px rgba(0,0,0,0.2) !important;
}

#headerTop_container.modern-header-top .headerTop_message_text * {
    color: #ffffff !important;
}

#headerTop_container.modern-header-top .headerTop_message_text strong {
    color: #ffd700 !important;
    font-weight: 700 !important;
}

#headerTop_container.modern-header-top .headerTop_message_linkText {
    margin-left: 15px !important;
    font-weight: 700 !important;
    font-size: 0.85rem !important;
    color: #ffd700 !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    text-transform: uppercase !important;
    transition: all 0.3s !important;
    letter-spacing: 0.5px !important;
}

#headerTop_container.modern-header-top a.headerTop_message_link {
    display: flex !important;
    align-items: center !important;
    text-decoration: none !important;
    transition: transform 0.3s !important;
    cursor: pointer !important;
    color: #ffffff !important;
}
#headerTop_container.modern-header-top a.headerTop_message_link:hover {
    transform: translateY(-1px) !important;
    color: #ffffff !important;
    text-decoration: none !important;
}

#headerTop_container.modern-header-top a.headerTop_message_link:hover .headerTop_message_linkText {
    color: #ffffff;
    text-shadow: 0 0 8px rgba(255, 255, 255, 0.6);
}

/* Close feature */
#headerTop_container.modern-header-top .headerTop_close {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    width: 28px;
    height: 28px;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    color: #fff;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 10;
}

#headerTop_container.modern-header-top .headerTop_close:hover {
    background: rgba(255, 255, 255, 0.35);
    transform: translateY(-50%) rotate(90deg);
}

#headerTop_container.modern-header-top .headerTop_close svg {
    width: 14px;
    height: 14px;
}

/* Fix spacing for overlapping with custom slider if needed */
body.background #headerTop_container.modern-header-top {
    position: relative; 
    display: block !important; /* OVERRIDE UNCOMPILED CSS HIDDEN STATE */
}

/* Mobile Responsive Adjustments */
@media (max-width: 768px) {
    #headerTop_container.modern-header-top .container {
        padding-right: 40px; /* Room for close button */
        padding-left: 10px;
    }
    #headerTop_container.modern-header-top .headerTop_content,
    #headerTop_container.modern-header-top a.headerTop_message_link {
        display: flex !important;
        align-items: center !important;
        width: 100%;
        min-width: 0; /* Allow flex children to shrink */
    }
    #headerTop_container.modern-header-top .headerTop_message_text {
        font-size: 0.8rem;
        white-space: normal;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex: 1;
        min-width: 0;
        line-height: 1.3;
    }
    #headerTop_container.modern-header-top .headerTop_badge {
        padding: 3px 6px;
        margin-right: 6px;
        font-size: 0.65rem;
        flex-shrink: 0;
    }
    #headerTop_container.modern-header-top .headerTop_badge_text {
        display: none; /* Hide text, keep icon */
    }
    #headerTop_container.modern-header-top .headerTop_message_linkText {
        font-size: 0.7rem;
        margin-left: 6px;
        flex-shrink: 0;
        white-space: nowrap;
    }
}
</style>

<div class="headerTop modern-header-top" id="headerTop_container">
    <div class="container">
        <div class="headerTop_slider" id="headerTop_slider">
            @foreach($headerTops as $index => $headerTop)
            <div class="headerTop_slide {{ $index === 0 ? 'active' : '' }}" 
                 id="headerTop_{{ $headerTop->id }}" 
                 data-id="{{ $headerTop->id }}"
                 data-duration="{{ $headerTop->duration ?? 5000 }}">
                <div class="headerTop_content">
                    @if(!empty($headerTop->link))
                        <a href="{{ $headerTop->link }}" class="headerTop_message_link" data-header-top-link="true" title="{{ $headerTop->message }}">
                            @if(!empty($headerTop->badge_text))
                            <span class="headerTop_badge">
                                <svg class="headerTop_badge_icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="M13 10V3L4 14h7v7l9-11h-7z" style="fill:currentColor;"/>
                                </svg>
                                <span class="headerTop_badge_text">{{ $headerTop->badge_text }}</span>
                            </span>
                            @endif
                            <span class="headerTop_message_text">{!! $headerTop->message !!}</span>
                            @if(!empty($headerTop->link_text))
                                <span class="headerTop_message_linkText">{{ $headerTop->link_text }} &rarr;</span>
                            @endif
                        </a>
                    @else
                        @if(!empty($headerTop->badge_text))
                        <span class="headerTop_badge">
                            <svg class="headerTop_badge_icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="M13 10V3L4 14h7v7l9-11h-7z" style="fill:currentColor;"/>
                            </svg>
                            <span class="headerTop_badge_text">{{ $headerTop->badge_text }}</span>
                        </span>
                        @endif
                        <span class="headerTop_message_text">{!! $headerTop->message !!}</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        <!-- Close button -->
        <button type="button" class="headerTop_close" onclick="closeHeaderTop();" aria-label="Đóng thông báo">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6L6 18M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>

<script>
(function() {
    'use strict';
    
    const CONTAINER_ID = 'headerTop_container';
    const STORAGE_KEY = 'headerTopClosedTimestamp';
    const CLOSED_DURATION = 60 * 60 * 1000; // 1 giờ
    
    function shouldShowHeaderTop() {
        const closedTimestamp = localStorage.getItem(STORAGE_KEY);
        if (!closedTimestamp) return true;
        const elapsed = Date.now() - parseInt(closedTimestamp);
        return elapsed >= CLOSED_DURATION;
    }
    
    function closeHeaderTop() {
        const container = document.getElementById(CONTAINER_ID);
        if (container) {
            // Hiệu ứng mượt mà khi đóng
            container.style.transition = 'all 0.4s ease';
            container.style.opacity = '0';
            container.style.transform = 'translateY(-100%)';
            setTimeout(() => {
                container.style.display = 'none';
            }, 400);
            localStorage.setItem(STORAGE_KEY, Date.now().toString());
        }
    }
    
    window.closeHeaderTop = closeHeaderTop;
    
    // Always show during testing/development to let user see new headers
    // if (!shouldShowHeaderTop()) {
    //     const container = document.getElementById(CONTAINER_ID);
    //     if (container) container.style.display = 'none';
    //     return;
    // }
    
    let currentSlideIndex = 0;
    let slideInterval = null;
    const slider = document.getElementById('headerTop_slider');
    
    if (!slider) return;
    
    const slides = Array.from(slider.querySelectorAll('.headerTop_slide'));
    if (slides.length === 0) {
        document.getElementById(CONTAINER_ID).style.display = 'none';
        return;
    }
    
    function showSlide(index) {
        slides.forEach((slide, i) => {
            if (i === index) {
                slide.classList.add('active');
            } else {
                slide.classList.remove('active');
            }
        });
        currentSlideIndex = index;
    }
    
    function showNextSlide() {
        if (slides.length <= 1) return;
        const nextIndex = (currentSlideIndex + 1) % slides.length;
        showSlide(nextIndex);
        startSlider();
    }
    
    function startSlider() {
        if (slideInterval) clearInterval(slideInterval);
        if (slides.length <= 1) return;
        
        const activeSlide = slides[currentSlideIndex];
        if (!activeSlide) return;
        const duration = parseInt(activeSlide.dataset.duration) || 6000;
        
        slideInterval = setInterval(() => {
            showNextSlide();
        }, duration);
    }
    
    if (slides.length > 1) {
        showSlide(0);
        startSlider();
        
        const container = document.getElementById(CONTAINER_ID);
        if (container) {
            container.addEventListener('mouseenter', () => {
                if (slideInterval) clearInterval(slideInterval);
            });
            container.addEventListener('mouseleave', () => {
                startSlider();
            });
        }
    } else if (slides.length === 1) {
        slides[0].classList.add('active');
    }
})();
</script>
@endif
