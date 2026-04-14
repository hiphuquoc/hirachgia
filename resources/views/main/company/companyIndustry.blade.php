@if(!empty($industries)&&$industries->isNotEmpty())
    <div id="doanh-nghiep-theo-nghanh-nghe" class="companyPage-business">
        <div class="companyPage-business-title"><h2>Doanh nghiệp theo nghành nghề</h2></div>
        <div class="companyPage-business-grid">
            @foreach($industries as $industry)
                @php
                    $id     = $industry->id ?? 0;
                    $type   = $industry->seo->type ?? '';
                @endphp
                <a href="/{{ $industry->seo->slug_full ?? '' }}" class="companyPage-business-grid-item">
                    <div class="companyPage-business-grid-item-code"><h3 class="maxLine_3">{{ $industry->infoIndustry->description ?? '' }}</h3></div>
                    <div class="companyPage-business-grid-item-detail">
                        <ul>
                            <li><span class="highLight" id="js_countCompany_{{ $id }}_{{ $type }}" data-count-company-id={{ $id }} data-count-company-type={{ $type }}>{{ '--' }}</span> doanh nghiệp, hộ kinh doanh và đơn vị.</li>
                            <li>thuộc <span class="highLight">34</span> tỉnh thành toàn quốc</li>
                        </ul>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endif