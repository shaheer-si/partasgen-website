@php
    $seoIsAr = request()->is('ar') || request()->is('ar/*');
    $seoCurrentUrl = url()->current();
    $seoPath = ltrim(request()->path(), '/');
    if ($seoIsAr) {
        $enPath = preg_replace('/^ar\/?/', '', $seoPath);
        $seoEnUrl = url($enPath === '' ? '/' : '/' . $enPath);
        $seoArUrl = $seoCurrentUrl;
    } else {
        $seoEnUrl = $seoCurrentUrl;
        $seoArUrl = url($seoPath === '' ? '/ar' : '/ar/' . $seoPath);
    }
    $seoTitle = $seoIsAr
        ? 'شركة بارتاسجن للمقاولات العامة | البناء والإنشاءات في المملكة العربية السعودية'
        : 'PARTASGEN | General Contracting & Construction in Saudi Arabia';
    $seoDesc = $seoIsAr
        ? 'شركة بارتاسجن للمقاولات العامة تقدم مشاريع البناء المتكاملة، البنية التحتية، والأعمال الكهروميكانيكية في المملكة العربية السعودية.'
        : 'From groundbreaking to handover, Partasgen General Contracting builds landmarks across Saudi Arabia, delivering civil, MEP, and infrastructure works under one roof.';

    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'PARTASGEN General Contracting',
        'alternateName' => ['Partasgen Contracting', 'شركة بارتاسجن للمقاولات العامة'],
        'url' => url('/'),
        'logo' => [
            '@type' => 'ImageObject',
            'url' => asset('assets/images/favicons/android-chrome-512x512.png'),
            'width' => 512,
            'height' => 512,
        ],
        'image' => asset('assets/images/logo-original.png'),
        'description' => $seoDesc,
        'telephone' => '+966-53-910-8642',
        'email' => 'info@partasgen.com',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Building No. 3738, Sultana Street, Sultanah District, Secondary No. 7401',
            'addressLocality' => 'Riyadh',
            'postalCode' => '12772',
            'addressCountry' => 'SA',
        ],
    ];

    $siteSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'PARTASGEN General Contracting',
        'alternateName' => 'بارتاسجن للمقاولات العامة',
        'url' => url('/'),
    ];
@endphp
<meta name="description" content="@yield('meta_description', $seoDesc)">
<meta name="keywords" content="Partasgen General Contracting, Partasgen Contracting Saudi Arabia, construction company Riyadh, civil construction KSA, MEP contracting, infrastructure, turnkey contracting, شركة بارتاسجن للمقاولات العامة">
<meta name="author" content="Partasgen General Contracting">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">

<!-- Canonical & Multilingual Hreflang for Google Search -->
<link rel="canonical" href="{{ $seoCurrentUrl }}">
<link rel="alternate" hreflang="en" href="{{ $seoEnUrl }}">
<link rel="alternate" hreflang="ar" href="{{ $seoArUrl }}">
<link rel="alternate" hreflang="x-default" href="{{ $seoEnUrl }}">

<!-- Google Search Compliant Favicons (Multiple of 48px + Stable Clean URLs) -->
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
<link rel="icon" type="image/png" sizes="48x48" href="{{ asset('assets/images/favicons/favicon-48x48.png') }}">
<link rel="icon" type="image/png" sizes="96x96" href="{{ asset('assets/images/favicons/favicon-96x96.png') }}">
<link rel="icon" type="image/png" sizes="144x144" href="{{ asset('assets/images/favicons/favicon-144x144.png') }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/images/favicons/android-chrome-192x192.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicons/favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicons/favicon-16x16.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicons/apple-touch-icon.png') }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">
<meta name="msapplication-TileColor" content="#9a7b32">
<meta name="msapplication-TileImage" content="{{ asset('assets/images/favicons/favicon-144x144.png') }}">
<meta name="theme-color" content="#9a7b32">

<!-- Open Graph & Social Meta -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="PARTASGEN General Contracting">
<meta property="og:title" content="@yield('title', $seoTitle)">
<meta property="og:description" content="@yield('meta_description', $seoDesc)">
<meta property="og:url" content="{{ $seoCurrentUrl }}">
<meta property="og:image" content="{{ asset('assets/images/favicons/android-chrome-512x512.png') }}">
<meta property="og:locale" content="{{ $seoIsAr ? 'ar_SA' : 'en_US' }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('title', $seoTitle)">
<meta name="twitter:description" content="@yield('meta_description', $seoDesc)">
<meta name="twitter:image" content="{{ asset('assets/images/favicons/android-chrome-512x512.png') }}">

<!-- Google Structured Data (Organization Logo & WebSite Schema) -->
<script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($siteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
