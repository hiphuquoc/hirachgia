<!-- box danh sách dự án ===== ở đây lần đầu tải skeleton nên empty sẽ trả về giao diện skeleton -->
<div id="js_loadPostForPage_content" class="bussinessPlanBox {{ $typeLayout ?? 'list' }}">
    @if(!empty($skeleton))
        @for($i=0;$i<9;++$i)
            <div class="bussinessPlanBox_item loading"></div>
        @endfor
    @else 
        @if(!empty($posts))
            @foreach($posts as $post)
                @include('main.exchange.item', compact('post'))
            @endforeach
        @else 
            <div>{{ config('data_language_1.'.$language.'.no_matching_posts') }}</div>
        @endif
    @endif
</div>

