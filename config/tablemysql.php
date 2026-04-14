<?php

return [
    'tag_info' => [
        'model_name' => 'Tag',
        'table' => 'tag_info',
        'seo_relation' => 'relation_seo_tag_info',
        'sitemap' => true,
    ],
    'category_info' => [
        'model_name' => 'Category',
        'table' => 'category_info',
        'seo_relation' => 'relation_seo_category_info',
        'sitemap' => true,
    ],
    'style_info' => [
        'model_name' => 'Category',
        'table' => 'style_info',
        'seo_relation' => 'relation_seo_style_info',
        'sitemap' => false,
    ],
    'event_info' => [
        'model_name' => 'Category',
        'table' => 'event_info',
        'seo_relation' => 'relation_seo_event_info',
        'sitemap' => false,
    ],
    'page_info' => [
        'model_name' => 'Page',
        'table' => 'page_info',
        'seo_relation' => 'relation_seo_page_info',
        'sitemap' => true,  
    ],
    'category_blog' => [
        'model_name' => 'CategoryBlog',
        'table' => 'category_blog',
        'seo_relation' => 'relation_seo_category_blog',
        'sitemap' => true,
    ],
    'blog_info' => [
        'model_name' => 'Blog',
        'table' => 'blog_info',
        'seo_relation' => 'relation_seo_blog_info',
        'sitemap' => true,
    ],
    'category_place' => [
        'model_name' => 'CategoryPlace',
        'table' => 'category_place',
        'seo_relation' => 'relation_seo_category_place',
        'sitemap' => true,
    ],
    'place_info' => [
        'model_name' => 'Place',
        'table' => 'place_info',
        'seo_relation' => 'relation_seo_place_info',
        'sitemap' => true,
    ],
    'exchange_info' => [
        'model_name' => 'Exchange',
        'table' => 'exchange_info',
        'seo_relation' => 'relation_seo_exchange_info',
        'sitemap' => true,
    ],
    'exchange_tag' => [
        'model_name' => 'ExchangeTag',
        'table' => 'exchange_tag',
        'seo_relation' => 'relation_seo_exchange_tag',
        'sitemap' => true,
    ],
    'post_info' => [
        'model_name' => 'Post',
        'table' => 'post_info',
        'seo_relation' => 'relation_seo_post_info',
        'sitemap' => true,
    ],
    'company_info' => [
        'model_name' => 'Company',
        'table' => 'company_info',
        'seo_relation' => 'relation_seo_company_info',
        'sitemap' => true,
    ],
    'company_province' => [
        'model_name' => 'CompanyProvince',
        'table' => 'company_province',
        'seo_relation' => 'relation_seo_company_province',
        'sitemap' => true,
    ],
    'company_industry' => [
        'model_name' => 'CompanyIndustry',
        'table' => 'company_industry',
        'seo_relation' => 'relation_seo_company_industry',
        'sitemap' => true,
    ],
    'company_time' => [
        'model_name' => 'CompanyTime',
        'table' => 'company_time',
        'seo_relation' => 'relation_seo_company_time',
        'sitemap' => true,
    ],
];