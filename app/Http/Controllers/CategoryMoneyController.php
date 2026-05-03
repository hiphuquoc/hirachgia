<?php

namespace App\Http\Controllers;

/**
 * Bản rút gọn cho hirachgia: xây nội dung SEO (TOC + ghép seo_content).
 * Các dự án wallsora/zenpot có thêm load wallpaper; dự án này dùng stub getWallpapers để route danh mục không gọi class thiếu.
 */
class CategoryMoneyController extends Controller
{
    /**
     * @param  \Illuminate\Support\Collection|array|null  $contents
     * @param  array<int, array{id: string, name: string, title: string}>  $add
     * @return array{content: string, toc_content: string}
     */
    public static function buildTocContentMain($contents, $language, $add = [])
    {
        if (empty($contents) || count($contents) === 0) {
            return [
                'content' => '',
                'toc_content' => '',
            ];
        }

        $sortedContents = collect($contents)->sortBy('ordering');

        $htmlContent = '';
        foreach ($sortedContents as $content) {
            $htmlContent .= $content->content;
        }

        if (empty(trim($htmlContent))) {
            return [
                'content' => '',
                'toc_content' => '',
            ];
        }

        $dom = new \DOMDocument();
        @$dom->loadHTML(mb_convert_encoding($htmlContent, 'HTML-ENTITIES', 'UTF-8'));

        $dataTocContent = [];
        foreach ($dom->getElementsByTagName('h2') as $i => $heading) {
            $dataId = $heading->getAttribute('id');
            if (empty($dataId)) {
                $dataId = 'randomIdTocContent_' . $i;
                $heading->setAttribute('id', $dataId);
            }

            $dataTocContent[$i] = [
                'id' => $dataId,
                'name' => $heading->nodeName,
                'title' => $heading->textContent,
            ];
        }

        if (!empty($add)) {
            foreach ($add as $value) {
                if (!empty($value['id']) && !empty($value['name']) && !empty($value['title'])) {
                    $dataTocContent[] = [
                        'id' => $value['id'],
                        'name' => $value['name'],
                        'title' => $value['title'],
                    ];
                }
            }
        }

        $xhtml = view('main.template.tocContentMain', [
            'data' => $dataTocContent,
            'language' => $language,
        ])->render();

        $contentHtml = '';
        $body = $dom->getElementsByTagName('body')->item(0);
        if ($body) {
            foreach ($body->childNodes as $child) {
                $contentHtml .= $dom->saveHTML($child);
            }
        } else {
            $contentHtml = $htmlContent;
        }

        return [
            'content' => $contentHtml,
            'toc_content' => $xhtml,
        ];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array{wallpapers: array, total: int, loaded: int}
     */
    public static function getWallpapers($params, $language)
    {
        $loaded = (int) ($params['loaded'] ?? 0);
        $requestLoad = (int) ($params['request_load'] ?? 10);

        return [
            'wallpapers' => [],
            'total' => 0,
            'loaded' => $loaded + $requestLoad,
        ];
    }
}
