@php
    $isAr = request()->is('ar') || request()->is('ar/*');
@endphp
<!DOCTYPE html>
<html lang="{{ $isAr ? 'ar' : 'en' }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $isAr ? 'شركة بارتاسجن للمقاولات العامة' : 'PARTASGEN | Construction and General Contracting in Saudi Arabia')</title>

    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://www.becarabia.com" crossorigin>

    @include('partials.seo-head')
    <link rel="stylesheet" href="{{ asset('assets/bec/css/fonts/lato.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bec/css/plugins.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bec/css/style.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bec/css/global.min.css') }}">
    @if($isAr)
        <link rel="stylesheet" href="{{ asset('assets/bec/css/global_ar.css') }}">
    @endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/bec/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bec/css/fonts/frutiger.min.css') }}">

    <style>
        /* Dual Logo Switching + Aligned English Brand Name Lockup */
        .navbar-dark .logo-light { display: block; }
        .navbar-dark .logo-dark { display: none; }
        nav.navbar-stick .logo-light,
        nav.navbar-clone .logo-light,
        nav.fixed .logo-light,
        body.no-slide .logo-light { display: none !important; }
        nav.navbar-stick .logo-dark,
        nav.navbar-clone .logo-dark,
        nav.fixed .logo-dark,
        body.no-slide .logo-dark { display: block !important; }
        .navbar-brand img { height: 58px !important; width: auto !important; object-fit: contain; flex-shrink: 0; }

        .pg-brand-lockup,
        .pg-footer-lockup {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            flex-shrink: 0;
        }
        .pg-footer-lockup { gap: 14px; }
        .pg-brand-text {
            display: inline-flex;
            flex-direction: column;
            justify-content: center;
            text-align: left;
            font-family: 'Lato', sans-serif;
            color: #ffffff;
            transition: color 0.25s ease;
            line-height: 1;
            white-space: nowrap;
        }
        .pg-brand-main {
            font-size: 16.5px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            line-height: 1.1;
        }
        .pg-brand-sub {
            font-size: 9.5px;
            font-weight: 600;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            margin-top: 3px;
            opacity: 0.92;
        }
        /* Match golden color when golden logo is shown (scrolled sticky header, white no-slide pages, and footer) */
        nav.navbar-stick .pg-brand-text,
        nav.navbar-clone .pg-brand-text,
        nav.fixed .pg-brand-text,
        body.no-slide .mnvnsc .pg-brand-text,
        .pg-brand-text--footer {
            color: #9a7b32 !important;
        }
        nav.navbar-stick .pg-brand-sub,
        nav.navbar-clone .pg-brand-sub,
        nav.fixed .pg-brand-sub,
        body.no-slide .mnvnsc .pg-brand-sub,
        .pg-brand-text--footer .pg-brand-sub {
            color: #7d6222 !important;
        }
        .pg-brand-text--footer .pg-brand-main { font-size: 20px; letter-spacing: 1.7px; }
        .pg-brand-text--footer .pg-brand-sub { font-size: 11px; letter-spacing: 1.05px; margin-top: 4px; }
        .pg-brand-text[dir="rtl"] { text-align: right !important; }
        .pg-brand-text[dir="rtl"] .pg-brand-main,
        .pg-brand-text[dir="rtl"] .pg-brand-sub { letter-spacing: 0 !important; text-align: right !important; }

        /* Clean Navbar & Vision 2030 Alignment matched flush to 1500px page container */
        header .mnvnsc > .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        @@media (min-width: 992px) {
            header .mnvnsc > .container { max-width: 960px !important; }
        }
        @@media (min-width: 1200px) {
            header .mnvnsc > .container { max-width: 1140px !important; }
        }
        @@media (min-width: 1400px) {
            header .mnvnsc > .container { max-width: 1320px !important; }
        }
        @@media (min-width: 1920px) {
            header .mnvnsc > .container { max-width: 1500px !important; }
        }
        .mnvnsc .navbar-brand,
        .mnvnsc .navbar-other { flex-shrink: 0; }
        .mnvnsc .navbar-other.mavmargin {
            margin: 0 !important;
            margin-inline-start: auto !important;
        }
        .mnvnsc .navbar-collapse { justify-content: center; min-width: 0; }
        @@media (max-width: 991.98px) {
            header .mnvnsc > .container {
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                width: 100% !important;
                max-width: 100% !important;
                padding-left: 14px !important;
                padding-right: 14px !important;
                gap: 8px !important;
            }
            header .mnvnsc .navbar-other.mavmargin {
                margin: 0 !important;
                margin-inline-start: auto !important;
            }
            header .mnvnsc .navbar-other > .navbar-nav {
                margin: 0 !important;
                gap: 6px !important;
            }
            header .mnvnsc li.vsnlgos {
                display: none !important;
            }
            .navbar-brand img { height: 42px !important; }
            .pg-brand-lockup { gap: 8px !important; }
            .pg-brand-main { font-size: 13px !important; letter-spacing: 0.6px !important; }
            .pg-brand-sub { font-size: 7.5px !important; letter-spacing: 0.3px !important; }
        }
        .mnvnsc .offcanvas-body > .navbar-nav { gap: 2px; flex-wrap: nowrap; }
        .mnvnsc .offcanvas-body > .navbar-nav > .nav-item > .nav-link { white-space: nowrap; }
        .mnvnsc .navbar-other > .navbar-nav {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-inline-start: auto !important;
        }
        .mnvnsc .navbar-other .navbar-nav > .nav-item + .nav-item {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        .mnvnsc li.vsnlgos {
            width: 54px !important;
            height: 54px !important;
            min-width: 54px;
            margin: 0 0 0 6px !important;
            padding: 7px !important;
            border-radius: 50%;
            background: #ffffff;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
        }
        [dir="rtl"] .mnvnsc li.vsnlgos {
            margin: 0 6px 0 0 !important;
        }
        .mnvnsc li.vsnlgos img {
            width: 100% !important;
            height: auto !important;
            max-height: 30px !important;
            object-fit: contain;
            display: block;
        }
        @@media (min-width: 992px) and (max-width: 1279px) {
            header .mnvnsc > .container { gap: 6px !important; }
            .navbar-brand img { height: 38px !important; }
            .pg-brand-lockup { gap: 7px !important; }
            .pg-brand-main { font-size: 12.5px !important; letter-spacing: 0.7px !important; }
            .pg-brand-sub { font-size: 6.8px !important; letter-spacing: 0.4px !important; margin-top: 2px !important; }
            header .mnvnsc .offcanvas-body > .navbar-nav { gap: 0 !important; }
            header .mnvnsc .offcanvas-body > .navbar-nav > .nav-item > .nav-link {
                font-size: 11px !important;
                padding: 0.4rem 5.5px !important;
                letter-spacing: 0.2px !important;
            }
            header .mnvnsc .navbar-other > .navbar-nav { gap: 3px !important; }
            header .mnvnsc li.nav-item.srchs a { width: 28px !important; height: 28px !important; }
            header .mnvnsc li.nav-item.srchs a img { width: 13px !important; height: 13px !important; }
            header .mnvnsc li.vsnlgos { width: 38px !important; height: 38px !important; min-width: 38px !important; padding: 5px !important; margin-inline-start: 3px !important; }
        }
        @@media (min-width: 1280px) and (max-width: 1499px) {
            .navbar-brand img { height: 48px !important; }
            .pg-brand-main { font-size: 14.5px; letter-spacing: 1px; }
            .pg-brand-sub { font-size: 8.2px; letter-spacing: 0.6px; }
            header .mnvnsc .offcanvas-body > .navbar-nav > .nav-item > .nav-link {
                font-size: 13px !important;
                padding: 0.5rem 9px !important;
            }
            header .mnvnsc li.nav-item.srchs a { width: 34px !important; height: 34px !important; }
            header .mnvnsc li.vsnlgos { width: 46px !important; height: 46px !important; min-width: 46px !important; }
        }
        /* Shared Divisions Thumbnail Corner Overlap & Smooth BEC Pan-Zoom Animation */
        .imblk .lgtxt {
            position: absolute;
            top: 0;
            left: 0;
            z-index: 2;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(4px);
            padding: 12px 18px;
            border-radius: 0 0 20px 0 !important;
        }
        [dir="rtl"] .imblk .lgtxt {
            left: auto;
            right: 0;
            border-radius: 0 0 0 20px !important;
        }
        .pg-div-lockup {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .pg-div-lockup img {
            height: 36px !important;
            width: auto !important;
        }
        .pg-div-brand {
            display: flex;
            flex-direction: column;
            line-height: 1.05;
        }
        .pg-div-brand strong {
            font-family: 'Lato', sans-serif;
            font-size: 16px;
            font-weight: 900;
            letter-spacing: 0.8px;
            color: #1f242c;
            text-transform: uppercase;
        }
        .pg-div-brand small {
            font-family: 'Lato', sans-serif;
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 0.6px;
            color: #9a7b32;
            text-transform: uppercase;
        }
        .pg-div-sep {
            width: 1.5px;
            height: 30px;
            background: rgba(31, 36, 44, 0.28);
        }
        .pg-div-label {
            font-family: 'Lato', sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.6px;
            color: #3a404a;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .div-a .imblk figure img.mvlfrt1 {
            -webkit-animation: mvlfrt1 ease-in-out 15s alternate infinite !important;
            animation: mvlfrt1 ease-in-out 15s alternate infinite !important;
        }
        /* Fixed primary navbar with zero drop-in animation so sticky conversion is completely invisible */
        header .mnvnsc {
            position: fixed !important;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030 !important;
            min-height: 90px;
            transition: none !important;
        }
        header .mnvnsc.navbar-stick,
        body.no-slide header .mnvnsc {
            background: rgba(255, 255, 255, 0.98) !important;
            box-shadow: 0 2px 16px rgba(30, 34, 40, 0.06);
            border-bottom: 1px solid rgba(0, 0, 0, 0.08) !important;
            transform: none !important;
            -webkit-transform: none !important;
        }
        @media (max-width: 991.98px) {
            header .mnvnsc .offcanvas-nav {
                position: fixed !important;
                top: 0 !important;
                bottom: 0 !important;
                height: 100dvh !important;
                max-height: 100dvh !important;
                z-index: 1055 !important;
            }
            header .mnvnsc .offcanvas-nav .navbar-nav > .nav-item > .nav-link,
            header .mnvnsc.navbar-stick .offcanvas-nav .navbar-nav > .nav-item > .nav-link,
            body.no-slide header .mnvnsc .offcanvas-nav .navbar-nav > .nav-item > .nav-link {
                color: #ffffff !important;
            }
            header .mnvnsc .offcanvas-nav .pg-brand-text,
            header .mnvnsc .offcanvas-nav .pg-brand-sub {
                color: #ffffff !important;
            }
        }
        header .mnvnsc.navbar-stick .navbar-nav > .nav-item > .nav-link,
        body.no-slide header .mnvnsc .navbar-nav > .nav-item > .nav-link {
            color: #343f52 !important;
            padding-top: 1rem !important;
            padding-bottom: 1rem !important;
        }
        nav.navbar-clone {
            display: none !important;
        }
        @@media (max-width: 991px) {
            .mnvnsc li.vsnlgos { display: none !important; }
        }
        @@media (max-width: 575px) {
            .pg-brand-main { font-size: 13px; letter-spacing: 0.8px; }
            .pg-brand-sub { font-size: 7.5px; letter-spacing: 0.5px; }
        }

        /* Site-Wide Partasgen Gold Theme Overrides */
        :root {
            --bs-primary: #9a7b32 !important;
            --bs-primary-rgb: 154, 123, 50 !important;
            --bs-blue: #b8984b !important;
            --bs-link-color: #9a7b32 !important;
            --bs-link-hover-color: #7d6222 !important;
        }
        .text-primary { color: #9a7b32 !important; }
        .bg-primary { background-color: #9a7b32 !important; }
        .btn-primary, .btnbec:hover, a.btn.btnbec:hover, button.btn.btnbec:hover {
            background-color: #9a7b32 !important;
            border-color: #9a7b32 !important;
            color: #ffffff !important;
        }
        .pro-sl-search-col .rounded-pill i,
        .btn.btnbec span i,
        .btn.btnbec i {
            background: linear-gradient(135deg, #c7a659, #967830) !important;
            color: #ffffff !important;
        }
        .progress-wrap:after { color: #9a7b32 !important; }
        .progress-wrap svg.progress-circle path { stroke: #9a7b32 !important; }
        footer.mnftr nav.nav.social a {
            background: linear-gradient(135deg, #c7a659, #967830) !important;
            border-color: #9a7b32 !important;
            color: #ffffff !important;
        }
        footer.mnftr nav.nav.social a:hover {
            background: #7d6222 !important;
            color: #ffffff !important;
        }

        /* Golden Header Theme across ALL Inner Pages */
        .mnvnsc li.nav-item.srchs a {
            background: linear-gradient(135deg, #c7a659, #967830) !important;
            color: #ffffff !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            border: 0 !important;
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .mnvnsc li.nav-item.srchs a:hover {
            background: linear-gradient(135deg, #b8984b, #7d6222) !important;
            transform: translateY(-1px);
        }
        .mnvnsc li.nav-item.srchs a i {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            line-height: 1 !important;
            margin: 0 !important;
            color: #ffffff !important;
        }
        .mnvnsc li.nav-item.srchs a img {
            display: block !important;
            margin: 0 auto !important;
        }
        .mnvnsc li.nav-item.srchs a .lang-en-badge {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
            line-height: 1;
            color: #ffffff;
        }
        .mnvnsc .navbar-nav > .nav-item > .nav-link:hover,
        .mnvnsc .navbar-nav > .nav-item > .nav-link.active,
        .mnvnsc .dropdown-item:hover {
            color: #b8984b !important;
        }
        nav.navbar-stick .navbar-nav > .nav-item > .nav-link:hover,
        body.no-slide .mnvnsc .navbar-nav > .nav-item > .nav-link:hover {
            color: #967830 !important;
        }
        header .mnvnsc .btn-primary,
        #offcanvas-search .btn-close:focus {
            box-shadow: 0 0 0 2px rgba(184, 152, 75, 0.45);
        }
        /* Banner stacking: keep banner figure above body, keep btn-bnr title & search box above banner */
        section.banner-sc, div.banner-sc {
            position: relative;
            z-index: 1;
        }
        section.btn-bnr, .btn-bnr .lft-txt, .btn-bnr .pro-sl-search-col {
            position: relative;
            z-index: 5;
        }
        @@media (max-width: 767px) {
            .navbar-brand img { height: 50px !important; width: auto !important; }
        }
    </style>

    @yield('styles')
</head>
<body class="@yield('body_class', 'in-body')">
    <main class="content-wrapper">
        @include('partials.bec-header')

        @yield('content')
    </main>

    @include('partials.bec-footer')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/bec/js/plugins.min.js') }}"></script>
    <script src="{{ asset('assets/bec/js/theme.min.js') }}" defer></script>
    <script src="{{ asset('assets/bec/js/imgLiquid-min.js') }}" defer></script>

    <script>
    (function() {
        var primaryNav = document.querySelector('header .mnvnsc');
        function syncPrimaryNav() {
            if (!primaryNav) return;
            var isNoSlide = document.body.classList.contains('no-slide');
            if (isNoSlide || window.scrollY > 40) {
                primaryNav.classList.add('navbar-stick', 'navbar-light');
                primaryNav.classList.remove('navbar-dark', 'transparent');
            } else {
                primaryNav.classList.remove('navbar-stick', 'navbar-light');
                primaryNav.classList.add('navbar-dark', 'transparent');
            }
        }
        window.addEventListener('scroll', syncPrimaryNav, { passive: true });
        window.addEventListener('DOMContentLoaded', syncPrimaryNav);
        syncPrimaryNav();
    })();

    window.addEventListener('DOMContentLoaded', function() {
        if (window.jQuery && typeof jQuery.fn.imgLiquid === 'function') {
            jQuery(".imgLiquid").imgLiquid();
        }
        if (typeof Swiper === 'function' && document.querySelector('.f-Swiper')) {
            new Swiper(".f-Swiper", {
                spaceBetween: 10,
                effect: "fade",
                speed: 1,
                fadeEffect: { crossFade: true },
                autoplay: { delay: 7000, disableOnInteraction: false },
                navigation: { nextEl: ".swiper-next", prevEl: ".swiper-prev" },
                pagination: { el: ".footer-pagination", clickable: true }
            });
        }
    });
    window.addEventListener('load', function() {
        if (window.jQuery && typeof jQuery.fn.imgLiquid === 'function') {
            jQuery(".imgLiquid").imgLiquid();
        }
    });
    </script>

    @yield('scripts')
</body>
</html>
