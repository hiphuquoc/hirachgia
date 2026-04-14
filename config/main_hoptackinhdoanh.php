<?php

return [
    'author_name'           => 'hoptackinhdoanh.com',
    'founder_name'          => 'hoptackinhdoanh.com',
    'founding'              => '2025-05-30',
    'company_name'          => 'hoptackinhdoanh.com',
    'email'                 => 'hoptackinhdoanhviet@gmail.com',
    'email_report'          => 'hoptackinhdoanhviet@gmail.com',
    'hotline'               => '0968.6171.68',
    'company_full_name'     => 'Công Ty Cổ Phần Công Nghệ & Dịch Vụ Wallsora',
    'company_address'       => 'Đường số 20, Khu đô thị Phú Cường, TP. Rạch Giá, Kiên Giang',
    'company_info'          => 'Giấy chứng nhận đăng ký kinh doanh số GP/no: 1702204052 cấp bởi Sở Kế hoạch và Đầu tư Tỉnh Kiên Giang ngày 20/08/2020',
    'company_description'   => 'Giới thiệu dịch vụ',
    'contacts'          =>  [
                                [
                                    'type'      => 'customer service',
                                    'phone'     => '0968617168'
                                ],
                                [
                                    'type'      => 'technical support',
                                    'phone'     => '0968617168'
                                ],
                                [
                                    'type'      => 'sales',
                                    'phone'     => '0968617168'
                                ]
                            ],
    'logo_main'             => 'https://hoptackinhdoanh.storage.googleapis.com/storage/images/logo-hoptackinhdoanh.webp',
    'products'          => [
        [
            'type'      => 'Product',
            'product'   => 'Thương mại điện tử'
        ]
    ],
    'socials'           => [
        'https://facebook.com/sanhoptackinhdoanh',
        'https://twitter.com/hoptackinhdoanh',
        // 'https://pinterest.com/hoptackinhdoanh',
        // 'https://youtube.com/hoptackinhdoanh'
    ],
    'google_cloud_storage' => [
        // 'default_domain'    => 'https://'.env('GOOGLE_CLOUD_STORAGE_BUCKET').'.storage.googleapis.com/',
        'cdn_domain'        => 'https://'.env('GOOGLE_CLOUD_STORAGE_BUCKET').'.storage.googleapis.com/', /* đường dẫn CDN thiết lập trên google cloud CDN */
        'wallpapers'        => 'wallpapers/',
        'sources'           => 'sources/',
        'freeWallpapers'    => 'freewallpapers/',
        'images'            => 'storage/images/',
        'files'             => 'storage/files/',
        'upload'            => 'storage/upload/',
        'pdfs'              => 'storage/pdfs/', /* Thư mục lưu PDF doanh nghiệp DKKD */
    ],
    'filter'    => [
        'tag'   => [
            'name'  => 'tags',
            'key'   => 'tag',
        ],
        'scale'   => [
            'name'  => 'quy mô',
            'key'   => 'scale',
        ],
        'industry'   => [
            'name'  => 'nghành nghề',
            'key'   => 'industry',
        ],
        'business_type'   => [
            'name'  => 'loại hình kinh doanh',
            'key'   => 'business_type',
        ],
        'partner_type'   => [
            'name'  => 'loại hình đối tác',
            'key'   => 'partner_type',
        ],
        'fund_type'   => [
            'name'  => 'Loại hình quỹ',
            'key'   => 'fund_type',
        ],
        'fund_land'   => [
            'name'  => 'loại bất động sản',
            'key'   => 'fund_land',
        ],
        'stage'   => [
            'name'  => 'giai đoạn',
            'key'   => 'stage',
        ],
        'update_time'   => [
            'name'  => 'thời gian',
            'key'   => 'update_time',
        ],
    ],
    'view_by' => [
        [
            'icon'      => 'icon_gift',
            'key'       => 'each_set'
        ],
        [
            'icon'      => 'icon_star',
            'key'       => 'each_image'
        ]
    ],
    'cache'     => [
        'extension'     => 'html',
        'folderSave'    => 'public/caches/',
        // 'folderSave'    => 'storage/caches/', /* lưu trên google cloud */
        'disk'          => 'local',
    ],
    'main.password_user_default' => 'hitourVN@mk123',
    'category_type' => [
        [
            'key' => 'category_info', /* mặc định nằm ở trên */
            'key_filter_language'   => 'filter_by_themes',
            'name' => 'Chủ đề'
        ],
        [
            'key' => 'style_info',
            'key_filter_language'   => 'filter_by_styles',
            'name' => 'Phong cách'
        ],
        [
            'key' => 'event_info',
            'key_filter_language'   => 'filter_by_events',
            'name' => 'Sự kiện'
        ]
    ],
    'sort_type' => [
        [
            'icon'      => 'icon_star',
            'key'       => 'propose',
        ],
        [
            'icon'      => 'icon_arrow_down',
            'key'       => 'newest',
        ],
        [
            'icon'      => 'icon_arrow_up',
            'key'       => 'oldest',
        ]
    ],
    'feeling_type'  => [
        [
            'icon'          => 'icon_vomit_2',
            'icon_unactive' => 'icon_vomit_2_unactive',
            'key'           => 'vomit',
            'name'          => 'Ói',
            'en_name'       => 'Vomit'
        ],
        [
            'icon'      => 'icon_not_like_2',
            'icon_unactive' => 'icon_not_like_2_unactive',
            'key'       => 'notlike',
            'name'      => 'Không thích',
            'en_name'   => 'Not like'
        ],
        [
            'icon'      => 'icon_haha_2',
            'icon_unactive' => 'icon_haha_2_unactive',
            'key'       => 'haha',
            'name'      => 'Haha',
            'en_name'   => 'Haha'
        ],
        [
            'icon'      => 'icon_heart_2',
            'icon_unactive' => 'icon_heart_2_unactive',
            'key'       => 'heart',
            'name'      => 'Thả tim',
            'en_name'   => 'Heart'
        ]
    ],
    'auto_fill' => [
        'alt'   => [
            'vi'    => 'Hình nền điện thoại',
            'en'    => 'Phone wallpaper'
        ],
        'slug'  => [
            'vi'    => 'tag-hinh-nen-dien-thoai',
            'en'    => 'tag-phone-wallpaper'
        ]
    ],
    'url_free_wallpaper_category'   => [
        'hinh-nen-dien-thoai-mien-phi', 'free-phone-wallpapers', 'fonds-d-ecran-pour-telephones-gratuit', 'fondos-de-pantalla-para-telefonos-gratuito', '手机壁纸免费', 'обои-для-телефона-бесплатно', '無料携帯電話の壁紙', 'wallpaper-ponsel-gratis', '무료-휴대폰-배경화면', 'फोन-वॉलपेपर-मुफ्त', 'ফোন-ওয়ালপেপার-বিনা-মূল্যে', 'फोन-वॉलपेपर-मोफत', 'தொலைபேசி-வால்பேப்பர்கள்-இலவசம்', 'ఫోన్-వాల్పేపర్లు-నివ్వు', 'مفت-فون-وال-پیپرز', 'ફોન-વોલપેપર્સ-મફત', 'wallpaper-hp-gratis', 'kertas-dinding-telefon-percuma', 'วอลเปเปอร์โทรศัพท์ฟรี', 'مجاني-خلفيات-الهاتف', 'رایگان-تصاویر-زمینه-تلفن', 'handy-hintergründe-kostenlos', 'telefon-duvar-kağıtları-ücretsiz', 'sfondi-per-telefono-gratuito', 'tapety-na-telefon-darmowy', 'шпалери-для-телефону-безкоштовно', 'telefoon-achtergronden-gratis', 'ταπετσαρίες-για-τηλέφωνα-δωρεάν', 'telefon-hatterkepek-ingyenes', 'tapety-na-telefon-zdarma', 'tapete-pentru-telefon-gratuit', 'tapety-na-telefon-zadarmo', 'მობილური-ტელეფონის-ფონები-უფასოდ', 'חינם-טפטים-לטלפונים', 'telefon-fon-rasmlari-bepul', 'papeis-de-parede-para-telefones-gratuito', 'mga-wallpaper-ng-telepono-libre', 'telefon-bakgrunder-gratis', 'telefon-bakgrunner-gratis', 'puhelimen-taustakuvat-ilmainen', 'telefon-baggrunde-gratis', 'ഫോണിന്റെ-വാൾപേപ്പറുകൾ-സൗജന്യം', 'телефонни-тапети-безплатно', 'телефон-обои-акысыз', 'позадине-за-телефон-бесплатно', 'tālruņu-fona-attēli-bezmaksas', 'telefonų-fono-paveikslėliai-nemokamas', 'ozadje-za-telefon-brezplačno', 'утасны-ханын-зураг-үнэгүй',
    ],
    'url_confirm_page'   => [
        'xac-nhan', 'confirm', 'commande', 'confirmacion', '订单确认', 'आदेश-की-पुष्टि', 'অর্ডার-নিশ্চিতকরণ', 'आदेश-पुष्टी', 'ஆணை-உறுதிப்படுத்தல்', 'ఆర్డర్-నిర్ధారణ', 'آرڈر-کی-تصدیق', 'આદેશ-પુષ્ટિ', '注文確認', '주문-확인', 'konfirmasi-pesanan', 'pengesahan-pesanan', 'การยืนยันคำสั่งซื้อ', 'підтвердження-замовлення', 'bestelbevestiging', 'επιβεβαίωση-παραγγελίας', 'rendeles-megerősitese', 'potvrzeni-objednavky', 'confirmarea-comenzii', 'potvrdenie-objednavky', 'წარდგინების-დადასტურება', 'אישור-הזמנה', 'buyurtma-tasdiqlash', 'confirmaçao-de-pedido', 'تأكيد-الطلب', 'تأیید-سفارش', 'подтверждение-заказа', 'bestellbestätigung', 'sipariş-onayı', 'conferma-dell-ordine', 'potwierdzenie-zamowienia', 'konfirmasi-pesanan-id', 'kumpirmasyon-ng-order', 'beställningsbekräftelse', 'ordrebekreftelse', 'tilauksen-vahvistus', 'ordrebekræftelse', 'ഓർഡർ-സ്ഥിരീകരണം', 'потвърждение-на-поръчка', 'заказды-тастыктоо', 'potvrda-narudžbine', 'pasūtījuma-apstiprinājums', 'užsakymo-patvirtinimas', 'potrditev-naročila', 'захиалга-баталгаажуулалт',
    ],
    'url_cart_page'   => [
        'gio-hang', 'shopping-cart', 'panier', 'carrito-de-compras', '购物车', 'शॉपिंग-कार्ट', 'শপিং-কার্ট', 'खरेदी-गाडी', 'ஷாப்பிங்-கார்ட்', 'షాపింగ్-కార్ట్', 'خریداری-کی-ٹوکری', 'ખરીદીટર', 'ショッピングカート', '장바구니', 'keranjang-belanja', 'troli-pembelian', 'ตะกร้าสินค้า', 'кошик', 'winkelwagentje', 'καλάθι', 'bevasarlo-kosar', 'nakupni-košik', 'coș-de-cumparaturi', 'nakupny-košik', 'შოპინგის-კალათ', 'עגלת-קניות', 'savat', 'carrinho-de-compras', 'عربة-التسوق', 'سبد-خرید', 'корзина', 'warenkorb', 'alışveriş-sepeti', 'carrello', 'koszyk', 'keranjang-belanja-id', 'cart-ng-pamimili', 'kundvagn', 'handlekurv', 'ostoskori', 'indkøbskurv', 'ഷോപ്പിംഗ്-കാർട്ട്', 'количка', 'дүкөн-арабасы', 'корпа-за-куповину', 'iepirkumu-grozs', 'pirkinių-krepšelis', 'nakupovalna-košarica', 'сагс',
    ],
    'tool_translate'    => [
        'ai', 'google_translate'
    ],
    'ai_version'    => [ /* vesion đầu tiên được mặc định dùng ở các trường hợp không quy định */
        'qwen-max', 'qwen-plus', 'qwen-turbo', 'gpt-4o', 'gpt-4o-mini', 'o1', 'o1-mini', 'o3-mini', 'deepseek-ai/DeepSeek-R1', 'deepseek-ai/DeepSeek-V3'
    ],
    'percent_discount_default'  => '0.4', /* hệ số giá mặc định khi không lấy được thông tin GPS và IP của khách hàng */
    'status_check_translate_of_page'    => [
        0 => [
            'notes'     => 'Chưa kiểm tra',
            'color'     => '',
        ],
        1 => [
            'notes'     => 'Đã báo cập nhật',
            'color'     => '#D9DFC6',
        ],
        2 => [
            'notes'     => 'Cập nhật thất bại',
            'color'     => '#FFF2C2',
        ],
    ],
    'view_mode' => [
        /* phần tử đầu tiên mặc định */
        [
            'key'  => 'light',
            'icon'  => 'icon_view_mode_light',
        ],
        [
            'key'   => 'gray',
            'icon'  => 'icon_view_mode_gray',
        ],
        // [
        //     'key'   => 'sepia',
        //     'icon'  => 'icon-light',
        // ],
        [
            'key'   => 'dark',
            'icon'  => 'icon_view_mode_dark',
        ]
    ],
    'sign'  => [
        'new' => [
            'name'  => 'mới',
            'key'   => 'new',
            'color' => 'C62E2E',
        ],
        'hot' => [
            'name'  => 'hot',
            'key'   => 'hot',
            'color' => 'F4631E',
        ],
    ],
    'paginate'  => [
        'per_page'  => 20,
    ],
    'post_status'   => [
        0 => [
            'name'  => 'draft',
            'key'   => 'draft',
        ],
        1 => [
            'name'  => 'pending',
            'key'   => 'pending',
        ],
        2 => [
            'name'  => 'published',
            'key'   => 'published',
        ],
        3 => [
            'name'  => 'rejected',
            'key'   => 'rejected',
        ],
        4 => [
            'name'  => 'expired',
            'key'   => 'expired',
        ],
    ],
    'post_type_vip'   => [
        0 => [
            'name'  => 'thường',
            'key'   => 0,
        ],
        1 => [
            'name'  => 'VIP bạc',
            'key'   => 1,
        ],
        2 => [
            'name'  => 'VIP vàng',
            'key'   => 2,
        ],
        3 => [
            'name'  => 'VIP kim cương',
            'key'   => 3,
        ],
        4 => [
            'name'  => 'Nổi bật',
            'key'   => 4,
        ],
        5 => [
            'name'  => 'Nổi bật',
            'key'   => 5,
        ],
    ],
    'post_ribbon'   => [
        0 => [
            'name'  => 'Không áp dụng',
            'key'   => 0,
            'image' => '',
        ],
        1 => [
            'name'  => 'An toàn',
            'key'   => 1,
            'image' => 'https://hoptackinhdoanh.storage.googleapis.com/storage/images/ribbon-safe-2.webp',
        ],
        2 => [
            'name'  => 'Đề xuất',
            'key'   => 2,
            'image' => 'https://hoptackinhdoanh.storage.googleapis.com/storage/images/ribbon-safe-2.webp',
        ],
    ],
    'post_name_default' => "Người đăng",
    'company_type_vip'   => [
        0 => [
            'name'  => 'Hồ sơ thường',
            'key'   => 0,
        ],
        1 => [
            'name'  => 'VIP thật',
            'key'   => 1,
        ],
        2 => [
            'name'  => 'VIP mồi',
            'key'   => 2,
        ],
    ],

    // Giá nâng cấp DN Vàng
    'company_gold_upgrade_price' => 280000, // 280k VNĐ

    // Menu người dùng - Đồng bộ giữa sidebar và dropdown header
    'user_menu' => [
        'management' => [
            'title' => 'Quản lý',
            'items' => [
                // [
                //     'label' => 'Trang tổng quan',
                //     'route' => 'user.dashboard.index',
                //     'svg' => '<path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>',
                // ],
                [
                    'label' => 'Tin đăng của tôi',
                    'route' => 'user.posts.index',
                    'svg' => '<path d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>',
                    'badge_callback' => 'pending_posts_count',
                ],
                [
                    'label' => 'Thống kê chi tiết',
                    'route' => 'user.analytics.index',
                    'svg' => '<path d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>',
                ],
                [
                    'label' => 'Ví tiền',
                    'route' => 'user.wallet.index',
                    'svg' => '<path d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3"/>',
                    'show_balance' => true,
                ],
            ],
        ],
        'company' => [
            'title' => 'Doanh nghiệp',
            'items' => [
                [
                    'label' => 'Quản lí DN',
                    'route' => 'user.company-management.index',
                    'svg' => '<path d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75H21m-3.75 3.75H21m-3.75-7.5H21m-9-3.75H9m-.75 3.75H9m-.75 3.75H9m-.75-7.5H9"/>',
                    'badge_callback' => 'pending_company_upgrade_count',
                ],
                [
                    'label' => 'Nâng cấp DN Vàng',
                    'route' => 'user.company-upgrade.index',
                    'svg' => '<path d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z"/>',
                ],
            ],
        ],
        'support' => [
            'title' => 'Hỗ trợ & Dịch vụ',
            'items' => [
                [
                    'label' => 'Bảng giá tin đăng',
                    'route' => 'user.pricing.index',
                    'icon' => 'icon_money_bill_wave',
                    'svg' => '<path d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>',
                    'external' => false,
                    'highlight' => true,
                ],
                [
                    'label' => 'Dịch vụ viết tin',
                    'route' => 'user.writing-service.index',
                    'icon' => 'icon_pen_nib',
                    'svg' => '<path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"/>',
                    'external' => false,
                    'tag' => 'HOT',
                ],
            ],
        ],
        'account' => [
            'title' => 'Tài khoản',
            'items' => [
                [
                    'label' => 'Thông tin cá nhân',
                    'route' => 'user.account.profile',
                    'svg' => '<path d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>',
                    'show_in_dropdown' => false, // Không hiển thị trong dropdown headerTop
                ],
                [
                    'label' => 'Đổi mật khẩu',
                    'route' => 'user.account.changePassword',
                    'svg' => '<path d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>',
                    'show_in_dropdown' => false, // Không hiển thị trong dropdown headerTop
                ],
                [
                    'label' => 'Đăng xuất',
                    'route' => 'admin.logout',
                    'svg' => '<path d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>',
                    'show_in_dropdown' => false, // Không hiển thị trong dropdown headerTop (đã có hardcoded)
                    'is_logout' => true, // Đánh dấu đây là nút đăng xuất
                ],
            ],
        ],
    ],
];