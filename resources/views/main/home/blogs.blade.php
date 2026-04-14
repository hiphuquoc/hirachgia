@if(!empty($blogs)&&$blogs->isNotEmpty())
    <div class="sectionBox">
        <div class="container">
            <div class="sectionBox_title">
                <h2>Bản tin mới nhất</h2>
            </div>
            <!-- box danh sách dự án -->
            <div class="sectionBox_box">
                <div class="blogHomeBox">
                    <div class="blogHomeBox_list">
                        @foreach($blogs as $blog)
                            @foreach($blog->seos as $seo)
                                @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language)
                                    @php
                                        $title      = $seo->infoSeo->title ?? '';
                                        $url        = config('app.url').'/'.$seo->infoSeo->slug_full;
                                        $imageMini  = \App\Helpers\Image::getUrlImageMiniByUrlImage($blog->seo->image);
                                        $imageSmall = \App\Helpers\Image::getUrlImageSmallByUrlImage($blog->seo->image);
                                        $imageLarge = \App\Helpers\Image::getUrlImageLargeByUrlImage($blog->seo->image);
                                    @endphp
                                    
                                    <a href="{{ $url }}" class="blogHomeBox_list_firstItem">
                                        <div class="blogHomeBox_list_firstItem_image">
                                            <picture>
                                                <source media="(max-width: 577px)" srcset="{{ $imageSmall }}">
                                                <img 
                                                    class="lazyload" 
                                                    src="{{ $imageMini }}" 
                                                    data-src="{{ $imageLarge }}" 
                                                    alt="{{ $title }}" 
                                                    title="{{ $title }}" 
                                                    loading="lazy" 
                                                />
                                            </picture>
                                        </div>
                                        <div class="blogHomeBox_list_firstItem_content">
                                            <div class="blogHomeBox_list_firstItem_content_title maxLine_3">
                                                <h3>{{ $title }}</h3>
                                            </div>
                                            <div class="blogHomeBox_list_firstItem_content_tags">
                                                <div class="blogHomeBox_list_firstItem_content_tags_item">
                                                    <svg><use xlink:href="#icon_clock_bold"></use></svg>
                                                    {{ date('d \t\h\á\n\g m, Y', strtotime($seo->infoSeo->created_at)) }}
                                                </div>
                                                {{-- <div class="blogHomeBox_list_firstItem_content_tags_item maxLine_1">
                                                    <svg style="transform: scale(1.15)"><use xlink:href="#icon_eye_bold"></use></svg>
                                                    <div>{{ \App\Helpers\Number::formatViews($blog->viewed) }}</div>
                                                </div> --}}
                                            </div>
                                            <div class="blogHomeBox_list_firstItem_content_desc maxLine_5">
                                                {!! !empty($seo->infoSeo->contents[0]->content) ? strip_tags($seo->infoSeo->contents[0]->content) : '' !!}
                                            </div>
                                        </div>
                                    </a>
                                    
                                    @break
                                @endif
                            @endforeach
                            @break
                        @endforeach
                        <div class="blogHomeBox_list_box">
                        @foreach($blogs->skip(1) as $blog)
                            @if($loop->index==6) 
                                @break
                            @endif
                            @foreach($blog->seos as $seo)
                                @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language)
                                    @php
                                        $title      = $seo->infoSeo->title ?? '';
                                        $url        = config('app.url').'/'.$seo->infoSeo->slug_full;
                                    @endphp

                                     <a href="{{ $url }}" class="blogHomeBox_list_box_item">
                                        <div class="blogHomeBox_list_box_item_title">
                                            <h3 class="maxLine_2">{{ $title }}</h3>
                                        </div>
                                        <div class="blogHomeBox_list_box_item_tags">
                                            <div class="blogHomeBox_list_box_item_tags_item">
                                                <svg><use xlink:href="#icon_clock_bold"></use></svg>
                                                {{ date('d \t\h\á\n\g m, Y', strtotime($seo->infoSeo->created_at)) }}
                                            </div>
                                            {{-- <div class="blogHomeBox_list_box_item_tags_item">
                                                <svg style="transform: scale(1.15)"><use xlink:href="#icon_eye_bold"></use></svg>
                                                <div>{{ \App\Helpers\Number::formatViews($blog->viewed) }}</div>
                                            </div> --}}
                                        </div>
                                    </a>
                                    
                                    @break
                                @endif
                            @endforeach
                        @endforeach
                        </div>
                    </div>
                    <div class="blogHomeBox_grid">
                        @foreach($blogs->skip(7) as $blog)
                            @foreach($blog->seos as $seo)
                                @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language)
                                    @php
                                        $title      = $seo->infoSeo->title ?? '';
                                        $url        = config('app.url').'/'.$seo->infoSeo->slug_full;
                                        $imageMini  = \App\Helpers\Image::getUrlImageMiniByUrlImage($blog->seo->image);
                                        $imageSmall = \App\Helpers\Image::getUrlImageSmallByUrlImage($blog->seo->image);
                                        $imageLarge = \App\Helpers\Image::getUrlImageLargeByUrlImage($blog->seo->image);
                                    @endphp

                                    <a href="{{ $url }}" class="blogHomeBox_grid_item">
                                        <div class="blogHomeBox_grid_item_image">
                                            <picture>
                                                <source media="(max-width: 577px)" srcset="{{ $imageSmall }}">
                                                <img 
                                                    class="lazyload" 
                                                    src="{{ $imageMini }}" 
                                                    data-src="{{ $imageLarge }}" 
                                                    alt="{{ $title }}" 
                                                    title="{{ $title }}" 
                                                    loading="lazy" 
                                                />
                                            </picture>
                                        </div>
                                        <div class="blogHomeBox_grid_item_content">
                                            <div class="blogHomeBox_grid_item_content_title">
                                                <h3 class="maxLine_3">{{ $title }}</h3>
                                            </div>
                                            <div class="blogHomeBox_grid_item_content_tags">
                                                <div class="blogHomeBox_grid_item_content_tags_item maxLine_1">
                                                    <svg><use xlink:href="#icon_clock_bold"></use></svg>
                                                    {{ date('d \t\h\á\n\g m, Y', strtotime($seo->infoSeo->created_at)) }}
                                                </div>
                                                {{-- <div class="blogHomeBox_grid_item_content_tags_item maxLine_1">
                                                    <svg style="transform: scale(1.15)"><use xlink:href="#icon_eye_bold"></use></svg>
                                                    <div>{{ \App\Helpers\Number::formatViews($blog->viewed) }}</div>
                                                </div> --}}
                                            </div>
                                            <div class="blogHomeBox_grid_item_content_desc maxLine_4">
                                                {!! !empty($seo->infoSeo->contents[0]->content) ? strip_tags($seo->infoSeo->contents[0]->content) : '' !!}
                                            </div>
                                        </div>
                                    </a>
                                    @break
                                @endif
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="sectionBox_button">
                <a href="/tin-tuc" class="button">Xem thêm</a>
            </div>
        </div>
    </div>
@endif