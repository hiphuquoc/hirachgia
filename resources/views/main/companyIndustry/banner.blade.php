@if(empty(request()->get('page'))||request()->get('page')==1)
    <div class="companyPage-stats justGrid">
        <div class="companyPage-stats-grid">
            <div class="companyPage-stats-grid-item">
                <span class="stat-number">34</span>
                <span class="stat-label">Tỉnh thành</span>
            </div>
            <div class="companyPage-stats-grid-item">
                <span class="stat-number">{{ $childIndustries ?? 0 }}</span>
                <span class="stat-label">Nghành nghề con</span>
            </div>
            <a href="#danh-sach-doanh-nghiep" title="danh-sach-doanh-nghiep" class="companyPage-stats-grid-item">
                <span class="stat-number">{{ $countCompanies ?? 0 }}</span>
                <span class="stat-label">Hồ sơ công ty</span>
            </a>
            <div class="companyPage-stats-grid-item">
                <span class="stat-number">{{ $countVipCompanies ?? 0 }}</span>
                <span class="stat-label">⭐ Doanh nghiệp vàng</span>
            </div>
        </div>
    </div>
@endif