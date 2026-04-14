@if(!empty($exchanges)&&$exchanges->isNotEmpty())
    @foreach($exchanges as $exchange)
        @foreach($exchange->seos as $seo)
            @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language)
                @php
                    $selected       = null;
                    $title          = $seo->infoSeo->level==1 ? 'Tất cả' : $seo->infoSeo->title;
                @endphp
                <!-- trường hợp của exchange_tag -->
                @if(!empty($item->seo->type)&&$item->seo->type=='exchange_tag')
                    @php
                        if(!empty(request()->get('exchange_info'))) {
                            if(request()->get('exchange_info')==$exchange->id) $selected = 'selected';
                        } else {
                            // không có exchange_tag thì selected tất cả
                            if(!empty($exchange->seo->level==1)) $selected = 'selected';
                        }
                    @endphp
                    <a href="/{{ $itemSeo->slug_full ?? null }}?exchange_info={{ $exchange->id ?? 0 }}" class="mainContentBox_filter_item {{ $selected }}">{{ $title }}</a>
                @else
                    @php
                        $lastSegment    = basename(url()->current());
                        if(!empty($seo->infoSeo->slug)&&$seo->infoSeo->slug==$lastSegment) $selected = 'selected';
                    @endphp
                    <a href="/{{ $seo->infoSeo->slug_full ?? null }}" class="mainContentBox_filter_item {{ $selected }}">{{ $title }}</a>
                @endif
                @break
            @endif
            
        @endforeach
    @endforeach
@endif
<div class="mainContentBox_filter_item textCound">{{ $posts->total() }} tin đăng</div>