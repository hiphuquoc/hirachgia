<div class="sortBox">
    <div class="sortBox_left">
        {{-- <!-- sort by -->
        @php
            $dataSort       = config('main_'.config('app.name').'.sort_type');
            $sortBy         = Cookie::get('sort_by') ?? $dataSort[0]['key'];
            $inputSortBy    = null;
            foreach($dataSort as $sortItem){
                if($sortBy==$sortItem['key']) {
                    $inputSortBy    = '<svg><use xlink:href="#'.$sortItem['icon'].'"></use></svg>
                                            <div class="maxLine_1">'.config('data_language_1.'.$language.'.'.$sortItem['key']).'</div>';
                }
            }
        @endphp
        <div class="selectCustom">
            <div class="selectCustom_text maxLine_1">
                {!! config('data_language_1.'.$language.'.sort_by') !!}
            </div>
            <div class="selectCustom_input maxLine_1">
                {!! $inputSortBy !!}
            </div>
            <div class="selectCustom_box">
                @foreach($dataSort as $sortItem)
                    @php
                        $selected = null;
                        if($sortBy==$sortItem['key']) $selected = 'selected';
                    @endphp
                    <div class="selectCustom_box_item {{ $selected }}" onClick="setSortBy('{{ $sortItem['key'] }}')">
                        <svg><use xlink:href="#{{ $sortItem['icon'] }}"></use></svg>
                        {!! config('data_language_1.'.$language.'.'.$sortItem['key']) !!}
                    </div>
                @endforeach
            </div>
        </div> --}}
        <!-- Danh mục -->
        @if(!empty($exchanges)&&$exchanges->isNotEmpty())
            <div class="selectCustom">
                <div class="selectCustom_text maxLine_1">
                    {!! config('data_language_1.'.$language.'.filter_by_category') !!}
                </div>
                <div class="selectCustom_input maxLine_1">
                    @php
                        $nameSelected = config('data_language_1.'.$language.'.all');
                        if($itemSeo->level>1) $nameSelected = $itemSeo->title;
                    @endphp
                    {{ $nameSelected }}
                </div>
                <div class="selectCustom_box">
                    @foreach($exchanges as $exchange)
                        @php
                            $selected           = null;
                            $relationSeo        = $exchange->seos->first();
                            if (!$relationSeo || !$relationSeo->infoSeo) continue;
                            $title              = $relationSeo->infoSeo->level>1 ? $relationSeo->infoSeo->title : config('data_language_1.'.$language.'.all');
                            $urlCurrentClean    = request()->getPathInfo();
                            if('/'.$relationSeo->infoSeo->slug_full==$urlCurrentClean) $selected = 'selected';
                        @endphp
                        <a href="/{{ $relationSeo->infoSeo->slug_full ?? '' }}" class="selectCustom_box_item {{ $selected }}">
                            {{ $title }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
        <!-- icon filter nâng cao -->
        @if(!empty($exchangeTags)&&$exchangeTags->isNotEmpty())
            @php
                $titleAdvancedFilter = config('data_language_1.'.$language.'.advanced_filter');
            @endphp
            <div class="filterAdvanced">
                <div id="js_toggleFilterAdvanced_element" class="filterAdvanced_icon" onclick="toggleFilterAdvanced('js_toggleFilterAdvanced_element');">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true" height="18" class="sm:mr-2 sm:text-slate-400"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                </div>
                {{-- <div class="filterAdvanced_text">
                    {{ $titleAdvancedFilter }}
                </div> --}}
                <div class="filterAdvanced_box">
                    <div class="filterAdvanced_box_title">
                        <span>{{ $titleAdvancedFilter }}</span>
                        <div class="filterAdvanced_box_title_close" onclick="toggleFilterAdvanced('js_toggleFilterAdvanced_element');">
                            <svg><use xlink:href="#icon_close"></use></svg>
                        </div>
                    </div>
                    
                    <div class="filterAdvanced_box_content">
                        @foreach($exchangeTags as $key => $tags)
                            @php
                                $filterName = config('main_'.config('app.name').'.filter.'.$key.'.name');
                                $sortedTags = $tags->sortByDesc(function ($tag) {
                                    return $tag->seo->ordering ?? 0;
                                });
                            @endphp
                            <div class="filterAdvanced_box_content_item">
                                @include('main.exchange.selectCustom', [
                                    'filterName'    => $filterName,
                                    'sortedTags'    => $sortedTags,
                                ])
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

    </div>

    <div class="sortBox_right">
        <div class="sortBox_right_item">
            <!-- số lượng -->
            <span class="quantity maxLine_1">
                <div class="maxLine_1"><span id="js_loadPostForPage_total">{{ $total }}</span> {{ config('data_language_1.'.$language.'.post') }}</div>
            </span> 
        </div>
    </div>
</div>