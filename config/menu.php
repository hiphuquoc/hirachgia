<?php
return [
    'left-menu-admin'   => [
        [
            'name'      => 'Trang (Pages)',
            'route'     => 'admin.page.list',
            'icon'      => '<i class="fa-regular fa-file-lines"></i>',
        ],
        [
            'name'      => 'Quản trị Blog',
            'route'     => '',
            'icon'      => '<i class="fa-solid fa-blog"></i>',
            'child'     => [
                [
                    'name'  => '1. Chuyên mục (Category)',
                    'route' => 'admin.categoryBlog.list',
                    'icon'  => '<i data-feather=\'circle\'></i>'
                ],
                [
                    'name'  => '2. Bài viết (Posts)',
                    'route' => 'admin.blog.list',
                    'icon'  => '<i data-feather=\'circle\'></i>'
                ],
                
            ]
        ],
        [
            'name'      => 'Quản lý Địa Điểm',
            'route'     => '',
            'icon'      => '<i class="fa-solid fa-map-location-dot"></i>',
            'child'     => [
                [
                    'name'  => '1. Danh mục (Category)',
                    'route' => 'admin.categoryPlace.list',
                    'icon'  => '<i data-feather=\'circle\'></i>'
                ],
                [
                    'name'  => '2. Địa điểm (Places)',
                    'route' => 'admin.place.list',
                    'icon'  => '<i data-feather=\'circle\'></i>'
                ],
                
            ]
        ],
        [
            'name'      => 'Quản lý Ảnh',
            'route'     => 'admin.image.list',
            'icon'      => '<i class="fa-regular fa-images"></i>',
        ],
        [
            'name'      => 'Cấu hình chung',
            'route'     => '',
            'icon'      => '<i class="fa-solid fa-gear"></i>',
            'child'     => [
                [
                    'name'  => '1. Header / Top',
                    'route' => 'admin.headerTop.list',
                    'icon'  => '<i data-feather=\'circle\'></i>'
                ],
                [
                    'name'  => '2. Slider Trang chủ',
                    'route' => 'admin.slider.list',
                    'icon'  => '<i data-feather=\'circle\'></i>'
                ]
            ]
        ],
        [
            'name'      => 'Công cụ SEO',
            'route'     => '',
            'icon'      => '<i class="fa-solid fa-screwdriver-wrench"></i>',
            'child'     => [
                [
                    'name'  => '1. Điều hướng 301 (Redirect)',
                    'route' => 'admin.redirect.list',
                    'icon'  => '<i data-feather=\'circle\'></i>'
                ],
            ]
        ],
        [
            'name'      => 'Tích hợp AI',
            'route'     => '',
            'icon'      => '<i class="fa-solid fa-robot"></i>',
            'child'     => [
                [
                    'name'  => '1. Quản lý Mẫu lệnh (Prompt)',
                    'route' => 'admin.prompt.list',
                    'icon'  => '<i data-feather=\'circle\'></i>'
                ],
                [
                    'name'  => '2. API AI Cấu hình',
                    'route' => 'admin.apiai.list',
                    'icon'  => '<i data-feather=\'circle\'></i>'
                ]
            ]
        ]
    ]
];