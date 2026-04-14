<!-- filter box -->
<form id="formViewBy" action="{{ url()->current().'?'.http_build_query(request()->query()) }}" method="GET">
    @include('main.exchange.sortContent', [
        'language'          => $language ?? 'vi',
        'total'             => $total,
        'exchanges'         => $exchanges ?? null,
    ])
</form>

@pushonce('scriptCustom')
    {{-- <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            showSortBoxWallpaper();
        });
    </script> --}}
@endpushonce