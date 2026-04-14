<!-- Lọc theo tags-->
@if(!empty($exchangeTags)&&$exchangeTags->isNotEmpty())
    @foreach($exchangeTags as $key => $tags)
        @php
            $filterName = config('main_'.config('app.name').'.filter.'.$key.'.name');
        @endphp
        <div class="sidebarBox">
            <div class="sidebarBox_title">
                Lọc theo {{ $filterName }}
            </div>
            <div class="sidebarBox_box">
                <div class="sidebarBox_box_tags">
                    @php
                        $sortedTags = $tags->sortByDesc(function ($tag) {
                            return $tag->seo->ordering ?? 0;
                        });
                    @endphp 
                    @foreach ($sortedTags as $tag)
                        @if(!empty($tag->seo->title))
                            <a href="/{{ $tag->seo->slug_full }}" class="sidebarBox_box_tags_item">
                                {{ $tag->seo->title }}
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
@endif