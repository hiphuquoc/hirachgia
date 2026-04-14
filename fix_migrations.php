<?php
$migrations = [
    '2025_01_15_000001_add_crawl_status_to_company_log_table.php',
    '2025_01_15_100003_add_user_fields_to_post_info_table.php',
    '2025_01_20_200009_add_duration_days_to_post_info_table.php',
    '2025_01_26_000001_remove_type_vip_from_post_info_table.php',
    '2025_01_26_000002_add_pushed_at_to_post_info_table.php',
    '2025_12_23_000001_remove_status_from_post_info_table.php'
];

$dir = __DIR__ . '/database/migrations/';

foreach ($migrations as $file) {
    if (file_exists($dir . $file)) {
        // Đổi tên để chúng chạy sau năm 2025 (ví dụ 2026_01_01_...) để đảm bảo các bảng gốc đã được tạo trước
        $newName = str_replace('2025_', '2026_01_01_', $file);
        rename($dir . $file, $dir . $newName);
    }
}

echo "Đã khắc phục xong thứ tự chạy Migration bị lỗi!\n";
