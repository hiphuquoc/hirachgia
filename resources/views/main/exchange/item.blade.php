@foreach($post->seos as $seo)
    @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language)
        @php
            $title          = $seo->infoSeo->title ?? null;
            $description    = $seo->infoSeo->seo_description ?? null;
            $url            = '/'.$seo->infoSeo->slug_full;
        @endphp    
        <a href="{{ $url }}" class="bussinessPlanBox_item" title="{{ $title }}">
            <div class="bussinessPlanBox_item_detail">
                <div class="bussinessPlanBox_item_detail_gallery">
                    @foreach($post->files as $file)
                        @php
                            if($loop->index==3) break;
                            if($loop->index==1&&$post->files->count()==2) break;
                            $galleryUrl = \App\Helpers\Image::getUrlImageLargeByUrlImage($file->file_path);
                        @endphp
                        <div class="img-wrapper">
                            <img src="{{ $galleryUrl }}" alt="{{ $title }}" title="{{ $title }}" loading="lazy" />
                        </div>
                    @endforeach

                    <!-- trường hợp không có ảnh -->
                    @if($post->files->count()<1)
                        <div class="img-wrapper">
                            <img src="{{ config('image.image_default_non_image').'?123' }}" alt="{{ $title }}" title="{{ $title }}" loading="lazy" />
                        </div>
                    @endif
                </div>
                <div class="bussinessPlanBox_item_detail_text">
                    <div class="bussinessPlanBox_item_detail_text_title">
                        <h2 class="maxLine_3">{{ $title }}</h2>
                    </div>
                    <div class="bussinessPlanBox_item_detail_text_subTitle maxLine_1">
                        @if(!empty($post->exchangeOutstandings)&&$post->exchangeOutstandings->isNotEmpty())
                            @foreach($post->exchangeOutstandings as $exchangeOutstanding)
                                @foreach($exchangeOutstanding->infoExchangeTag->seos as $s)
                                    @if(!empty($s->infoSeo->language)&&$s->infoSeo->language==$language)
                                        @php
                                            if($loop->index==3) break;
                                        @endphp
                                        <div class="bussinessPlanBox_item_detail_text_subTitle_item">
                                            <svg><use xlink:href="#{{ $exchangeOutstanding->infoExchangeTag->icon ?? null }}"></use></svg>
                                            <div class="maxLine_1">{{ $s->infoSeo->title ?? null }}</div>
                                        </div>
                                        @break 
                                    @endif 
                                @endforeach
                            @endforeach
                        @endif                                    
                    </div>
                    <div class="bussinessPlanBox_item_detail_text_desc maxLine_3">
                        {!! $description !!}
                    </div>
                    <div class="bussinessPlanBox_item_detail_text_footer">
                        <div class="bussinessPlanBox_item_detail_text_footer_item">
                            @if(!empty($post->contact))
                                @php
                                    $contactName = $post->contact->name ?? null;
                                    $imageAvatar = config('image.icon_default');
                                    if(!empty($post->contact->avatar_file_cloud)) {
                                        $imageAvatar = \App\Helpers\Image::getUrlImageCloud($post->contact->avatar_file_cloud);
                                    }                                               
                                @endphp
                                <div class="founderBox">
                                    <div class="founderBox_infoBox">
                                        <div class="founderBox_infoBox_image">
                                            <img src="{{ $imageAvatar }}" alt="avatar {{ $contactName }}" title="avatar {{ $contactName }}" loading="lazy" />
                                        </div>
                                        <div class="founderBox_infoBox_info">
                                            <div class="founderBox_infoBox_info_title maxLine_1">{{ $contactName }}</div> 
                                            <div class="founderBox_infoBox_info_subTile maxLine_1">{{ $post->contact->position ?? null }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        @if(!empty($post->seo->updated_at))
                            <div class="bussinessPlanBox_item_detail_text_footer_item">
                                <div>{{ \App\Helpers\Number::timeAgoVi($post->updated_at) }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @if(!empty($post->postPackage))
                <div class="bussinessPlanBox_item_sign" style="background-color: {{ $post->postPackage->color_code ?? '#6c757d' }};">
                    @if(!empty($post->postPackage->icon_svg))
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px; margin-right: 4px;">
                            {!! $post->postPackage->icon_svg !!}
                        </svg>
                    @endif
                    {{ $post->postPackage->name }}
                </div>
            @endif
        </a>
        @break
    @endif
@endforeach     