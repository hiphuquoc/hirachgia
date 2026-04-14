@php
    use \App\Helpers\Words;
@endphp
<script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "Organization",
        "name": "{{ config('main_'.config('app.name').'.company_name') }}",
        "description": "{{ config('main_'.config('app.name').'.company_description') }}",
        "founder": "{{ config('main_'.config('app.name').'.founder_name') }}",
        "foundingDate": "{{ date('c', strtotime(config('main_'.config('app.name').'.founding'))) }}",
        "address": "{{ config('main_'.config('app.name').'.company_address') }}",
        "url": "{{ config('app.url') }}",
        "logo": "{{ config('main_'.config('app.name').'.logo_main') }}",
        "contactPoint": [
            @foreach(config('main_'.config('app.name').'.contacts') as $contact)
                @if($loop->index!=0) 
                    ,
                @endif
                {
                    "@type": "ContactPoint",
                    "telephone": "{{ $contact['phone'] }}",
                    "contactType": "{{ $contact['type'] }}",
                    "areaServed": ["VN"],
                    "availableLanguage": ["Vietnamese"]
                }
            @endforeach
        ],
        "sameAs": [
            @foreach(config('main_'.config('app.name').'.socials') as $social)
                @if($loop->index!=0) 
                    ,
                @endif
                "{{ $social }}"
            @endforeach
        ]
      }
</script>
