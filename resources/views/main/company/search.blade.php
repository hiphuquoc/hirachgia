@php
    $labelName          = 'Tìm mã số thuế, tên, số điện thoại,...';
@endphp

<div class="searchViewBefore">
    <form action="/danh-ba-doanh-nghiep" method="GET">
        <div class="searchViewBefore_showBox">
            <div class="searchViewBefore_showBox_inputBox">
                <input class="searchViewBefore_showBox_input" type="text" name="search" placeholder="{{ $labelName }}" value="{{ request()->get('search') ?? '' }}" autocomplete="off" />
                <button type="submit" class="searchViewBefore_showBox_inputBox_button" aria-label="{{ $labelName }}">
                    <svg><use xlink:href="#icon_search"></use></svg>
                    <span>{{ config('data_language_1.'.$language.'.search') }}</span>
                </button>
            </div>
        </div>
    </form>
    @if(!empty(request()->get('search')))
        <a href="/danh-ba-doanh-nghiep" class="searchViewBefore_clear" title="làm mới tìm kiếm doanh nghiệp"> 
            <svg><use xlink:href="#icon_rotate"></use></svg>
        </a>
    @endif
</div>
