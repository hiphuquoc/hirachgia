@if(!empty($breadcrumb))
   <!-- === START:: Breadcrumb === -->
   @php
      $title               = config('data_language_1.'.$language.'.home');
      $marginLeftForLogo   = !empty($marginLeftForLogo)&&$marginLeftForLogo==true ? 'marginLeftForLogo' : '';
   @endphp
   <div class="breadcrumbBox">
      <div class="container">
         <nav class="breadcrumbBox__inner" aria-label="Breadcrumb">
            <a href="/{{ $language }}" title="{{ $title }}" class="breadcrumbBox_home {{ $marginLeftForLogo }}" aria-label="{{ $title }}">
               <svg class="breadcrumbBox_homeIcon" viewBox="0 0 20 20" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                  <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
               </svg>
               {{ $title }}
            </a>
            @for($i=0;$i<count($breadcrumb);++$i)
            <span class="breadcrumbBox_separator">
               <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="9 18 15 12 9 6"></polyline>
               </svg>
            </span>
               @if($i!=(count($breadcrumb)-1))
                  <a href="/{{ $breadcrumb[$i]->slug_full ?? null }}" title="{{ $breadcrumb[$i]->title }}" class="breadcrumbBox_link">{{ $breadcrumb[$i]->title ?? null }}</a>
               @else
                  <span class="breadcrumbBox_current" aria-current="page">{{ $breadcrumb[$i]->title }}</span>
               @endif
            @endfor
         </nav>
      </div>
   </div>
   <!-- === END:: Breadcrumb === -->
@endif