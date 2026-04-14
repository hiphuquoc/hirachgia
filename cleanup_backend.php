<?php

$source = dirname(__DIR__) . '/hoptackinhdoanh.dev';
$dest = __DIR__;

// 1. Khắc phục lỗi thiếu Trait Permissions
function copy_dir($src, $dst) {
    if (!is_dir($src)) return;
    @mkdir($dst, 0755, true);
    $dir = opendir($src);
    while (false !== ($file = readdir($dir))) {
        if (($file != '.') && ($file != '..')) {
            if (is_dir($src . '/' . $file)) {
                copy_dir($src . '/' . $file, $dst . '/' . $file);
            } else {
                copy($src . '/' . $file, $dst . '/' . $file);
            }
        }
    }
    closedir($dir);
}

// Chép thư mục Permissions sang hirachgia.dev
copy_dir("$source/app/Permissions", "$dest/app/Permissions");

// 2. Dọn dẹp Migration và Model rác (company, wallet, bán hàng, package, workflow, post_info v.v)
$keywords = ['company', 'wallet', 'deposit', 'discount', 'payment', 'product', 'order', 'cart', 'post_package', 'crawl', 'tracking', 'transaction', 'invoice', 'workflow', 'social_media', 'post_info', 'post_contact', 'post_content', 'post_attachment', 'post_tracking', 'exchange', 'check_translate', 'faq'];

// Quét thư mục Migrations
$migrationDir = "$dest/database/migrations/";
if (is_dir($migrationDir)) {
    $dir = opendir($migrationDir);
    while (false !== ($file = readdir($dir))) {
        if ($file != '.' && $file != '..') {
            foreach ($keywords as $kw) {
                if (stripos($file, $kw) !== false) {
                    unlink($migrationDir . $file); // Xóa file
                    break;
                }
            }
        }
    }
    closedir($dir);
}

// Quét thư mục Models (Tùy chọn, để code Admin gọn gàng)
$modelDir = "$dest/app/Models/";
if (is_dir($modelDir)) {
    $dir = opendir($modelDir);
    while (false !== ($file = readdir($dir))) {
        if ($file != '.' && $file != '..') {
            foreach ($keywords as $kw) {
                if (stripos($file, $kw) !== false) {
                    unlink($modelDir . $file); // Xóa Model thừa
                    break;
                }
            }
        }
    }
    closedir($dir);
}

echo "Thành công! Đã chép xong Permissions và Tự động quét sạch các Bảng Company/Wallet/Sales.\n";
