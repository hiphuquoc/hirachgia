@php
    $nameHome   = config('data_language_1.'.$language.'.home');
    $xhtml      = '{
                    "@type": "ListItem",
                    "position": 1,
                    "name": "'.$nameHome.'",
                    "item": "'.config('app.url').'/'.$language.'"
                }';
    $i          = 2;
    // Kiểm tra breadcrumb có tồn tại và là array/collection không
    if (!empty($breadcrumb) && (is_array($breadcrumb) || is_object($breadcrumb))) {
        foreach($breadcrumb as $b){
            $xhtml .= ', ';
            $title  = $b->title ?? $b->seo_title ?? '';
            $slug   = $b->slug_full ?? null;
            $xhtml .= '{
                            "@type": "ListItem",
                            "position": '.$i.',
                            "name": "'.$title.'",
                            "item": "'.config('app.url').'/'.$slug.'"
                        }';
            ++$i;
        }
    }
@endphp
<script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "BreadcrumbList",
        "itemListElement": [
            {!! $xhtml !!}
        ]
    }
</script>
