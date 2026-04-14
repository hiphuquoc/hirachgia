<div class="selectCustom">
    <div class="selectCustom_text maxLine_1">
        Lọc theo {{ $filterName }}
    </div>
    <div class="selectCustom_input maxLine_1">
        Tất cả
    </div>
    <div class="selectCustom_box">
        @foreach($sortedTags as $tag)
            <a href="/{{ $tag->seo->slug_full ?? '' }}" class="selectCustom_box_item">{{ $tag->seo->title ?? ''}}</a>
        @endforeach
    </div>
</div>