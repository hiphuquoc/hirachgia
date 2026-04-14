@if(empty(request()->get('page'))||request()->get('page')==1)
    <div class="companyPage-stats justGrid">
        <div class="companyPage-stats-grid">
            <div class="companyPage-stats-grid-item">
                <span class="stat-number">{{ $countCommunes }}</span>
                <span class="stat-label">Phường, xã</span>
            </div>
            <div class="companyPage-stats-grid-item">
                <span class="stat-number">21</span>
                <span class="stat-label">Nghành nghề chính</span>
            </div>
            <a href="#doanh-nghiep-theo-tinh-thanh" class="companyPage-stats-grid-item">
                <span class="stat-number">{{ $countCompanies }}</span>
                <span class="stat-label">Hồ sơ công ty</span>
            </a>
            <div class="companyPage-stats-grid-item">
                <span class="stat-number">{{ $countVipCompanies }}</span>
                <span class="stat-label">⭐ Doanh nghiệp vàng</span>
            </div>
        </div>
    </div>
@endif