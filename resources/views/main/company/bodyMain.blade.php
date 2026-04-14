@php
    $now = Carbon\Carbon::now();
    $currentMonth = $now->month;
    $currentYear = $now->year;
@endphp
<div class="companyPage-filter-tabs">
    <a href="/danh-ba-doanh-nghiep/thanh-lap-ngay-{{ $now->format('d-m-Y') }}" class="companyPage-filter-tabs-item" data-category="today">Hôm nay</a>
    <a href="/danh-ba-doanh-nghiep/thanh-lap-ngay-{{ $now->copy()->subDay()->format('d-m-Y') }}" class="companyPage-filter-tabs-item" data-category="today">Ngày {{ $now->copy()->subDay()->format('d/m') }}</a>
    <a href="/danh-ba-doanh-nghiep/thanh-lap-ngay-{{ $now->copy()->subDays(2)->format('d-m-Y') }}" class="companyPage-filter-tabs-item" data-category="today">Ngày {{ $now->copy()->subDays(2)->format('d/m') }}</a>
    <a href="/danh-ba-doanh-nghiep/thanh-lap-thang-{{ $now->format('m-Y') }}" class="companyPage-filter-tabs-item" data-category="month">Tháng {{ $now->format('m/Y') }}</a>
    <a href="/danh-ba-doanh-nghiep/thanh-lap-thang-{{ $now->copy()->subMonth()->format('m-Y') }}" class="companyPage-filter-tabs-item hide-767" data-category="month">Tháng {{ $now->copy()->subMonth()->format('m/Y') }}</a>
    <a href="/danh-ba-doanh-nghiep/thanh-lap-nam-{{ $currentYear }}" class="companyPage-filter-tabs-item" data-category="year">Năm {{ $currentYear }}</a>
    <a href="/danh-ba-doanh-nghiep/thanh-lap-nam-{{ $currentYear - 1 }}" class="companyPage-filter-tabs-item hide-767" data-category="year-{{ $currentYear - 1 }}">Năm {{ $currentYear - 1 }}</a>
    <a href="/danh-ba-doanh-nghiep/thanh-lap-nam-{{ $currentYear - 2 }}" class="companyPage-filter-tabs-item hide-767" data-category="year-{{ $currentYear - 2 }}">Năm {{ $currentYear - 2 }}</a>
</div>
<!-- thống kê doanh nghiệp toàn quốc -->
@include('main.company.banner')
<!-- Doanh nghiệp theo tỉnh thành -->
@include('main.company.companyProvince')
<!-- Doanh nghiệp theo nghành nghề -->
@include('main.company.companyIndustry')