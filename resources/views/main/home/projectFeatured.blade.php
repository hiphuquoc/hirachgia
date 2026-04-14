<div class="sectionBox">
   <div class="container">
      <div class="sectionBox_title">
         <h2>Dự án nổi bật</h2>
      </div>
      <!-- box danh sách dự án -->
      <div class="sectionBox_box">
         @include('main.exchange.bussinessBox', [
            'post' => [], 
            'skeleton'  => true,
            'typeLayout' => 'grid',
         ])
      </div>
      <!-- nút xem thêm -->
      <div class="sectionBox_button">
            @php
            $infoPageExchange = \App\Models\Exchange::select('*')
                                 ->whereHas('seo', function($query){
                                    $query->where('level', 1);
                                 })
                                 ->first();
         @endphp
         @foreach($infoPageExchange->seos as $seo)
            @if(!empty($seo->infoSeo->language)&&$seo->infoSeo->language==$language)
                  <a href="/{{ $seo->infoSeo->slug_full }}" class="button" title="{{ $seo->infoSeo->title }}">{{ config('data_language_1.'.$language.'.view_more') }}</a>
            @break
            @endif
         @endforeach
      </div>
   </div>
</div>