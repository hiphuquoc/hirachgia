<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

header('Content-Type: text/plain');

$cats = \App\Models\CategoryPlace::with('seos.infoSeo')->get();
echo "CategoryPlace count: " . $cats->count() . "\n";
foreach($cats as $c) {
    echo $c->id . " | ";
    foreach($c->seos as $s) {
        if ($s->infoSeo) echo $s->infoSeo->title . "\n";
    }
}

$cats2 = \App\Models\Category::with('seos.infoSeo')->get();
echo "\nCategory count: " . $cats2->count() . "\n";
foreach($cats2 as $c) {
    echo $c->id . " | ";
    foreach($c->seos as $s) {
        if ($s->infoSeo) echo $s->infoSeo->title . "\n";
    }
}
exit();
