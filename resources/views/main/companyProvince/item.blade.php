<a href="/{{ $company->seo->slug_full ?? '' }}" class="zIndex {{ !empty($company->type_vip) ? 'vipCompany' : '' }}">
    <div class="companyPage-business-list-item-code"><h3>{{ $company->name ?? '--' }}</h3></div>
    <div class="companyPage-business-list-item-detail">
        <ul>
            <li>Mã số thuế: <span class="highLight" >{{ $company->tax_code ?? '--' }}</span> - Địa chỉ: {{ $company->tax_address ?? '--' }}</li>
            <li>Ngày đăng ký: <span>{{ !empty($company->issue_date) ? date('d/m/Y', strtotime($company->issue_date)) : 'Không xác định' }}</span> {{ !empty($company->status) ? '- '.$company->status : '' }}</li>
            <li>Nghành nghề chính: <span>{{ $company->main_industry_code ?? '--' }}</span> - {{ $company->main_industry_text ?? '--' }}</li>
        </ul>
    </div>
</a>