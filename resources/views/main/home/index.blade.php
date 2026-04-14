@extends('layouts.main')
@push('cssFirstView')
    <!-- trường hợp là local thì dùng vite để chạy npm run dev lúc code -->
    @if(config('app.env')=='local')
        @vite('resources/sources/main/home-first-view.scss')
    @else
        @php
            $manifest           = json_decode(file_get_contents(public_path('build/manifest.json')), true);
            $cssFirstView       = $manifest['resources/sources/main/home-first-view.scss']['file'];
        @endphp
        <style type="text/css">
            {!! file_get_contents(asset('build/' . $cssFirstView)) !!}
        </style>
    @endif
@endpush

@section('content')

    <div class="hirachgia-content">
        <!-- HEADER / MENU CHÍNH -->
        @include('main.home.menu')
        
        <!-- SLIDER -->
        @include('main.home.slider')

        <!-- CÁC CHUYÊN MỤC TRANG CHỦ -->
        @include('main.home.food')

        @include('main.home.tour')

        @include('main.home.classified')

        @include('main.home.realEstate')

        @include('main.home.job')

        @include('main.home.offer')

        @include('main.home.news')

        <!-- FOOTER -->
        @include('main.home.footer')
    </div>

@endsection

@push('bottom')
    <!-- === START:: Zalo Ring === -->
    {{-- @include('main.snippets.zaloRing') --}}
    <!-- === END:: Zalo Ring === -->
@endpush

@push('scriptCustom')
    <!-- Custom scripts for home components -->
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            // Slider init or any other JS functionality can go here
        });
    </script>
@endpush
