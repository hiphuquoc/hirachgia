<?php

$source = dirname(__DIR__) . '/hoptackinhdoanh.dev';
$dest = __DIR__;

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

// 1. Copy All Migrations except standard Laravel core migrations
$core_migrations = [
    '2014_10_12_000000_create_users_table.php',
    '2014_10_12_100000_create_password_resets_table.php',
    '2019_08_19_000000_create_failed_jobs_table.php',
    '2019_12_14_000001_create_personal_access_tokens_table.php',
    '2023_02_27_111628_create_jobs_table.php',
    '2024_08_14_123102_add_indexes_to_seo_table.php'
];

$dir = opendir("$source/database/migrations");
while (false !== ($file = readdir($dir))) {
    if (($file != '.') && ($file != '..') && !in_array($file, $core_migrations)) {
        copy("$source/database/migrations/$file", "$dest/database/migrations/$file");
    }
}
closedir($dir);

// 2. Copy Extracted App folders completely to prevent resolving errors
copy_dir("$source/app/Models", "$dest/app/Models");
copy_dir("$source/app/Repositories", "$dest/app/Repositories");
copy_dir("$source/app/Jobs", "$dest/app/Jobs");
copy_dir("$source/app/Mail", "$dest/app/Mail");
copy_dir("$source/app/Rules", "$dest/app/Rules");
copy_dir("$source/app/Traits", "$dest/app/Traits");

// 3. Controllers
$controllers = ['HomeController.php', 'RoutingController.php', 'SettingController.php'];
foreach ($controllers as $c) {
    if (file_exists("$source/app/Http/Controllers/$c")) copy("$source/app/Http/Controllers/$c", "$dest/app/Http/Controllers/$c");
}
copy_dir("$source/app/Http/Controllers/Admin", "$dest/app/Http/Controllers/Admin");

// Copy Auth Controllers for Login
copy_dir("$source/app/Http/Controllers/Auth", "$dest/app/Http/Controllers/Auth");

// 4. Routes
if (file_exists("$source/routes/admin.php")) copy("$source/routes/admin.php", "$dest/routes/admin.php");
copy("$source/routes/web.php", "$dest/routes/web.php");

// 5. Views
copy_dir("$source/resources/views/admin", "$dest/resources/views/admin");
copy_dir("$source/resources/views/auth", "$dest/resources/views/auth");
copy_dir("$source/resources/views/main", "$dest/resources/views/main");
copy_dir("$source/resources/views/layouts", "$dest/resources/views/layouts");
copy_dir("$source/resources/views/components", "$dest/resources/views/components");

// 6. Config, CSS/JS & Builders
copy_dir("$source/resources/sources", "$dest/resources/sources"); // VERY IMPORTANT - Vite inputs from here
copy_dir("$source/resources/css", "$dest/resources/css");
copy_dir("$source/resources/js", "$dest/resources/js");
copy_dir("$source/resources/sass", "$dest/resources/sass");

$rootFiles = ['vite.config.js', 'webpack.mix.js', 'package.json', 'composer.json'];
foreach ($rootFiles as $f) {
    if (file_exists("$source/$f")) copy("$source/$f", "$dest/$f");
}

// Also copy custom configuration files
$core_configs = ['app.php', 'auth.php', 'broadcasting.php', 'cache.php', 'cors.php', 'database.php', 'hashing.php', 'logging.php', 'mail.php', 'queue.php', 'sanctum.php', 'services.php', 'session.php', 'view.php'];

$configDir = opendir("$source/config");
while (false !== ($file = readdir($configDir))) {
    if (($file != '.') && ($file != '..')) {
        if (!in_array($file, $core_configs)) {
            copy("$source/config/$file", "$dest/config/$file");
        }
    }
}
closedir($configDir);

// 7. Core folders
copy_dir("$source/app/Helpers", "$dest/app/Helpers");
copy_dir("$source/app/Services", "$dest/app/Services");

// 8. Public items
copy_dir("$source/public/admin", "$dest/public/admin");
copy_dir("$source/public/assets", "$dest/public/assets");
copy_dir("$source/public/css", "$dest/public/css");
copy_dir("$source/public/js", "$dest/public/js");
copy_dir("$source/public/fonts", "$dest/public/fonts");
copy_dir("$source/public/images", "$dest/public/images");

echo "\nCompleted advanced copy: Included sources/, Composer packages for GCS Images, Redirect logic, Admin Login Views, Models.\n";
