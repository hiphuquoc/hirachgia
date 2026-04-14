<!-- Danh sách doanh nghiệp -->
<div id="danh-sach-doanh-nghiep" class="companyPage-business">
    <div class="companyPage-business-title">
        <h2>Kết quả tìm kiếm</h2>
        <div><span class="highLight">--</span> đơn vị</div>
    </div>
    <div id="js_loadCompanyForPage_content" class="companyPage-business-list">
        @for($i=1;$i<=config("main_" . config('app.name') . ".paginate.per_page");++$i)
            <div id="js_loadCompanyForPage_{{ $i }}" class="companyPage-business-list-item loading">
                @include('main.companyProvince.item')
            </div>
        @endfor
    </div>
</div>
@push('scriptCustom')
    <script type="text/javascript">

        document.addEventListener('DOMContentLoaded', function() {
            // tải thông tin doanh nghiệp
            loadCompanyForPage();
        });

    </script> 
@endpush