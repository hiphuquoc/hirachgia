<div class="sectionBox withBackground">
    <div class="container">
        <div class="sectionBox_title">
            <h2>{{ config('data_language_1.'.$language.'.top_partner') }}</h2>
        </div>
        <div class="sectionBox_box">
            <div class="partnerBox">
                @php
                    $partners = [
                        [
                            'src' => 'https://hoptackinhdoanh.storage.googleapis.com/storage/images/1-vnpay-qr.webp',
                            'title' => 'VNPay',
                        ],
                        [
                            'src' => 'https://hoptackinhdoanh.storage.googleapis.com/storage/images/2-momo.webp',
                            'title' => 'Momo',
                        ],
                        [
                            'src' => 'https://hoptackinhdoanh.storage.googleapis.com/storage/images/3-stripe.webp',
                            'title' => 'Stripe',
                        ],
                        [
                            'src' => 'https://hoptackinhdoanh.storage.googleapis.com/storage/images/4-techcombank.webp',
                            'title' => 'Techcombank',
                        ],
                        [
                            'src' => 'https://hoptackinhdoanh.storage.googleapis.com/storage/images/5-mbbank.webp',
                            'title' => 'MB Bank',
                        ],
                        [
                            'src' => 'https://hoptackinhdoanh.storage.googleapis.com/storage/images/6-vinacapital.webp',
                            'title' => 'VinaCapital Ventures',
                        ],
                        [
                            'src' => 'https://hoptackinhdoanh.storage.googleapis.com/storage/images/7-mekongcapital.webp',
                            'title' => 'Mekong Capital',
                        ],
                        [
                            'src' => 'https://hoptackinhdoanh.storage.googleapis.com/storage/images/8-sihub.webp',
                            'title' => 'Saigon Innovation Hub (SIHUB)',
                        ],
                        [
                            'src' => 'https://hoptackinhdoanh.storage.googleapis.com/storage/images/9-nextrans.webp',
                            'title' => 'Nextrans',
                        ],
                        [
                            'src' => 'https://hoptackinhdoanh.storage.googleapis.com/storage/images/10-do-ventures.webp',
                            'title' => 'Do Ventures',
                        ],
                        [
                            'src' => 'https://hoptackinhdoanh.storage.googleapis.com/storage/images/11-bk-holdings.webp',
                            'title' => 'BK Holdings',
                        ],
                        [
                            'src' => 'https://hoptackinhdoanh.storage.googleapis.com/storage/images/12-viet-challenge.webp',
                            'title' => 'VietChallenge',
                        ],
                    ];
                @endphp
                @foreach($partners as $partner)
                    @php
                        $title = $partner['title'];
                    @endphp
                    <div class="partnerBox_item">
                        <img src="{{ $partner['src'] }}" alt="{{ $title }}" title="{{ $title }}" loading="lazy" />
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>