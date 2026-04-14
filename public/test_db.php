<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

header('Content-Type: text/plain');

$categories = \App\Models\Category::with('seos.infoSeo')->get();
$categoryBlogs = \App\Models\CategoryBlog::with('seos.infoSeo')->get();

echo "=== CATEGORY ===\n";
foreach($categories as $c) {
    echo $c->id . " | ";
    foreach($c->seos as $s) {
        if ($s->infoSeo) echo $s->infoSeo->title . " (" . $s->infoSeo->slug_full . ") ";
    }
    echo "\n";
}

echo "=== CATEGORY BLOG ===\n";
foreach($categoryBlogs as $c) {
    echo $c->id . " | ";
    foreach($c->seos as $s) {
        if ($s->infoSeo) echo $s->infoSeo->title . " (" . $s->infoSeo->slug_full . ") ";
    }
    echo "\n";
}
exit();
