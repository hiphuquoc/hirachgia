<div class="bussinessPlanBox grid">
   @foreach($item->services as $service)
      @php
         $title = $service->title ?? '--';
      @endphp
      <a href="{{ $service->url ?? '/' }}" 
         target="_blank" 
         rel="noopener noreferrer"
         class="bussinessPlanBox_item companyServiceLinkClick" 
         data-company-id="{{ $item->id }}"
         data-link-type="service"
         onclick="trackCompanyLinkClick(this, 'service')"
         title="{{ $title }}">
         <div class="bussinessPlanBox_item_detail">
            <div class="bussinessPlanBox_item_detail_gallery">
               <div class="img-wrapper">
                  <img src="{{ $service->image }}" alt="{{ $title }}" title="{{ $title }}" loading="lazy" />
               </div>
               <!-- trường hợp không có ảnh -->
            </div>
            <div class="bussinessPlanBox_item_detail_text">
               <div class="bussinessPlanBox_item_detail_text_title">
                  <h2 class="maxLine_3">{{ $title }}</h2>
               </div>
               <div class="bussinessPlanBox_item_detail_text_desc maxLine_3">
                  {{ $service->description ?? '--' }}
               </div>
            </div>
         </div>
      </a>
   @endforeach
</div>