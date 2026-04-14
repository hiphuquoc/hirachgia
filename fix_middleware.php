<?php
$source = dirname(__DIR__) . '/hoptackinhdoanh.dev/app/Http/Middleware';
$dest = __DIR__ . '/app/Http/Middleware';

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

copy_dir($source, $dest);
echo "Đã chép toàn bộ thư mục Middleware sang dự án mới!\n";
