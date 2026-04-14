@php
    $labelName          = config('data_language_1.'.$language.'.what_do_you_want_to_find_today');
@endphp

<!-- search -->
<div class="backgroundOfSearchViewBefore">
    <div class="searchViewBefore">
        <form action="/san-hop-tac-kinh-doanh" method="GET">
            <div class="searchViewBefore_showBox">
                <div class="searchViewBefore_showBox_inputBox">
                    <!-- value = null không lưu giá trị search cũ -->
                    <input class="searchViewBefore_showBox_input" type="text" name="search" placeholder="{{ $labelName }}" value="{{ request()->get('search') ?? '' }}" autocomplete="off" />
                    <button type="submit" class="searchViewBefore_showBox_inputBox_button" aria-label="{{ $labelName }}">
                        <svg><use xlink:href="#icon_search"></use></svg>
                        <span>{{ config('data_language_1.'.$language.'.search') }}</span>
                    </button>
                </div>
            </div>
        </form>
        <div class="searchViewBefore_background" onClick="closeBoxSearchMobile();"></div>
    </div>
</div>

@push('scriptCustom')
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            
            
        });
    </script>
@endpush
