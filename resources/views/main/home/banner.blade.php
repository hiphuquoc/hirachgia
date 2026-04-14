<div class="bannerBox">
    <div class="container">
        @foreach(config('data_language_1.'.$language.'.banner_home_array') as $banner)
            @php
                $title = $banner['title'];
            @endphp
            <div class="bannerBox_item">
                <div class="bannerBox_item_icon">
                    <img src="{{ $banner['src'] }}" alt="{{ $title }}" title="{{ $title }}" loading="lazy" />
                </div>
                <div class="bannerBox_item_content">
                    <div class="bannerBox_item_content_title maxLine_1">
                        {{ $title }}
                    </div>
                    <div class="bannerBox_item_content_desc maxLine_2">
                        {{ $banner['description'] }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>