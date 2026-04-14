@if(!empty($provinces)&&$provinces->isNotEmpty())
    <div id="doanh-nghiep-theo-tinh-thanh" class="companyPage-business">
        <div class="companyPage-business-title"><h2>Doanh nghiệp theo tỉnh thành</h2></div>
        <div class="companyPage-business-grid">
            @foreach($provinces as $province)
                @php
                    $description            = '';
                    if(!empty($province->infoProvince->merged_from)){
                        $tmp                = explode(',', $province->infoProvince->merged_from);
                        $i                  = 1;
                        $description        = 'Gộp từ các tỉnh thành cũ ';
                        foreach($tmp as $t){
                            if(!empty($t)) {
                                $description    .= '<strong>'.$t.'</strong>';
                                if($i!=count($tmp)) $description    .= ', ';
                            }
                            ++$i;
                        }
                    }else {
                        $description        = 'Giữ nguyên từ tỉnh thành cũ <strong>'.$province->infoProvince->name.'</strong>';
                    }
                    $id                     = $province->id ?? 0;
                    $type                   = $province->seo->type ?? '';
                @endphp
                <a href="/{{ $province->seo->slug_full ?? '' }}" class="companyPage-business-grid-item">
                    <div class="companyPage-business-grid-item-code"><h3 class="maxLine_3">{{ $province->infoProvince->name ?? '' }}</h3></div>
                    <div class="companyPage-business-grid-item-desc">{!! $description !!}</div>
                    <div class="companyPage-business-grid-item-detail">
                        <ul>
                            <li><span class="highLight" id="js_countCompany_{{ $id }}_{{ $type }}" data-count-company-id={{ $id }} data-count-company-type={{ $type }}>--</span> doanh nghiệp, hộ kinh doanh và đơn vị.</li>
                            <li>thuộc <span class="highLight">21</span> nghành nghề chính</li>
                            <li>và <span class="highLight" id="js_countCompany_{{ $province->infoProvince->id }}_province_info" data-count-company-id={{ $id }} data-count-company-type="province_info">--</span> khu vực Phường, Xã</li>
                        </ul>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endif