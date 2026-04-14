<!-- BEGIN: Google Analytics -->
@if(config('app.env')=='production')
    <script defer>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
    
        function loadGoogleAnalytics() {
            try {
            var script = document.createElement('script');
            script.src = 'https://www.googletagmanager.com/gtag/js?id={{ config('app.google_analytics_id') }}';
                script.onerror = function() {
                    if (typeof console !== 'undefined' && console.warn) {
                        console.warn('Failed to load Google Analytics script');
                    }
                };
            document.head.appendChild(script);
    
            gtag('js', new Date());
            gtag('config', '{{ config('app.google_analytics_id') }}');
            } catch (error) {
                if (typeof console !== 'undefined' && console.warn) {
                    console.warn('Error loading Google Analytics:', error);
                }
            }
        }
    
        window.addEventListener('scroll', loadGoogleAnalytics, { once: true });
    </script>
@endif
<!-- END: Google Analytics -->

<!-- BEGIN: Jquery -->
<script defer src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<!-- END: Jquery -->
<script defer type="text/javascript">

    document.addEventListener('DOMContentLoaded', function() {
        /* check để xem có cookie csrf chưa (do lần đầu truy cập trang không có lỗi google login) */
        // checkToSetCsrfFirstTime();
        
        /* lazyload ảnh lần đầu */
        lazyload();
        /* lazyload ảnh khi scroll */
        $(window).on('scroll', function() {
            lazyload();
        });

        // /* hiệu ứng */
        // $('.effectFadeIn').each(function(){
        //     $(this).css('opacity', 0);
        // });

        // buildTocContentMain('js_articleBox');

        // $('img').each(function() {
        //     if (!$(this).attr('alt') || !$(this).attr('title')) {
        //         console.log(this);
        //     }
        // });

        /* check login để hiện thị button */
        checkLoginAndSetShow();

        /* thông tin khách hàng */
        settingTimezoneVisitor();

        // scroll fixed menu
        addClassWhenScrolledPast('js_addClassWhenScrolledPast', 'fixed');
        
        /* Kiểm tra nếu modal đã có sẵn trong DOM (cached HTML) - khởi tạo Google Sign-In sớm */
        const existingModal = document.getElementById('modalLoginFormCustomerBox');
        if (existingModal) {
            // Modal đã có sẵn, đảm bảo Google Sign-In sẵn sàng
            setTimeout(function() {
                ensureGoogleSignInReady();
            }, 500);
        }

    });

    function settingTimezoneVisitor(){
        // Lấy múi giờ từ thiết bị người dùng
        const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone;
        const url = new URL('{{ route("main.settingTimezoneVisitor") }}');
        url.searchParams.append('timezone', timezone);
        // Gửi múi giờ đến server qua GET request
        fetch(url, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}' // CSRF token nếu cần cho GET
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status);
            }
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Response is not JSON');
            }
            return response.json();
        })
        .then(data => {
            // Kiểm tra data có hợp lệ không
            if (data && typeof data === 'object' && data.flag !== undefined) {
            localStorage.setItem('timezone_set', data.flag);
            }
        })
        .catch(error => {
            console.error('Error setting timezone:', error);
            // Không throw lại để tránh uncaught promise rejection
        });
    }
    
    function lazyload(){
        /* đối với ảnh */
        $('img.lazyload').each(function() {
            if (!$(this).hasClass('loaded')) {
                var distance = $(window).scrollTop() - $(this).offset().top + 900;
                if (distance > 0) {
                    $(this).attr('src', $(this).attr('data-src'));
                    $(this).addClass('loaded').removeClass('loading_1');
                }
            }
        });
        /* đối với div dùng background */
        $('div.lazyload').each(function() {
            if (!$(this).hasClass('loaded')) {
                var distance = $(window).scrollTop() - $(this).offset().top + 900;
                if (distance > 0) {
                    $(this).css({
                        background  : 'url("'+$(this).attr('data-src')+'") no-repeat center center / cover'
                    });
                    $(this).addClass('loaded');
                }
            }
        });
    }

    function openCloseElemt(idElemt){
        let element = $('#' + idElemt);
        let isOpen = element.hasClass('show');
        
        if(!isOpen){
            // Mở menu
            element.css('display', 'block');
            // Force reflow để animation hoạt động
            element[0].offsetHeight;
            element.addClass('show');
            $('body').css('overflow', 'hidden');
            // Add class for menu toggle animation
            if(idElemt === 'nav-mobile') {
                $('.headerMain').addClass('menu-open');
            }
        } else {
            // Đóng menu
            element.removeClass('show');
            $('body').css('overflow', 'unset');
            // Remove class for menu toggle animation
            if(idElemt === 'nav-mobile') {
                $('.headerMain').removeClass('menu-open');
            }
            // Delay hiding to allow animation
            setTimeout(() => {
                if(!element.hasClass('show')) {
                    element.css('display', 'none');
                }
            }, 350);
        }
    }
    
    /* Go to top */
    mybutton 					    = document.getElementById("smoothScrollToTop");
    mybutton.style.display 	        = "none";
    window.onscroll                 = function() {scrollFunction()};
    function scrollFunction() {
        if (document.body.scrollTop > 500 || document.documentElement.scrollTop > 500) {
            mybutton.style.display 	= "flex";
        } else {
            mybutton.style.display 	= "none";
        }
    }
    function smoothScrollToTop() {
        // const currentScroll = document.documentElement.scrollTop;
        // if (currentScroll > 0) {
        //     window.requestAnimationFrame(smoothScrollToTop);
        //     window.scrollTo(0, currentScroll - currentScroll / 8);
        // }
        document.documentElement.scrollTop          = 0;
    }
    /* link to a href #id smooth */
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault(); // Ngăn chặn hành vi mặc định

            let targetId = this.getAttribute('href').substring(1); // Lấy ID từ href
            let targetElement = document.getElementById(targetId);

            if (targetElement) {
                let headerOffset = 80; // Điều chỉnh khoảng cách mong muốn
                let elementPosition = targetElement.getBoundingClientRect().top + window.scrollY;
                let offsetPosition = elementPosition - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: "smooth" // Cuộn mượt
                });
            }
        });
    });
    /* toggle menu mobile */
    function toggleMenuMobile(idElement){
        const element   = $('#'+idElement);
        const displayE  = element.css('display');
        if(displayE=='none'){
            /* hiển thị */
            element.css('display', 'flex');
            $('body').css('overflow', 'hidden');
            $('#js_blurBackground').addClass('blurBackground');
            $('.menuTopBackground').addClass('blurBackground');
            $('.backgroundBlurMobileMenu').css('display', 'block');
        }else {
            element.css('display', 'none');
            $('body').css('overflow', 'unset');
            $('#js_blurBackground').removeClass('blurBackground');
            $('.menuTopBackground').removeClass('blurBackground');
            $('.backgroundBlurMobileMenu').css('display', 'none');
        }
    }
    /* thay đổi option của product phần hiển thị ngoài */
    function changeOption(idShow){
        const elemtShow     = $('#'+idShow);
        const parent        = elemtShow.parent();
        /* ẩn tất cả phần tử con */
        parent.children().each(function(){
            $(this).removeClass('show').addClass('hide');
        })
        /* bật lại phần tử được chọn */
        elemtShow.removeClass('hide').addClass('show');
        /* lazy load cho ảnh trong phần tử */
        elemtShow.find('img.lazyloadAfter').each(function(){
            $(this).addClass('lazyload');
            lazyload();
        })
    }
    /* hiện thông báo cho sản phẩm vào giỏ hàng thành công */
    function openCloseModal(idModal, action = null){
        const elementModal  = $('#'+idModal);
        const flag          = elementModal.css('display');
        /* tooggle */
        if(action==null){
            if(flag=='none'){
                elementModal.css('display', 'flex');
                $('body').css('overflow', 'hidden');
            }else {
                elementModal.css('display', 'none');
                $('body').css('overflow', 'unset');
            }
        }
        /* đóng */
        if(action=='close'){
            elementModal.css('display', 'none');
            $('body').css('overflow', 'unset');
        }
        /* mở */
        if(action=='open'){
            elementModal.css('display', 'flex');
            $('body').css('overflow', 'hidden');
        }
    }
    /* add loading icon */
    function loadLoading(action = 'show') {
        if(action == 'show'){
            $('.loadingBox').addClass('show');
        }else if(action == 'hide'){
            $('.loadingBox').removeClass('show');
        }else {
            $('.loadingBox').toggleClass('show');
        }
    }
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    /* toc content */
    function buildTocContentMain(idElement){
        fixedTocContentIcon();
        setHeightTocFixed();

        $(window).resize(function() {
            fixedTocContentIcon();
            setHeightTocFixed();
        });

        $('.tocFixedIcon, .tocContentMain.tocFixed .tocContentMain_close').click(function(){
            let elementMenu = $('.tocContentMain.tocFixed');
            let displayMenu = elementMenu.css('display');
            if(displayMenu=='none'){
                elementMenu.css('display', 'block');
            }else {
                elementMenu.css('display', 'none');
            }
            // fixedTocContentIcon();
        });

        $('.tocContentMain_title, .tocContentMain_close').click(function(){
            let elemtMenu   = $('.tocContentMain .tocContentMain_list');
            let displayMenu = elemtMenu.css('display');
            if(displayMenu=='none'){
                elemtMenu.css('display', 'block');
                $('.tocContentMain_close').removeClass('hidden');
            }else {
                elemtMenu.css('display', 'none');
                $('.tocContentMain_close').addClass('hidden');
            }
        });

        function fixedTocContentIcon(){
            /* thiết lập vị trí nút nhấn */
            const elemtBox = $('#js_buildTocContentMain_element');
            const isRTL = $('html').attr('dir') == 'rtl';
            const positionBox = isRTL 
                ? $(window).width() - elemtBox.offset().left - elemtBox.outerWidth() 
                : elemtBox.offset().left;

            if (isRTL) {
                $('.tocFixedIcon').css('right', parseInt(positionBox - 50));
            } else {
                $('.tocFixedIcon').css('left', parseInt(positionBox - 50));
            }
        }

        function setHeightTocFixed(){
            let heightToc   = parseInt($(window).height() - 210);
            $('.tocContentMain.tocFixed .tocContentMain_list').css({
                'height' : heightToc+'px',
                'max-height'    : 'unset',
            });
        }

        let element         = $('#tocContentMain');
        if(element.length>0){
            let boxContent      = $('#'+idElement);
            let heightB         = boxContent.outerHeight();
            window.addEventListener('scroll', function() {
                let positionB       = boxContent.offset().top;
                let heightFooter    = $('.copyright').outerHeight();
                let positionE   = element.offset().top;
                let heightE     = element.outerHeight();
                let scrollNow   = $(document).scrollTop();
                let minScroll   = parseInt(heightE + positionE);
                let maxScroll   = parseInt(heightB + positionB - heightFooter);
                if(scrollNow > minScroll && scrollNow < maxScroll){ 
                    $('.tocFixedIcon').css('display', 'block');
                    /* thiết lập chiều ngang của box fixed */ 
                    const width = $('.layoutHeaderSide_header').outerWidth();
                    $('.tocFixed').css('width', width);
                }else {
                    $('.tocFixedIcon').css('display', 'none');
                }
            });
        }
    }
    /* validate form khi nhập */
    function validateWhenType(elementInput, type = 'empty'){
        const idElement         = $(elementInput).attr('id');
        const parent            = $(document).find('[for*="'+idElement+'"]').parent();
        /* validate empty */
        if(type=='empty'){
            const valueElement  = $.trim($(elementInput).val());
            if(valueElement!=''&&valueElement!='0'){
                parent.removeClass('validateErrorEmpty');
                parent.addClass('validateSuccess');
            }else {
                parent.removeClass('validateSuccess');
                parent.addClass('validateErrorEmpty');
            }
        }
        /* validate phone */ 
        if(type=='phone'){
            const valueElement = $.trim($(elementInput).val());
            if(valueElement.length>=10&&/^\d+$/.test(valueElement)){
                parent.removeClass('validateErrorPhone');
                parent.addClass('validateSuccess');
            }else {
                parent.removeClass('validateSuccess');
                parent.addClass('validateErrorPhone');
            }
        }
        /* validate email */ 
        if(type=='email'){
            const valueElement = $.trim($(elementInput).val());
            /* check empty (nếu required) */
            if($(elementInput).prop('required')){
                if(valueElement==''){
                    parent.removeClass('validateSuccess');
                    parent.removeClass('validateErrorEmail');
                    parent.addClass('validateErrorEmpty');
                    return false;
                }
                /* check email hợp lệ */
                if(/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(valueElement)){
                    parent.removeClass('validateErrorEmail');
                    parent.removeClass('validateErrorEmpty');
                    parent.addClass('validateSuccess');
                }else {
                    parent.removeClass('validateSuccess');
                    parent.removeClass('validateErrorEmpty');
                    parent.addClass('validateErrorEmail');
                }
            }else {
                /* check email hợp lệ */
                if(valueElement!=''){ /* khi nào người dùng nhập -> có giá trị mới tiến hành validate */
                    if(/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(valueElement)){
                        parent.removeClass('validateErrorEmail');
                        parent.removeClass('validateErrorEmpty');
                        parent.addClass('validateSuccess');
                    }else {
                        parent.removeClass('validateSuccess');
                        parent.removeClass('validateErrorEmpty');
                        parent.addClass('validateErrorEmail');
                    }
                }
            }
        }
    }
    /* load quận/huyện */
    function loadDistrictByIdProvince(elementProvince, idWrite){
        const valueProvince = $(elementProvince).val();
        fetch('/loadDistrictByIdProvince?province_info_id='+valueProvince, {
            method  : 'GET',
            mode    : 'cors',
        })
        .then(response => {
            if (!response.ok){
                throw new Error('Network response was not ok: ' + response.status);
            }
            return response.text(); // Dùng text() thay vì json() vì response là HTML
        })
        .then(html => {
            if (html && $('#'+idWrite).length) {
                $('#'+idWrite).html(html);
            }
        })
        .catch(error => {
            console.error("loadDistrictByIdProvince failed:", error);
            // Không throw lại để tránh uncaught promise rejection
        });
    }
    /* validate form */
    function validateForm(idForm){
        let error       = [];
        /* input required không được bỏ trống */
        $('#'+idForm).find('input[required]').each(function(){
            /* đưa vào mảng */
            if($(this).val()==''){
                error.push($(this).attr('name'));
            }
        })
        /* select */
        $('#'+idForm).find('select[required]').each(function(){
            if($(this).val()==0) error.push($(this).attr('name'));
        })
        return error;
    }
    // /* check csrf first time */
    // function checkToSetCsrfFirstTime(){
    //     /* dùng cho trường hợp người dùng vào trang lần đầu chưa có cookie CSRF */
    //     const flag = '{{ $_COOKIE["XSRF-TOKEN"] ?? "" }}';
    //     if(flag==''){
    //         $.ajax({
    //             url: '{{ route("main.setCsrfFirstTime") }}',
    //             dataType: 'json',
    //             type: 'get',
    //             success: function(response) {
    //                 if(response==true) location.reload();
    //             }
    //         });
    //     }
    // }
    /* check đăng nhập */
    let modalContentLoaded = false;
    let isUserLoggedIn = false; /* Lưu trạng thái đăng nhập */
    
    function checkLoginAndSetShow(){
        let dataForm = {};
        dataForm.language = $('#language').val();
        const queryString = new URLSearchParams(dataForm).toString();
        fetch('/checkLoginAndSetShow?' + queryString, {
            method  : 'GET',
            mode    : 'cors',
            cache: 'no-cache', // Tránh cache response
            headers: {
                'Cache-Control': 'no-cache',
                'Pragma': 'no-cache'
            }
        })
        .then(response => {
            if (!response.ok){
                throw new Error('Network response was not ok: ' + response.status);
            }
            // Kiểm tra Content-Type trước khi parse JSON
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Response is not JSON');
            }
            return response.json();
        })
        .then(response => {
            // Kiểm tra response có hợp lệ không
            if (!response || typeof response !== 'object') {
                throw new Error('Invalid response format');
            }
            
            /* CHỈ LOAD VÀO 1 NƠI - Desktop container, CSS sẽ xử lý hiển thị trên mobile */
            if (response.button && $('#js_checkLoginAndSetShow_button').length) {
            $('#js_checkLoginAndSetShow_button').html(response.button);
            $('#js_checkLoginAndSetShow_button').css('display', 'flex');
            }
            
            /* button mobile bottom nav */
            if (response.button_mobile && $('#js_checkLoginAndSetShow_buttonMobile').length) {
            $('#js_checkLoginAndSetShow_buttonMobile').html(response.button_mobile);
            }
            
            /* button mobile nav drawer - clone từ desktop button */
            const mobileLoginContainer = $('#js_checkLoginAndSetShow_button_mobile');
            if (mobileLoginContainer.length) {
                // Clone button từ desktop để dùng chung logic
                const desktopButton = $('#js_checkLoginAndSetShow_button').html();
                if (desktopButton) {
                mobileLoginContainer.html(desktopButton);
                }
            }
            
            /* Attach event listeners cho dropdown sau khi load AJAX */
            if (typeof window.attachLoginBoxDropdownEvents === 'function') {
                setTimeout(function() {
                    window.attachLoginBoxDropdownEvents();
                }, 100);
            }
            /* modal chung - chỉ tải một lần để tránh giật */
            if (!modalContentLoaded && response.modal) {
                const modalContainer = $('#js_checkLoginAndSetShow_modal');
                if (modalContainer.length) {
                    modalContainer.html(response.modal);
                modalContentLoaded = true;
                isUserLoggedIn = false; /* Có modal => chưa đăng nhập */
                /* Reset Google button handler setup flag khi modal mới được tải */
                    if (typeof googleButtonHandlerSetup !== 'undefined') {
                googleButtonHandlerSetup = false;
                    }
                /* Load Google Sign-In script sau khi modal được tải - chỉ một lần */
                    if (typeof loadGoogleSignInScript === 'function') {
                loadGoogleSignInScript();
                    }
                }
            } else if (!response.modal || response.modal === '') {
                isUserLoggedIn = true; /* Không có modal => đã đăng nhập */
            } else {
                /* Modal đã có sẵn trong DOM (cached HTML) - đảm bảo Google Sign-In được khởi tạo */
                isUserLoggedIn = false;
                if (typeof ensureGoogleSignInReady === 'function') {
                ensureGoogleSignInReady();
                }
            }
        })
        .catch(error => {
            console.error("checkLoginAndSetShow failed:", error);
            // Không throw lại để tránh uncaught promise rejection
            // Chỉ log lỗi và tiếp tục hoạt động
        });
    }
    
    /* Xử lý khi click nút Đăng tin mới - dùng AJAX để kiểm tra login */
    window.handleCreatePostClick = function(event) {
        if (event) {
            event.preventDefault();
        }
        
        const createPostUrl = '{{ route("user.posts.create") }}';
        const language = document.getElementById('language')?.value || 'vi';
        
        // Kiểm tra đăng nhập qua AJAX
        fetch(`/checkLoginAndSetShow?language=${language}`, {
            method: 'GET',
            cache: 'no-cache',
            headers: {
                'Cache-Control': 'no-cache',
                'Pragma': 'no-cache'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status);
            }
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Response is not JSON');
            }
            return response.json();
        })
        .then(data => {
            // Kiểm tra data có hợp lệ không
            if (!data || typeof data !== 'object') {
                throw new Error('Invalid response data');
            }
            
            // Nếu có modal trong response => chưa đăng nhập
            const isLoggedIn = !data.modal || data.modal === '';
            
            if (!isLoggedIn) {
                // Lưu intended URL vào session
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (csrfToken) {
                    fetch('/save-intended-url', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ url: createPostUrl }),
                        credentials: 'same-origin'
                    }).catch(() => {
                        // Ignore errors, fallback to localStorage
                        localStorage.setItem('intendedUrlAfterLogin', createPostUrl);
                    });
        } else {
                    // Fallback: lưu vào localStorage
                    localStorage.setItem('intendedUrlAfterLogin', createPostUrl);
                }
                
                // Đảm bảo modal được insert vào DOM trước khi mở
                const modalContainer = document.getElementById('js_checkLoginAndSetShow_modal');
                if (modalContainer && data.modal) {
                    // Insert modal vào DOM nếu chưa có
                    const existingModal = document.getElementById('modalLoginFormCustomerBox');
                    if (!existingModal) {
                        modalContainer.innerHTML = data.modal;
                    }
                }
                
                // Mở modal đăng nhập
                if (typeof openLoginModal === 'function') {
                    openLoginModal();
                } else if (typeof toggleModalCustomerLoginForm === 'function') {
                    toggleModalCustomerLoginForm('modalLoginFormCustomerBox');
                } else {
                    // Fallback: gọi checkLoginAndSetShow và đợi
                    if (typeof checkLoginAndSetShow === 'function') {
                        checkLoginAndSetShow();
                        setTimeout(() => {
                            if (typeof toggleModalCustomerLoginForm === 'function') {
            toggleModalCustomerLoginForm('modalLoginFormCustomerBox');
        }
                        }, 500);
                    }
                }
            } else {
                // Đã đăng nhập, cho phép navigation
                window.location.href = createPostUrl;
            }
        })
        .catch(error => {
            console.error('Error checking login status:', error);
            // Nếu có lỗi, cho phép navigation bình thường
            window.location.href = createPostUrl;
        });
    };
    
    /**
     * Hàm chung xử lý link yêu cầu đăng nhập
     * Tự động kiểm tra đăng nhập và mở modal nếu chưa đăng nhập
     * @param {string} url - URL cần điều hướng đến
     * @param {Event} event - Event object (optional, để preventDefault)
     * @returns {Promise} Promise resolve khi đã xử lý xong
     */
    window.handleAuthRequiredLink = function(url, event) {
        if (event) {
            event.preventDefault();
        }
        
        // Kiểm tra URL hợp lệ
        if (!url) {
            console.warn('handleAuthRequiredLink: URL is required');
            return Promise.reject(new Error('URL is required'));
        }
        
        const language = document.getElementById('language')?.value || 'vi';
        
        // Kiểm tra đăng nhập qua AJAX
        return fetch(`/checkLoginAndSetShow?language=${language}`, {
            method: 'GET',
            cache: 'no-cache',
            headers: {
                'Cache-Control': 'no-cache',
                'Pragma': 'no-cache'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status);
            }
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Response is not JSON');
            }
            return response.json();
        })
        .then(data => {
            // Kiểm tra data có hợp lệ không
            if (!data || typeof data !== 'object') {
                throw new Error('Invalid response data');
            }
            
            // Nếu có modal trong response => chưa đăng nhập
            const isLoggedIn = !data.modal || data.modal === '';
            
            if (!isLoggedIn) {
                // Lưu intended URL vào session
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (csrfToken) {
                    fetch('/save-intended-url', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ url: url }),
                        credentials: 'same-origin'
                    }).catch(() => {
                        // Ignore errors, fallback to localStorage
                        localStorage.setItem('intendedUrlAfterLogin', url);
                    });
                } else {
                    // Fallback: lưu vào localStorage
                    localStorage.setItem('intendedUrlAfterLogin', url);
                }
                
                // Đảm bảo modal được insert vào DOM trước khi mở
                const modalContainer = document.getElementById('js_checkLoginAndSetShow_modal');
                if (modalContainer && data.modal) {
                    // Insert modal vào DOM nếu chưa có
                    const existingModal = document.getElementById('modalLoginFormCustomerBox');
                    if (!existingModal) {
                        modalContainer.innerHTML = data.modal;
                    }
                }
                
                // Mở modal đăng nhập
                if (typeof openLoginModal === 'function') {
                    openLoginModal();
                } else if (typeof toggleModalCustomerLoginForm === 'function') {
                    toggleModalCustomerLoginForm('modalLoginFormCustomerBox');
                } else {
                    // Fallback: gọi checkLoginAndSetShow và đợi
                    if (typeof checkLoginAndSetShow === 'function') {
                        checkLoginAndSetShow();
                        setTimeout(() => {
                            if (typeof toggleModalCustomerLoginForm === 'function') {
                                toggleModalCustomerLoginForm('modalLoginFormCustomerBox');
                            }
                        }, 500);
                    }
                }
            } else {
                // Đã đăng nhập, cho phép navigation
                window.location.href = url;
            }
        })
        .catch(error => {
            console.error('Error checking login status:', error);
            // Nếu có lỗi, cho phép navigation bình thường
            window.location.href = url;
        });
    };
    
    /**
     * Event delegation để tự động xử lý tất cả link đến /user hoặc có data-require-auth
     * Chạy sau khi DOM đã load xong
     */
    function initAuthRequiredLinks() {
        // Sử dụng event delegation trên document (bubble phase để tránh conflict)
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a[href]');
            if (!link) return;
            
            // Bỏ qua nếu link đã có onclick handler riêng (trừ khi có data-require-auth)
            const hasCustomHandler = link.getAttribute('onclick') && link.getAttribute('data-require-auth') !== 'true';
            if (hasCustomHandler) return;
            
            const href = link.getAttribute('href');
            if (!href || href === '#' || href.startsWith('javascript:')) return;
            
            // Kiểm tra nếu link có data-require-auth="true" hoặc href bắt đầu với /user
            const requiresAuth = link.getAttribute('data-require-auth') === 'true';
            let isUserPath = false;
            
            try {
                // Xử lý cả absolute và relative URLs
                let url;
                if (href.startsWith('http://') || href.startsWith('https://')) {
                    url = new URL(href);
                } else {
                    url = new URL(href, window.location.origin);
                }
                const path = url.pathname;
                isUserPath = path.startsWith('/user');
            } catch (error) {
                // Nếu không parse được URL (relative path), kiểm tra trực tiếp
                isUserPath = href.startsWith('/user') || href.startsWith('user/');
            }
            
            // Chỉ xử lý nếu link yêu cầu auth
            if (requiresAuth || isUserPath) {
                // Ngăn chặn navigation mặc định
                e.preventDefault();
                e.stopPropagation(); // Ngăn event bubble lên
                
                // Xử lý link
                handleAuthRequiredLink(href, e);
            }
        }, false); // Sử dụng bubble phase để tránh conflict với các handler khác
    }
    
    // Khởi tạo khi DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAuthRequiredLinks);
    } else {
        initAuthRequiredLinks();
    }
    
    /* Toggle modal đăng nhập - đảm bảo Google Sign-In sẵn sàng khi mở modal */
    window.toggleModalCustomerLoginForm = function(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) {
            console.error('Modal not found:', modalId);
            return;
        }
        
        const isVisible = modal.style.display === 'flex' || window.getComputedStyle(modal).display === 'flex' || modal.classList.contains('active');
        
        if (isVisible) {
            // Đóng modal
            const dialog = modal.querySelector('.modernLoginModal_dialog');
            if (window.innerWidth <= 768 && dialog) {
                // Trên mobile, animate slide down trước khi ẩn
                dialog.style.transform = 'translateY(100%)';
                setTimeout(() => {
            modal.style.display = 'none';
                    modal.classList.remove('active');
            document.body.style.overflow = '';
                }, 350);
            } else {
                modal.style.display = 'none';
                modal.classList.remove('active');
                document.body.style.overflow = '';
            }
        } else {
            // Mở modal - đảm bảo Google Sign-In sẵn sàng
            modal.style.display = 'flex';
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            
            const dialog = modal.querySelector('.modernLoginModal_dialog');
            
            // Trên mobile, trigger animation slide up từ dưới lên
            if (window.innerWidth <= 768 && dialog) {
                // Reset transform trước để modal nằm ngoài màn hình
                dialog.style.transform = 'translateY(100%)';
                dialog.style.transition = 'transform 0.35s cubic-bezier(0.32, 0.72, 0, 1)';
                
                // Force reflow để đảm bảo transform ban đầu được áp dụng
                void dialog.offsetHeight;
                
                // Trigger animation sau một frame
                requestAnimationFrame(() => {
                    dialog.style.transform = 'translateY(0)';
                });
            }
            
            // Đảm bảo Google Sign-In được khởi tạo khi modal mở
            // Đợi một chút để modal render xong
            setTimeout(function() {
                if (typeof ensureGoogleSignInReady === 'function') {
                ensureGoogleSignInReady();
                }
            }, 100);
        }
    };
    
    /* Load Google Sign-In script - chỉ tải một lần toàn cục */
    let googleSignInScriptLoaded = false;
    let googleSignInInitialized = false;
    let googleSignInInitializing = false; // Tránh khởi tạo đồng thời
    
    function loadGoogleSignInScript() {
        // Kiểm tra nếu script đã được tải trong DOM
        const existingScript = document.querySelector('script[src*="accounts.google.com/gsi/client"]');
        if (existingScript) {
            googleSignInScriptLoaded = true;
        }
        
        if (googleSignInScriptLoaded || (typeof window.google !== 'undefined' && window.google.accounts)) {
            // Script đã được tải, initialize và setup
            ensureGoogleSignInReady();
            return;
        }
        
        googleSignInScriptLoaded = true;
        const script = document.createElement('script');
        script.src = 'https://accounts.google.com/gsi/client';
        script.async = true;
        script.defer = true;
        script.id = 'google-signin-script'; // Thêm ID để dễ kiểm tra
        script.onload = function() {
            // Đợi một chút để Google SDK hoàn toàn sẵn sàng
            setTimeout(function() {
                ensureGoogleSignInReady();
            }, 300);
        };
        script.onerror = function() {
            googleSignInScriptLoaded = false;
            console.error('Failed to load Google Sign-In script');
        };
        document.head.appendChild(script);
    }
    
    /* Đảm bảo Google Sign-In sẵn sàng - có thể gọi nhiều lần an toàn */
    function ensureGoogleSignInReady() {
        if (googleSignInInitializing) {
            return; // Đang khởi tạo, đợi
        }
        
        // Kiểm tra nếu script chưa tải xong
        if (typeof window.google === 'undefined' || !window.google.accounts) {
            // Nếu script chưa tải, thử lại sau
            if (!googleSignInScriptLoaded) {
                loadGoogleSignInScript();
            } else {
                // Script đang tải, đợi thêm
                setTimeout(ensureGoogleSignInReady, 200);
            }
            return;
        }
        
        // Khởi tạo Google Sign-In
        if (!googleSignInInitialized) {
            initializeGoogleSignIn();
        }
        
        // Setup click handler
        setupGoogleButtonClickHandler();
    }
    
    /* Initialize Google Sign-In với client_id - xử lý cả trường hợp HTML cached */
    function initializeGoogleSignIn() {
        if (googleSignInInitializing) {
            return; // Đang khởi tạo
        }
        
        if (googleSignInInitialized) {
            // Đã khởi tạo, nhưng kiểm tra lại nếu modal mới được mở
            const gIdSignin = document.querySelector('.g_id_signin');
            if (gIdSignin && !gIdSignin.hasAttribute('data-rendered')) {
                // Có button chưa được render (có thể từ cached HTML)
                try {
                    const gIdOnload = document.getElementById('g_id_onload');
                    if (gIdOnload) {
                        const clientId = gIdOnload.getAttribute('data-client_id');
                        if (clientId && typeof window.google !== 'undefined' && window.google.accounts && window.google.accounts.id) {
                            window.google.accounts.id.renderButton(gIdSignin, {
                                type: gIdSignin.getAttribute('data-type') || 'standard',
                                shape: gIdSignin.getAttribute('data-shape') || 'rectangular',
                                theme: gIdSignin.getAttribute('data-theme') || 'outline',
                                text: gIdSignin.getAttribute('data-text') || 'signin_with',
                                size: gIdSignin.getAttribute('data-size') || 'large',
                                logo_alignment: gIdSignin.getAttribute('data-logo_alignment') || 'left'
                            });
                            gIdSignin.setAttribute('data-rendered', 'true');
                            setupGoogleButtonClickHandler();
                        }
                    }
                } catch (error) {
                    console.error('Error re-rendering Google button:', error);
                }
            }
            return;
        }
        
        if (typeof window.google === 'undefined' || !window.google.accounts || !window.google.accounts.id) {
            return;
        }
        
        googleSignInInitializing = true;
        
        try {
            const gIdOnload = document.getElementById('g_id_onload');
            if (!gIdOnload) {
                googleSignInInitializing = false;
                return;
            }
            
            const clientId = gIdOnload.getAttribute('data-client_id');
            const callbackName = gIdOnload.getAttribute('data-callback') || 'handleGoogleSignIn';
            
            if (!clientId) {
                googleSignInInitializing = false;
                return;
            }
            
            // Khởi tạo Google Sign-In
            window.google.accounts.id.initialize({
                client_id: clientId,
                callback: function(response) {
                    if (typeof window[callbackName] === 'function') {
                        window[callbackName](response);
                    }
                },
                context: gIdOnload.getAttribute('data-context') || 'signin',
                ux_mode: gIdOnload.getAttribute('data-ux_mode') || 'popup',
                auto_prompt: gIdOnload.getAttribute('data-auto_prompt') === 'true',
                auto_select: gIdOnload.getAttribute('data-auto_select') === 'true',
                itp_support: gIdOnload.getAttribute('data-itp_support') === 'true'
            });
            
            // Render button nếu chưa được render
            const gIdSignin = document.querySelector('.g_id_signin');
            if (gIdSignin && !gIdSignin.hasAttribute('data-rendered')) {
                window.google.accounts.id.renderButton(gIdSignin, {
                    type: gIdSignin.getAttribute('data-type') || 'standard',
                    shape: gIdSignin.getAttribute('data-shape') || 'rectangular',
                    theme: gIdSignin.getAttribute('data-theme') || 'outline',
                    text: gIdSignin.getAttribute('data-text') || 'signin_with',
                    size: gIdSignin.getAttribute('data-size') || 'large',
                    logo_alignment: gIdSignin.getAttribute('data-logo_alignment') || 'left'
                });
                gIdSignin.setAttribute('data-rendered', 'true');
            }
            
            googleSignInInitialized = true;
            googleSignInInitializing = false;
        } catch (error) {
            console.error('Error initializing Google Sign-In:', error);
            googleSignInInitializing = false;
        }
    }
    
    /* Lấy CSRF token mới từ server - xử lý trường hợp HTML cached */
    function getFreshCsrfToken() {
        return fetch('/get-csrf-token', {
            method: 'GET',
            cache: 'no-cache',
            credentials: 'same-origin'
        })
        .then(response => response.json())
        .then(data => {
            // Cập nhật meta tag với token mới
            const metaTag = document.querySelector('meta[name="csrf-token"]');
            if (metaTag && data.token) {
                metaTag.setAttribute('content', data.token);
            }
            return data.token;
        })
        .catch(error => {
            console.error('Error getting CSRF token:', error);
            // Fallback: lấy từ meta tag hiện tại
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        });
    }
    
    window.handleGoogleSignIn = function(response) {
        if (!response.credential) {
            return;
        }
        
        // Lấy CSRF token mới trước khi gửi request (xử lý HTML cached)
        getFreshCsrfToken().then(csrfToken => {
            const currentUrl = window.location.href;
            if (currentUrl && currentUrl !== window.location.origin + '/') {
                fetch('/save-intended-url', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ url: currentUrl }),
                    credentials: 'same-origin'
                }).catch(() => {});
            }
            
            const requestBody = {
                credential: response.credential
            };
            
            const gCsrfToken = getCookie('g_csrf_token');
            if (gCsrfToken) {
                requestBody.g_csrf_token = gCsrfToken;
            }
            
            return fetch('/auth/google/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(requestBody),
                credentials: 'same-origin'
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw new Error(data.error || data.message || 'Login failed');
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    const modal = document.getElementById('modalLoginFormCustomerBox');
                    if (modal) {
                        toggleModalCustomerLoginForm('modalLoginFormCustomerBox');
                    }
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    } else {
                        window.location.reload();
                    }
                } else {
                    alert('Đăng nhập thất bại: ' + (data.error || data.message || 'Lỗi không xác định'));
                }
            })
            .catch(error => {
                console.error('Google login error:', error);
                alert('Đăng nhập thất bại: ' + error.message);
            });
        });
    };
    
    /* Helper function to get cookie value */
    function getCookie(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) return parts.pop().split(';').shift();
        return null;
    }
    
    /* Function để setup click handler cho custom Google button - xử lý cả cached HTML */
    let googleButtonHandlerSetup = false;
    function setupGoogleButtonClickHandler() {
        // Tránh setup nhiều lần
        if (googleButtonHandlerSetup) {
            return;
        }
        
        const googleButtonWrapper = document.getElementById('googleLoginButtonWrapper');
        if (!googleButtonWrapper) {
            // Nếu chưa có button wrapper, thử lại sau (tối đa 5 lần)
            if (!setupGoogleButtonClickHandler.retryCount) {
                setupGoogleButtonClickHandler.retryCount = 0;
            }
            if (setupGoogleButtonClickHandler.retryCount < 5) {
                setupGoogleButtonClickHandler.retryCount++;
                setTimeout(setupGoogleButtonClickHandler, 200);
            }
            return;
        }
        
        // Reset retry count khi tìm thấy button
        setupGoogleButtonClickHandler.retryCount = 0;
        
        // Save current URL to session before redirect (for redirect mode)
        // This allows us to redirect back after login
        // Lấy CSRF token mới để tránh lỗi khi HTML cached
        getFreshCsrfToken().then(csrfToken => {
            const currentUrl = window.location.href;
            if (currentUrl && currentUrl !== window.location.origin + '/') {
                fetch('/save-intended-url', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ url: currentUrl }),
                    credentials: 'same-origin'
                }).catch(err => console.log('Could not save intended URL:', err));
            }
        }).catch(err => {
            // Fallback: sử dụng token từ meta tag
            const currentUrl = window.location.href;
            if (currentUrl && currentUrl !== window.location.origin + '/') {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                fetch('/save-intended-url', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ url: currentUrl }),
                    credentials: 'same-origin'
                }).catch(err => console.log('Could not save intended URL:', err));
            }
        });
        
        // Tìm iframe Google button
        const googleIframe = document.querySelector('iframe[title*="Đăng nhập bằng Google"], iframe.L5Fo6c-PQbLGe, iframe[id^="gsi_"]');
        const gIdSignin = document.querySelector('.g_id_signin');
        
        if (!googleIframe && !gIdSignin) {
            // Nếu chưa có iframe hoặc container, thử lại sau (tối đa 5 lần)
            if (setupGoogleButtonClickHandler.retryCount < 5) {
                setupGoogleButtonClickHandler.retryCount++;
                setTimeout(setupGoogleButtonClickHandler, 200);
            }
            return;
        }
        
        googleButtonHandlerSetup = true;
        
        // Đặt iframe phía sau, có thể nhận click, đảm bảo full width/height
        if (gIdSignin) {
            gIdSignin.style.position = 'absolute';
            gIdSignin.style.top = '0';
            gIdSignin.style.left = '0';
            gIdSignin.style.width = '100%';
            gIdSignin.style.height = '100%';
            gIdSignin.style.minWidth = '100%';
            gIdSignin.style.minHeight = '100%';
            gIdSignin.style.zIndex = '1';
            gIdSignin.style.pointerEvents = 'auto';
            gIdSignin.style.overflow = 'hidden';
            
            // Đảm bảo tất cả div con cũng full width/height
            const childDivs = gIdSignin.querySelectorAll('div');
            childDivs.forEach(div => {
                div.style.width = '100%';
                div.style.height = '100%';
                div.style.minWidth = '100%';
                div.style.minHeight = '100%';
            });
        }
        
        if (googleIframe) {
            googleIframe.style.width = '100%';
            googleIframe.style.height = '100%';
            googleIframe.style.minWidth = '100%';
            googleIframe.style.minHeight = '100%';
            googleIframe.style.maxWidth = '100%';
            googleIframe.style.maxHeight = '100%';
            googleIframe.style.pointerEvents = 'auto';
            googleIframe.style.border = 'none';
            googleIframe.style.margin = '0';
            googleIframe.style.padding = '0';
        }
        
        // Đặt custom button phía trên, nhưng click xuyên qua (pointer-events: none)
        googleButtonWrapper.style.position = 'relative';
        googleButtonWrapper.style.zIndex = '2';
        googleButtonWrapper.style.pointerEvents = 'none'; // Click xuyên qua đến iframe phía sau
        googleButtonWrapper.style.width = '100%';
        googleButtonWrapper.style.height = '100%';
        
        // Monitor và re-apply styles nếu Google SDK thay đổi
        const observer = new MutationObserver(function() {
            if (googleIframe) {
                googleIframe.style.width = '100%';
                googleIframe.style.height = '100%';
                googleIframe.style.minWidth = '100%';
                googleIframe.style.minHeight = '100%';
            }
            if (gIdSignin) {
                gIdSignin.style.width = '100%';
                gIdSignin.style.height = '100%';
                gIdSignin.style.minWidth = '100%';
                gIdSignin.style.minHeight = '100%';
            }
        });
        
        if (gIdSignin) {
            observer.observe(gIdSignin, {
                attributes: true,
                attributeFilter: ['style'],
                childList: true,
                subtree: true
            });
        }
        
        // Cleanup sau 10 giây
        setTimeout(() => observer.disconnect(), 10000);
    }
    /* bật tắt bộ lọc nâng cao */
    function toggleFilterAdvanced(idElement){
        $('#'+idElement).toggleClass('active');
    }
    /* set chế độ xem */
    function setViewBy(key) {
        fetch("/setViewBy?key=" + key, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            location.reload();
        })
        .catch(error => {
            console.error("Fetch request failed:", error);
        });
    }
    /* set chế độ sắp xếp */
    function setSortBy(key) {
        fetch("/setSortBy?key=" + key, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            location.reload();
        })
        .catch(error => {
            console.error("Fetch request failed:", error);
        });
    }
    /* set filter */
    function setFilter(element){
        var checkbox = $(element).find('input[type="radio"]');
        checkbox.prop('checked', true);
        $(element).closest('form').submit();
    }
    /* tải box bộ lọc trang miễn phí */
    function showSortBoxFreeWallpaper() {
        const id = "{{ $item->id ?? 0 }}";
        const total = "{{ $total ?? 0 }}";
        const language = $('#language').val();
        // Lấy chuỗi query parameters từ URL
        var queryString = window.location.search;
        var urlParams = new URLSearchParams(queryString);
        var params = {};
        for (const [key, value] of urlParams) params[key] = value;

        // Thêm các giá trị id và total vào params
        params['id'] = id;
        params['total'] = total;
        params['language'] = language;

        const queryParams = new URLSearchParams(params).toString();

        fetch("/showSortBoxFreeWallpaper?" + queryParams, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.text();
        })
        .then(data => {
            $('#formViewBy').html(data);
        })
        .catch(error => {
            console.error("Fetch request failed:", error);
        });
    }
    /* tải box bộ lọc trang trả phí */
    function showSortBoxWallpaper() {
        const id = "{{ $item->id ?? 0 }}";
        const total = "{{ $total ?? 0 }}";
        const type = "{{ $item->seo->type ?? '' }}";
        const language = "{{ $language ?? '' }}";
        // Lấy chuỗi query parameters từ URL
        var queryString = window.location.search;
        
        // Tạo một đối tượng URLSearchParams từ chuỗi query parameters
        var urlParams = new URLSearchParams(queryString);

        // Lấy tất cả các tham số truyền qua URL
        var params = {};
        for (const [key, value] of urlParams) {
            params[key] = value;
        }

        // Thêm các giá trị id và total vào params
        params['id'] = id;
        params['total'] = total;
        params['type'] = type;
        params['language'] = language;
        const queryParams = new URLSearchParams(params).toString();

        fetch("/showSortBoxWallpaper?" + queryParams, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.text();
        })
        .then(data => {
            $('#formViewBy').html(data);
        })
        .catch(error => {
            console.error("Fetch request failed:", error);
        });
    }
    /* full loading */
    function toggleFullLoading(textContent = '') {
        const elemt         = $('#js_toggleFullLoading');
        const elemtTextBox  = $('#js_toggleFullLoading_text');
        const body          = $('body');

        // Toggle the 'show' class and determine the new state
        elemt.toggleClass('show');
        
        // Check if the element has the 'show' class after toggling
        const isVisible = elemt.hasClass('show');

        // Update text content if provided
        if (textContent) {
            elemtTextBox.text(textContent);
        }

        // Update body overflow based on visibility state
        if (isVisible) {
            body.css('overflow', 'hidden'); // Add overflow: hidden when element is visible
        } else {
            body.css('overflow', 'unset'); // Remove overflow style when element is hidden
        }
    }

    // Flag để tránh gọi checkLoginAndSetShow nhiều lần
    let isLoadingModal = false;

    function toggleModalCustomerLoginForm(idElement){
        let element = document.getElementById(idElement);
        
        // Nếu modal chưa được load, thử load lại (chỉ một lần)
        if (!element && !isLoadingModal) {
            isLoadingModal = true;
            // Modal có thể chưa được load qua AJAX, thử gọi checkLoginAndSetShow
            if (typeof checkLoginAndSetShow === 'function') {
                checkLoginAndSetShow();
                // Đợi một chút để modal được load
                setTimeout(() => {
                    isLoadingModal = false;
                    element = document.getElementById(idElement);
                    if (element) {
                        toggleModalCustomerLoginForm(idElement);
                    } else {
                        console.error('Modal element not found after loading:', idElement);
                    }
                }, 500);
            } else {
                isLoadingModal = false;
                console.error('Modal element not found and checkLoginAndSetShow not available:', idElement);
            }
            return;
        }
        
        // Nếu đang load thì return
        if (isLoadingModal) {
            return;
        }
        
        // Check if modal is visible
        const computedStyle = window.getComputedStyle(element);
        const currentDisplay = element.style.display || computedStyle.display;
        const isVisible = currentDisplay === 'flex';
        const dialog = element.querySelector('.modernLoginModal_dialog');
        
        if (!isVisible) {
            /* hiển thị - modal đã được tải khi trang load nên không cần tải lại */
            // Set display flex
            element.style.display = 'flex';
            element.classList.add('active');
            document.body.style.overflow = 'hidden';
            
            /* Đảm bảo Google Sign-In button không render lại để tránh giật */
            const gIdSignin = element.querySelector('.g_id_signin');
            if (gIdSignin && !gIdSignin.hasAttribute('data-rendered')) {
                gIdSignin.setAttribute('data-rendered', 'true');
            }
            
            // Setup click handler cho custom Google button sau khi modal được mở
            setTimeout(function() {
                if (typeof setupGoogleButtonClickHandler === 'function') {
                    setupGoogleButtonClickHandler();
                }
            }, 300);
            
            // Trên mobile, trigger animation slide up
            if (window.innerWidth <= 767 && dialog) {
                // Reset transform trước
                dialog.style.transform = 'translateY(100%)';
                // Force reflow để animation chạy
                void dialog.offsetHeight;
                // Trigger animation
                requestAnimationFrame(() => {
                    dialog.style.transform = 'translateY(0)';
                });
            }
            
            // Focus vào input đầu tiên (chỉ trên desktop)
            if (window.innerWidth > 767) {
                setTimeout(() => {
                    const firstInput = element.querySelector('input[type="email"]');
                    if (firstInput) {
                        firstInput.focus();
                    }
                }, 100);
            }
        } else {
            /* ẩn */
            // Trên mobile, animate slide down trước khi ẩn
            if (window.innerWidth <= 767 && dialog) {
                dialog.style.transform = 'translateY(100%)';
                setTimeout(() => {
                    element.style.display = 'none';
                    element.classList.remove('active');
                    document.body.style.overflow = '';
                }, 350); // Match với transition duration
            } else {
                element.style.display = 'none';
                element.classList.remove('active');
                document.body.style.overflow = '';
            }
        }
    }
    
    /* submit form login customer */
    function submitFormLogin(idForm){
        const form = $('#' + idForm);
        const email = form.find('[name="email"]').val();
        const password = form.find('[name="password"]').val();
        const remember = form.find('[name="remember"]').is(':checked');
        
        if (!email || !password) {
            $('#noticeLogin').html('Vui lòng nhập đầy đủ thông tin!').css('display', 'block');
            return;
        }
        
        const data = form.serializeArray();
        $.ajax({
            url: '{{ route("admin.loginCustomer") }}',
            type: 'POST',
            dataType: 'json',
            data: {
                '_token': '{{ csrf_token() }}',
                data: data
            },
            success: function(response){
                if(response.flag == true){
                    /* đóng modal */
                    toggleModalCustomerLoginForm('modalLoginFormCustomerBox');
                    /* cập nhật trạng thái đăng nhập */
                    isUserLoggedIn = true;
                    /* cập nhật lại UI sau khi đăng nhập */
                    checkLoginAndSetShow();
                } else {
                    $('#noticeLogin').html(response.message).css('display', 'block');
                }
            },
            error: function(){
                $('#noticeLogin').html('Có lỗi xảy ra, vui lòng thử lại!').css('display', 'block');
            }
        });
    }

    function updateCountViews() {
        const idSeo = "{{ $itemSeo->id ?? null }}";

        if (!idSeo) return;

        $.ajax({
            url: '{{ route("ajax.updateCountViews") }}',
            type: 'GET',
            dataType: 'json',
            data: { seo_id : idSeo },
            // error: function(xhr, status, error) {
            //     console.error("Update view count failed:", error);
            // }
        });
    }

    // ===== xử lý của headerMainMenu (vì menu truyền vào service nên script chuyển ra đây)
    function addClassWhenScrolledPast(elementId, className) {
        const element = document.getElementById(elementId);
        if (!element) {
            console.warn(`Không tìm thấy phần tử có id="${elementId}"`);
            return;
        }

        const offsetTop = element.offsetTop;

        function onScroll() {
            const scrollTop = window.scrollY || window.pageYOffset;

            if (scrollTop > offsetTop) {
                if (!element.classList.contains(className)) {
                    element.classList.add(className);
                }
            } else {
                if (element.classList.contains(className)) {
                    element.classList.remove(className);
                }
            }
        }

        window.addEventListener('scroll', onScroll);
        window.addEventListener('load', onScroll); // kiểm tra ngay khi tải trang

        onScroll(); // gọi 1 lần đầu để xác định trạng thái ban đầu
    }
    function showHideListMenuMobile(trigger) {
        const container = trigger.closest('li');
        const submenu = container.querySelector('ul');
        const iconToggle = trigger.querySelectorAll('svg use');

        if (!submenu) return;

        // Toggle class "show" on submenu
        submenu.classList.toggle('show');

        // Đổi icon (chỉ áp dụng cho icon thứ 2 - biểu tượng mở/đóng)
        if (iconToggle.length > 1) {
            const icon = iconToggle[1];
            const currentHref = icon.getAttribute('xlink:href');
            if (submenu.classList.contains('show')) {
                icon.setAttribute('xlink:href', '#icon_close');
            } else {
                icon.setAttribute('xlink:href', '#icon_plus');
            }
        }
    }
    // Make openMegaMenu globally available
    window.openMegaMenu = function(id){
        var elemt	= $('#'+id);
        elemt.siblings().removeClass('selected');
        elemt.addClass('selected');
        $('[data-menu]').each(function(){
            var key	= $(this).attr('data-menu');
            if(key==id){
            $(this).css('display', 'grid');
            }else {
                $(this).css('display', 'none');
            }
        });
    };
    // ====== tải bài post ajax dùng cho trang chủ - trang exchange
    function loadPostForPage() {
        try {
        const params = new URLSearchParams(window.location.search);
        const page = params.get('page') || '1';
        const search = params.get('search') || '';

        const baseUrl = `/loadPostForPage?id={{ $item->id ?? 0 }}&type={{ $itemSeo->type ?? '' }}&language={{ $language ?? '' }}&page=${page}`;
        const url = search ? `${baseUrl}&search=${encodeURIComponent(search)}` : baseUrl;

            fetch(url, {
                method: 'GET',
                cache: 'no-cache',
                headers: {
                    'Cache-Control': 'no-cache',
                    'Pragma': 'no-cache',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.status);
                }
                // Kiểm tra Content-Type trước khi parse JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    throw new Error('Response is not JSON. Content-Type: ' + contentType);
                }
                return response.json();
            })
            .then(data => {
                // Kiểm tra data có hợp lệ không
                if (!data || typeof data !== 'object') {
                    throw new Error('Invalid response data format');
                }
                
                // Đảm bảo jQuery đã load trước khi sử dụng
                if (typeof $ === 'undefined' || typeof jQuery === 'undefined') {
                    console.error('jQuery is not loaded');
                    return;
                }
                
                // Kiểm tra element tồn tại trước khi thao tác
                if (data.content !== undefined && $('#js_loadPostForPage_content').length) {
                    $('#js_loadPostForPage_content').html(data.content || '');
                }
                if (data.paginate !== undefined && $('#js_loadPostForPage_paginate').length) {
                    $('#js_loadPostForPage_paginate').html(data.paginate || '');
                }
                if (data.total !== undefined && $('#js_loadPostForPage_total').length) {
                    $('#js_loadPostForPage_total').html(data.total || '0');
                }
            })
            .catch(error => {
                console.error('loadPostForPage error:', error);
                // Không throw lại để tránh uncaught promise rejection
                // Có thể hiển thị thông báo lỗi cho user nếu cần
            });
        } catch (error) {
            console.error('loadPostForPage exception:', error);
        }
    }
    // ====== tải doanh nghiệp ajax dùng cho company_province, company_industry và company_time
    function loadCompanyForPage() {
        try {
        const params = new URLSearchParams(window.location.search);
        const page = params.get('page') || '1';
        const search = params.get('search') || '';

        const baseUrl = `/loadCompanyForPage?id={{ $item->id ?? 0 }}&type={{ $itemSeo->type ?? '' }}&language={{ $language ?? '' }}&page=${page}`;
        const url = search ? `${baseUrl}&search=${encodeURIComponent(search)}` : baseUrl;

            fetch(url, {
                method: 'GET',
                cache: 'no-cache',
                headers: {
                    'Cache-Control': 'no-cache',
                    'Pragma': 'no-cache',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.status);
                }
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    throw new Error('Response is not JSON. Content-Type: ' + contentType);
                }
                return response.json();
            })
            .then(data => {
                // Kiểm tra data có hợp lệ không
                if (!data || typeof data !== 'object') {
                    throw new Error('Invalid response data format');
                }
                // Đảm bảo jQuery đã load trước khi sử dụng
                if (typeof $ === 'undefined' || typeof jQuery === 'undefined') {
                    console.error('jQuery is not loaded');
                    return;
                }
                
                const boxes = document.querySelectorAll('[id^="js_loadCompanyForPage_"]');
                const parentBox = boxes.length > 0 ? boxes[0].parentElement : null;

                // Kiểm tra nếu dữ liệu rỗng hoàn toàn
                if (!data.content || Object.keys(data.content).length === 0) {
                    if (parentBox) {
                        const noDataDiv = document.createElement('div');
                        noDataDiv.className = 'no-data-message';
                        noDataDiv.innerHTML = 'Không có dữ liệu để hiển thị';
                        noDataDiv.style.cssText = 'text-align: left;';
                        parentBox.appendChild(noDataDiv);
                    }
                    // Ẩn phân trang nếu có
                    const paginateEl = document.getElementById('js_loadCompanyForPage_paginate');
                    if (paginateEl) {
                        paginateEl.style.display = 'none';
                    }
                    // Xóa tất cả box
                    boxes.forEach(box => {
                        if (box.id !== 'js_loadCompanyForPage_paginate' && box.id !== 'js_loadCompanyForPage_content') {
                            box.remove();
                        }
                    });
                    return;
                }

                boxes.forEach(box => {
                    const stt = box.id.replace('js_loadCompanyForPage_', '');
                    if (stt === 'content' || stt === 'paginate' || isNaN(stt)) return;

                    if (data.content?.hasOwnProperty(stt)) {
                        box.innerHTML = data.content[stt];
                        box.classList.remove('loading');
                        box.style.display = 'flex';
                    } else {
                        box.remove();
                    }
                });

                const paginateEl = document.getElementById('js_loadCompanyForPage_paginate');
                if (paginateEl && data.paginate !== undefined) {
                    paginateEl.innerHTML = data.paginate || '';
                    paginateEl.style.display = 'flex';
                }
            })
            .catch(error => {
                console.error('loadCompanyForPage error:', error);
                // Không throw lại để tránh uncaught promise rejection
            });
        } catch (error) {
            console.error('loadCompanyForPage exception:', error);
        }
    }
    // ====== trang doanh nghiệp tổng - doanh nghiệp theo tỉnh - doanh nghiệp theo nghành nghề
    // Animate stats when visible
    const animateStats = () => {
        const statNumbers = document.querySelectorAll('.stat-number');
        statNumbers.forEach(stat => {
            // Lấy số cuối cùng, bỏ dấu chấm/phẩy/phân cách
            const rawText = stat.textContent;
            const hasPlus = rawText.includes('+');
            const cleanedNumber = rawText.replace(/[^\d]/g, '');
            const finalNumber = parseInt(cleanedNumber);

            const isVisible = stat.getBoundingClientRect().top < window.innerHeight;

            if (isVisible && !stat.classList.contains('animated')) {
                stat.classList.add('animated');
                let currentNumber = 0;
                const increment = finalNumber / 80;

                const timer = setInterval(() => {
                    currentNumber += increment;
                    if (currentNumber >= finalNumber) {
                        stat.textContent = formatNumber(finalNumber) + (hasPlus ? '+' : '');
                        clearInterval(timer);
                    } else {
                        stat.textContent = formatNumber(Math.floor(currentNumber)) + (hasPlus ? '+' : '');
                    }
                }, 30);
            }
        });
    };
    // Hàm định dạng số: thêm dấu phân cách theo locale
    function formatNumber(number) {
        return number.toLocaleString('en-US'); // hoặc 'de-DE' nếu bạn muốn dùng dấu chấm thay vì dấu phẩy
    }
    window.addEventListener('scroll', animateStats);
    window.addEventListener('load', animateStats);
    function countCompany() {
        const elements = document.querySelectorAll('[data-count-company-id]');

        // Tạo mảng object
        const payload = Array.from(elements).map(el => ({
            reference_id: el.getAttribute('data-count-company-id'),
            reference_type: el.getAttribute('data-count-company-type')
        }));

        // Chia mảng thành các batch nhỏ (ví dụ mỗi 20 phần tử) ===== tránh lỗi queryString quá dài
        const batchSize = 20;
        const batches = [];

        for (let i = 0; i < payload.length; i += batchSize) {
            batches.push(payload.slice(i, i + batchSize));
        }

        // Hàm gửi 1 batch
        function fetchBatch(batch) {
            const queryString = 'data=' + encodeURIComponent(JSON.stringify(batch));

            return fetch('/countCompany?' + queryString, {
                method: 'GET',
                mode: 'cors',
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                for (const [referenceId, count] of Object.entries(data)) {
                    const el = document.getElementById(`js_countCompany_${referenceId}`);
                    if (el) el.textContent = count;
                }
            });
        }
        // Gửi lần lượt từng batch
        (async () => {
            for (const batch of batches) {
                try {
                    await fetchBatch(batch);
                } catch (err) {
                    console.error("Batch fetch failed:", err);
                }
            }
        })();
    }

    // ============================================================================
    // LOGIN BOX DROPDOWN - MOBILE SIMPLE TOGGLE
    // ============================================================================
    
    /* Close dropdown function - hide dropdown when close button is clicked */
    /* QUAN TRỌNG: Hàm này được gọi từ onclick trong HTML (AJAX loaded) */
    window.closeLoginBoxDropdown = function(closeButton, event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }

        const loginBox = closeButton ? closeButton.closest('.loginBox--loggedIn') : null;
        if (!loginBox) {
            // Fallback: tìm loginBox đang active hoặc đang hover
            const activeBox = document.querySelector('.loginBox--loggedIn.active') || 
                              document.querySelector('.loginBox--loggedIn:hover');
            if (activeBox) {
                activeBox.classList.remove('active');
                // Desktop: thêm force-close để override hover state
                if (window.innerWidth > 1023) {
                    activeBox.classList.add('force-close');
                }
                // Restore body scroll nếu đang ở mobile
                if (window.innerWidth <= 1023) {
                    const scrollY = document.body.style.top;
                    document.body.style.overflow = '';
                    document.body.style.position = '';
                    document.body.style.top = '';
                    document.body.style.width = '';
                    if (scrollY) {
                        window.scrollTo(0, parseInt(scrollY || '0') * -1);
                    }
                }
            }
            return;
        }
        
        // Remove active class
        loginBox.classList.remove('active');
        
        // Desktop: thêm force-close để override hover state
        if (window.innerWidth > 1023) {
            loginBox.classList.add('force-close');
        }
        
        // Mobile: restore body scroll
        if (window.innerWidth <= 1023) {
            const scrollY = document.body.style.top;
            document.body.style.overflow = '';
            document.body.style.position = '';
            document.body.style.top = '';
            document.body.style.width = '';
            if (scrollY) {
                window.scrollTo(0, parseInt(scrollY || '0') * -1);
            }
        }
    };

    // ============================================================================
    // LOGIN BOX DROPDOWN - MOBILE SIMPLE TOGGLE
    // ============================================================================
    
    // Track đã attach event listeners chưa để tránh duplicate
    const attachedLoginBoxes = new WeakSet();
    
    // Hàm attach event listeners cho loginBox dropdown
    function attachLoginBoxDropdownEvents() {
        const loginBoxes = document.querySelectorAll('.loginBox--loggedIn');
        
        loginBoxes.forEach(function(loginBox) {
            // Skip nếu đã attach rồi
            if (attachedLoginBoxes.has(loginBox)) return;
            
            // QUAN TRỌNG: Chỉ attach cho loginBox đang visible (không bị ẩn bởi CSS responsive)
            // Kiểm tra xem parent container có bị ẩn không
            const parent = loginBox.closest('.hide-990, .show-990, .headerMain_actionItem, .headerMain_mobileActions');
            if (parent) {
                const parentStyle = window.getComputedStyle(parent);
                // Nếu parent bị ẩn, skip element này
                if (parentStyle.display === 'none') {
                    return;
                }
            }
            
            // QUAN TRỌNG: Skip loginBox trong mobileNav_login - sẽ dùng desktop loginBox
            const isInMobileNav = loginBox.closest('.mobileNav_login');
            if (isInMobileNav) {
                // Attach event để đóng menu mobile trước, sau đó mở dropdown desktop
                const trigger = loginBox.querySelector('.loginBox_trigger');
                if (trigger) {
                    trigger.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        
                        // Kiểm tra xem menu mobile có đang mở không
                        const mobileNav = document.getElementById('nav-mobile');
                        const isMobileNavOpen = mobileNav && mobileNav.classList.contains('show');
                        
                        if (isMobileNavOpen) {
                            // Đóng menu mobile trước
                            if (typeof openCloseElemt === 'function') {
                                openCloseElemt('nav-mobile');
                            } else {
                                // Fallback nếu hàm không tồn tại
                                mobileNav.classList.remove('show');
                                document.body.style.overflow = 'unset';
                                setTimeout(() => {
                                    if (!mobileNav.classList.contains('show')) {
                                        mobileNav.style.display = 'none';
                                    }
                                }, 350);
                            }
                            
                            // Đợi animation đóng menu xong (350ms) rồi mới mở dropdown
                            setTimeout(function() {
                                // Tìm desktop loginBox và trigger nó
                                const desktopLoginBox = document.querySelector('#js_checkLoginAndSetShow_button .loginBox--loggedIn');
                                if (desktopLoginBox) {
                                    const desktopTrigger = desktopLoginBox.querySelector('.loginBox_trigger');
                                    if (desktopTrigger) {
                                        // Trigger click vào desktop trigger để mở dropdown
                                        desktopTrigger.click();
                                    }
                                }
                            }, 350); // Đợi animation đóng menu (300ms CSS + 50ms buffer)
                        } else {
                            // Nếu menu đã đóng, mở dropdown ngay
                            const desktopLoginBox = document.querySelector('#js_checkLoginAndSetShow_button .loginBox--loggedIn');
                            if (desktopLoginBox) {
                                const desktopTrigger = desktopLoginBox.querySelector('.loginBox_trigger');
                                if (desktopTrigger) {
                                    desktopTrigger.click();
                                }
                            }
                        }
                    });
                }
                return; // Skip phần attach dropdown cho mobile loginBox
            }
            
            attachedLoginBoxes.add(loginBox);
            
            const backdrop = loginBox.querySelector('.loginBox_backdrop');
            const dropdown = loginBox.querySelector('.loginBox_dropdown');
            const trigger = loginBox.querySelector('.loginBox_trigger');
            let scrollPosition = 0;

            // Hàm đóng dropdown
            function closeDropdown() {
                if (window.innerWidth <= 1023) {
                    loginBox.classList.remove('active');
                    // Restore body scroll
                    document.body.style.overflow = '';
                    document.body.style.position = '';
                    document.body.style.top = '';
                    document.body.style.width = '';
                    if (scrollPosition) {
                        window.scrollTo(0, scrollPosition);
                        scrollPosition = 0;
                    }
                }
            }
            
            // Hàm mở dropdown
            function openDropdown() {
                if (window.innerWidth <= 1023) {
                    // QUAN TRỌNG: Đóng tất cả dropdown khác trước khi mở dropdown này
                    document.querySelectorAll('.loginBox--loggedIn.active').forEach(function(otherBox) {
                        if (otherBox !== loginBox) {
                            otherBox.classList.remove('active');
                            // Restore body scroll nếu có
                            document.body.style.overflow = '';
                            document.body.style.position = '';
                            document.body.style.top = '';
                            document.body.style.width = '';
                        }
                    });
                    
                    // Lưu scroll position
                    scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
                    // Block body scroll
                    document.body.style.overflow = 'hidden';
                    document.body.style.position = 'fixed';
                    document.body.style.top = `-${scrollPosition}px`;
                    document.body.style.width = '100%';
                    // Mở dropdown
                    loginBox.classList.add('active');
                }
            }

            // Click vào backdrop để đóng dropdown
            if (backdrop) {
                backdrop.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    closeDropdown();
                });
            }

            // Click vào trigger để toggle dropdown (chỉ trên mobile)
            if (trigger) {
                trigger.addEventListener('click', function(e) {
                    // Chỉ xử lý trên mobile
                    if (window.innerWidth > 1023) return;
                    
                    e.stopPropagation();
                    e.preventDefault();
                    
                    if (loginBox.classList.contains('active')) {
                        closeDropdown();
                    } else {
                        openDropdown();
                    }
                });
            }
            
            // Click vào nút close để đóng dropdown (QUAN TRỌNG: cả desktop và mobile)
            const closeButton = loginBox.querySelector('.loginBox_dropdown_header_close');
            if (closeButton) {
                closeButton.addEventListener('click', function(e) {
                    e.stopPropagation();
                    e.preventDefault();
                    
                    // Desktop: thêm force-close để override hover state và remove active
                    if (window.innerWidth > 1023) {
                        loginBox.classList.remove('active');
                        loginBox.classList.add('force-close');
                    } else {
                        // Mobile: gọi closeDropdown để xử lý đúng (backdrop sẽ tự ẩn khi remove active)
                        closeDropdown();
                    }
                });
            }
            
            // Desktop: remove force-close khi mouse rời khỏi loginBox (để hover lại hoạt động)
            loginBox.addEventListener('mouseleave', function() {
                if (window.innerWidth > 1023) {
                    loginBox.classList.remove('force-close');
                }
            });
            
            // Ngăn scroll events trong dropdown không trigger đóng dropdown
            if (dropdown) {
                // Stop propagation cho scroll events
                dropdown.addEventListener('touchmove', function(e) {
                    e.stopPropagation();
                }, { passive: true });
                
                dropdown.addEventListener('wheel', function(e) {
                    e.stopPropagation();
                }, { passive: true });
            }

            // Click outside để đóng dropdown (chỉ trên mobile)
            let clickHandler = function(e) {
                // Chỉ xử lý trên mobile và khi dropdown đang mở
                if (window.innerWidth <= 1023 && loginBox.classList.contains('active')) {
                    // Không đóng nếu click vào dropdown, trigger, hoặc các element bên trong
                    if (!loginBox.contains(e.target)) {
                        closeDropdown();
                    }
                }
            };
            
            // Sử dụng click event (không dùng touchmove để tránh conflict với scroll)
            document.addEventListener('click', clickHandler);
        });
    }
    
    // Attach events khi DOM ready và sau khi AJAX load
    document.addEventListener('DOMContentLoaded', attachLoginBoxDropdownEvents);
    
    // Gọi lại sau khi AJAX load (sẽ được gọi từ checkLoginAndSetShow)
    if (typeof window.attachLoginBoxDropdownEvents === 'undefined') {
        window.attachLoginBoxDropdownEvents = attachLoginBoxDropdownEvents;
    }
</script>