@php
    $isAr = request()->is('ar') || request()->is('ar/*');
    $prefix = $isAr ? '/ar' : '';
    $currentPath = ltrim(request()->path(), '/');
    if ($isAr) {
        $togglePath = preg_replace('/^ar\/?/', '', $currentPath);
        $toggleUrl = url($togglePath === '' ? '/' : '/' . $togglePath);
    } else {
        $toggleUrl = url($currentPath === '' ? '/ar' : '/ar/' . $currentPath);
    }
@endphp
<!DOCTYPE html>
<html lang="{{ $isAr ? 'ar' : 'en' }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $isAr ? 'بارتاسجن | البناء والمقاولات العامة في المملكة العربية السعودية' : 'PARTASGEN | Construction and General Contracting in Saudi Arabia')</title>
    <link rel="preconnect" href="https://www.becarabia.com" crossorigin>

    @include('partials.seo-head')

    <!-- Isolated Shared Header / Footer Chrome CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/pg-chrome.css') }}">

    @if(request()->routeIs('home') || request()->routeIs('ar.home'))
        <!-- Pure Hostinger Reference CSS for Homepage (Zero Bootstrap Clash) -->
        <link rel="stylesheet" href="{{ asset('assets/css/bec-home.css') }}">
    @else
        <!-- Pure BEC Arabia Official CSS for Inner Pages -->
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
    @endif

    @yield('styles')
</head>
<body class="{{ (request()->routeIs('home') || request()->routeIs('ar.home')) ? '' : 'in-body' }}">

    <!-- Shared Header Navigation -->
    <header class="pg-header" id="siteHeader">
        <div class="pg-header-rail">
            <a href="{{ url($isAr ? '/ar' : '/') }}" class="pg-brand" aria-label="Partasgen Contracting Home">
                <img class="pg-logo-white" src="{{ asset('assets/images/logo-white.png') }}" alt="PARTASGEN Contracting">
                <img class="pg-logo-original" src="{{ asset('assets/images/logo-original.png') }}" alt="PARTASGEN Contracting">
            </a>

            <nav class="pg-desktop-nav" aria-label="Main navigation">
                @if($isAr)
                    <a href="{{ url('/ar/about-us') }}">من نحن</a>
                    <a href="{{ url('/ar/services') }}">خدماتنا</a>
                    <a href="{{ url('/ar/divisions') }}">الأقسام</a>
                    <a href="{{ url('/ar/sustainability') }}">الاستدامة</a>
                    <a href="{{ url('/ar/licenses') }}">التراخيص</a>
                    <a href="{{ url('/ar/contact') }}">التواصل</a>
                @else
                    <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">ABOUT</a>
                    <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">SERVICES</a>
                    <a href="{{ route('divisions') }}" class="{{ request()->routeIs('divisions') ? 'active' : '' }}">DIVISIONS</a>
                    <a href="{{ route('sustainability') }}" class="{{ request()->routeIs('sustainability') ? 'active' : '' }}">SUSTAINABILITY</a>
                    <a href="{{ url('/licenses') }}" class="{{ request()->is('licenses') ? 'active' : '' }}">LICENSES</a>
                    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">CONTACT</a>
                @endif
            </nav>

            <div class="pg-header-tools">
                <button class="pg-tool" id="searchTrigger" aria-label="{{ $isAr ? 'بحث' : 'Search' }}" title="{{ $isAr ? 'بحث' : 'Search' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </button>
                <a class="pg-tool pg-arabic" href="{{ $toggleUrl }}" aria-label="{{ $isAr ? 'Switch to English' : 'Switch to Arabic' }}" title="{{ $isAr ? 'English' : 'العربية' }}">
                    @if($isAr)
                        <span class="pg-lang-en">EN</span>
                    @else
                        <img src="{{ asset('assets/images/icons/arabic-lang.svg') }}" alt="العربية">
                    @endif
                </a>
                <a class="pg-tool" href="{{ url($prefix . '/about' . ($isAr ? '-us' : '')) }}" aria-label="{{ $isAr ? 'نبذة عن الشركة' : 'Company brochure' }}" title="{{ $isAr ? 'نبذة عن الشركة' : 'Company Overview' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                </a>
                <a class="pg-tool" href="{{ url($prefix . '/contact') }}" aria-label="{{ $isAr ? 'بوابة الموردين' : 'Vendor portal' }}" title="{{ $isAr ? 'بوابة الموردين' : 'Vendor Portal' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
                </a>
                <a class="pg-vision" href="{{ url($prefix . '/sustainability') }}" aria-label="Saudi Vision 2030" title="Saudi Vision 2030">
                    <img src="https://www.becarabia.com/assets/img/Saudi_Vision_2030_logo.webp" alt="Saudi Vision 2030">
                </a>
                <button class="pg-menu-toggle" id="menuToggle" aria-label="Toggle navigation">
                    <svg id="menuIcon" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                    <svg id="closeIcon" style="display:none;" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <nav class="pg-mobile-nav" id="mobileNav" style="display: none;" aria-label="Mobile navigation">
        <div class="pg-mobile-head">
            <a href="{{ url($isAr ? '/ar' : '/') }}"><img src="{{ asset('assets/images/logo-white.png') }}" alt="PARTASGEN Contracting" style="height: 54px; width: auto;"></a>
            <button id="closeMobileNav" aria-label="Close navigation">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        @if($isAr)
            <a href="{{ url('/ar') }}">الرئيسية</a>
            <a href="{{ url('/ar/about-us') }}">من نحن</a>
            <a href="{{ url('/ar/services') }}">خدماتنا</a>
            <a href="{{ url('/ar/divisions') }}">الأقسام</a>
            <a href="{{ url('/ar/sustainability') }}">الاستدامة</a>
            <a href="{{ url('/ar/licenses') }}">التراخيص</a>
            <a href="{{ url('/ar/contact') }}">التواصل</a>
            <a href="{{ $toggleUrl }}" style="font-size:18px;">English Version (EN)</a>
        @else
            <a href="{{ route('home') }}">HOME</a>
            <a href="{{ route('about') }}">ABOUT</a>
            <a href="{{ route('services') }}">SERVICES</a>
            <a href="{{ route('divisions') }}">DIVISIONS</a>
            <a href="{{ route('sustainability') }}">SUSTAINABILITY</a>
            <a href="{{ url('/licenses') }}">LICENSES</a>
            <a href="{{ route('contact') }}">CONTACT</a>
            <a href="{{ $toggleUrl }}" style="font-size:18px;">النسخة العربية (ع)</a>
        @endif
    </nav>

    <!-- Search Overlay Dialog -->
    <div class="pg-search-overlay" id="searchOverlay" style="display: none;">
        <section class="pg-search-panel" role="dialog" aria-modal="true" aria-label="Search Partasgen Contracting">
            <button class="pg-close-search" id="closeSearch" aria-label="Close search">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
            <h2>{{ $isAr ? 'البحث في شركة بارتاسجن' : 'Search Partasgen Contracting' }}</h2>
            <label for="siteSearch">{{ $isAr ? 'ما الذي تبحث عنه؟' : 'What are you looking for?' }}</label>
            <input id="siteSearch" type="search" placeholder="{{ $isAr ? 'ابحث عن الخدمات، المشاريع والمزيد...' : 'Search services, projects and more' }}">
            <div class="pg-search-results" id="searchResults">
                @if($isAr)
                    <a href="{{ url('/ar/about-us') }}">نبذة عن شركة بارتاسجن للمقاولات <span>&larr;</span></a>
                    <a href="{{ url('/ar/services') }}">خدمات البناء والمقاولات والهندسة <span>&larr;</span></a>
                    <a href="{{ url('/ar/divisions') }}">الأقسام والشركات المتخصصة <span>&larr;</span></a>
                    <a href="{{ url('/ar/projects-main') }}">محفظة المشاريع (المنجزة والجارية) <span>&larr;</span></a>
                    <a href="{{ url('/ar/sustainability') }}">مبادرات الاستدامة والحوكمة <span>&larr;</span></a>
                    <a href="{{ url('/ar/awards') }}">الأخبار والجوائز والبيانات الصحفية <span>&larr;</span></a>
                    <a href="{{ url('/ar/careers') }}">الوظائف والفرص المهنية <span>&larr;</span></a>
                    <a href="{{ url('/ar/contact') }}">تواصل معنا واستفسارات المناقصات <span>&larr;</span></a>
                @else
                    <a href="{{ route('about') }}">About Partasgen Contracting <span>&rarr;</span></a>
                    <a href="{{ route('services') }}">Turnkey Contracting &amp; Engineering <span>&rarr;</span></a>
                    <a href="{{ route('divisions') }}">Divisions &amp; Specialized Units <span>&rarr;</span></a>
                    <a href="{{ route('projects') }}">Projects Portfolio (Completed &amp; Ongoing) <span>&rarr;</span></a>
                    <a href="{{ route('sustainability') }}">Sustainability &amp; ESG Initiatives <span>&rarr;</span></a>
                    <a href="{{ route('news') }}">News, Awards &amp; Press Releases <span>&rarr;</span></a>
                    <a href="{{ route('careers') }}">Careers &amp; Internship Opportunities <span>&rarr;</span></a>
                    <a href="{{ route('contact') }}">Contact &amp; Tender Inquiries <span>&rarr;</span></a>
                @endif
            </div>
        </section>
    </div>

    <!-- Main Page Content -->
    <main id="top">
        @yield('content')
    </main>

    <!-- Shared Site Footer -->
    <footer class="pg-footer" id="footerContact">
        <div class="pg-rail">
            <div style="margin-bottom: 30px;">
                <a href="{{ url($isAr ? '/ar' : '/') }}" class="pg-brand">
                    <img src="{{ asset('assets/images/logo-original.png') }}" alt="PARTASGEN Contracting" style="height: 78px; width: auto;">
                </a>
            </div>

            <div class="pg-footer-grid">
                <div>
                    <h3>{{ $isAr ? 'المقر الرئيسي - الرياض' : 'RIYADH HEADQUARTERS' }}</h3>
                    @if($isAr)
                        <p>مبنى رقم 3738، شارع سلطانة<br>حي سلطانة، الرياض 12772<br>الرقم الفرعي 7401 | العنوان المختصر: RBSB3738<br>المملكة العربية السعودية</p>
                    @else
                        <p>Building No. 3738, Sultana Street<br>Sultanah Dist., Riyadh 12772<br>Secondary No. 7401 | Short Address: RBSB3738<br>Kingdom of Saudi Arabia</p>
                    @endif
                    <a href="tel:+966539108642" dir="ltr" style="color: #967830; font-weight: 600;">+966 53 910 8642</a>
                </div>

                <div class="pg-footer-portals">
                    <a href="{{ url($prefix . '/vendors-registration') }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
                        {{ $isAr ? 'تسجيل الموردين' : 'Vendor Portal' }}
                    </a>
                    <a href="{{ url($prefix . '/about' . ($isAr ? '-us' : '')) }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                        {{ $isAr ? 'حمل البروشور' : 'Download Brochure' }}
                    </a>
                </div>

                <nav aria-label="Footer links">
                    @if($isAr)
                        <a href="{{ url('/ar/projects-main') }}">المشاريع</a>
                        <a href="{{ url('/ar/how-we-work') }}">نظام إدارة متكامل</a>
                        <a href="{{ url('/ar/divisions') }}">الأقسام</a>
                        <a href="{{ url('/ar/awards') }}">الجوائز</a>
                        <a href="{{ url('/ar/about-us') }}">نبذة عن الشركة</a>
                        <a href="{{ url('/ar/clients') }}">العملاء</a>
                        <a href="{{ url('/ar/sustainability') }}">الاستدامة</a>
                        <a href="{{ url('/ar/careers') }}">الوظائف</a>
                        <a href="{{ url('/ar/contact') }}">التواصل</a>
                    @else
                        <a href="{{ route('projects') }}">Projects</a>
                        <a href="{{ url('/how-we-work') }}">How We Work</a>
                        <a href="{{ route('divisions') }}">Divisions</a>
                        <a href="{{ route('news') }}">Awards</a>
                        <a href="{{ route('about') }}">Company Overview</a>
                        <a href="{{ url('/clients') }}">Clients</a>
                        <a href="{{ route('sustainability') }}">Sustainability</a>
                        <a href="{{ route('careers') }}">Careers</a>
                        <a href="{{ route('contact') }}">Contact</a>
                    @endif
                </nav>
            </div>

            <div class="pg-footer-bottom">
                <div class="pg-social-links">
                    <a href="https://www.linkedin.com" target="_blank" rel="noopener" aria-label="LinkedIn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    <a href="https://x.com" target="_blank" rel="noopener" aria-label="X">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="https://youtube.com" target="_blank" rel="noopener" aria-label="YouTube">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                </div>
                <p>{{ $isAr ? '© 2026 شركة بارتاسجن للمقاولات العامة. جميع الحقوق محفوظة.' : '© 2026 PARTASGEN Contracting. All rights reserved.' }}</p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Action (Official Crisp Vector) -->
    <div class="pg-whatsapp" id="whatsappWidget">
        <div class="pg-whatsapp-options" id="whatsappOptions" style="display: none;">
            <a href="https://api.whatsapp.com/send?phone=966556377231&text=Hello%20Partasgen%20Contracting" target="_blank" rel="noopener">{{ $isAr ? 'المقاولات' : 'Contracting' }}</a>
            <a href="https://api.whatsapp.com/send?phone=966539108642&text=Hello%20Partasgen%20Transportation" target="_blank" rel="noopener">{{ $isAr ? 'النقل والمواصلات' : 'Transportation' }}</a>
        </div>
        <button id="whatsappTrigger" aria-label="Contact us on WhatsApp">
            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 1219.547 1225.016" id="pgWhatsappSvg" aria-hidden="true">
                <path fill="#E0E0E0" d="M1041.858 178.02C927.206 63.289 774.753.07 612.325 0 277.617 0 5.232 272.298 5.098 606.991c-.039 106.986 27.915 211.42 81.048 303.476L0 1225.016l321.898-84.406c88.689 48.368 188.547 73.855 290.166 73.896h.258.003c334.654 0 607.08-272.346 607.222-607.023.056-162.208-63.052-314.724-177.689-429.463zm-429.533 933.963h-.197c-90.578-.048-179.402-24.366-256.878-70.339l-18.438-10.93-191.021 50.083 51-186.176-12.013-19.087c-50.525-80.336-77.198-173.175-77.16-268.504.111-278.186 226.507-504.503 504.898-504.503 134.812.056 261.519 52.604 356.814 147.965 95.289 95.36 147.728 222.128 147.688 356.948-.118 278.195-226.522 504.543-504.693 504.543z"/>
                <linearGradient id="pgWaGrad" x1="609.77" x2="609.77" y1="1190.114" y2="21.084" gradientUnits="userSpaceOnUse">
                    <stop offset="0" stop-color="#20b038"/>
                    <stop offset="1" stop-color="#60d66a"/>
                </linearGradient>
                <path fill="url(#pgWaGrad)" d="M27.875 1190.114l82.211-300.18c-50.719-87.852-77.391-187.523-77.359-289.602.133-319.398 260.078-579.25 579.469-579.25 155.016.07 300.508 60.398 409.898 169.891 109.414 109.492 169.633 255.031 169.57 409.812-.133 319.406-260.094 579.281-579.445 579.281-.023 0 .016 0 0 0h-.258c-96.977-.031-192.266-24.375-276.898-70.5l-307.188 80.548z"/>
                <path fill="#FFF" fill-rule="evenodd" d="M462.273 349.294c-11.234-24.977-23.062-25.477-33.75-25.914-8.742-.375-18.75-.352-28.742-.352-10 0-26.25 3.758-39.992 18.766-13.75 15.008-52.5 51.289-52.5 125.078 0 73.797 53.75 145.102 61.242 155.117 7.5 10 103.758 166.266 256.203 226.383 126.695 49.961 152.477 40.023 179.977 37.523s88.734-36.273 101.234-71.297c12.5-35.016 12.5-65.031 8.75-71.305-3.75-6.25-13.75-10-28.75-17.5s-88.734-43.789-102.484-48.789-23.75-7.5-33.75 7.516c-10 15-38.727 48.773-47.477 58.773-8.75 10.023-17.5 11.273-32.5 3.773-15-7.523-63.305-23.344-120.609-74.438-44.586-39.75-74.688-88.844-83.438-103.859-8.75-15-.938-23.125 6.586-30.602 6.734-6.719 15-17.508 22.5-26.266 7.484-8.758 9.984-15.008 14.984-25.008 5-10.016 2.5-18.773-1.25-26.273s-32.898-81.67-46.234-111.326z" clip-rule="evenodd"/>
                <path fill="#FFF" d="M1036.898 176.091C923.562 62.677 772.859.185 612.297.114 281.43.114 12.172 269.286 12.039 600.137 12 705.896 39.633 809.13 92.156 900.13L7 1211.067l318.203-83.438c87.672 47.812 186.383 73.008 286.836 73.047h.255.003c330.812 0 600.109-269.219 600.25-600.055.055-160.343-62.328-311.108-175.649-424.53zm-424.601 923.242h-.195c-89.539-.047-177.344-24.086-253.93-69.531l-18.227-10.805-188.828 49.508 50.414-184.039-11.875-18.867c-49.945-79.414-76.312-171.188-76.273-265.422.109-274.992 223.906-498.711 499.102-498.711 133.266.055 258.516 52 352.719 146.266 94.195 94.266 146.031 219.578 145.992 352.852-.118 274.999-223.923 498.749-498.899 498.749z"/>
            </svg>
        </button>
    </div>

    <!-- Back to top button -->
    <a href="#top" class="pg-back-to-top" id="backToTop" aria-label="Back to top">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"></line><polyline points="5 12 12 5 19 12"></polyline></svg>
    </a>

    <!-- Shared Chrome Interactivity -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const header = document.getElementById('siteHeader');
        const menuToggle = document.getElementById('menuToggle');
        const mobileNav = document.getElementById('mobileNav');
        const closeMobileNav = document.getElementById('closeMobileNav');
        const menuIcon = document.getElementById('menuIcon');
        const closeIcon = document.getElementById('closeIcon');
        const searchTrigger = document.getElementById('searchTrigger');
        const searchOverlay = document.getElementById('searchOverlay');
        const closeSearch = document.getElementById('closeSearch');
        const siteSearch = document.getElementById('siteSearch');
        const searchResults = document.getElementById('searchResults');
        const whatsappTrigger = document.getElementById('whatsappTrigger');
        const whatsappOptions = document.getElementById('whatsappOptions');

        function onScroll() {
            if (window.scrollY > 65) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        if (menuToggle && mobileNav) {
            menuToggle.addEventListener('click', function() {
                const isOpen = mobileNav.style.display !== 'none';
                mobileNav.style.display = isOpen ? 'none' : 'flex';
                menuIcon.style.display = isOpen ? 'block' : 'none';
                closeIcon.style.display = isOpen ? 'none' : 'block';
                document.body.style.overflow = isOpen ? '' : 'hidden';
            });
        }
        if (closeMobileNav) {
            closeMobileNav.addEventListener('click', function() {
                mobileNav.style.display = 'none';
                menuIcon.style.display = 'block';
                closeIcon.style.display = 'none';
                document.body.style.overflow = '';
            });
        }

        if (searchTrigger && searchOverlay) {
            searchTrigger.addEventListener('click', function() {
                searchOverlay.style.display = 'flex';
                if (siteSearch) siteSearch.focus();
                document.body.style.overflow = 'hidden';
            });
        }
        if (closeSearch && searchOverlay) {
            closeSearch.addEventListener('click', function() {
                searchOverlay.style.display = 'none';
                document.body.style.overflow = '';
            });
        }
        if (siteSearch && searchResults) {
            siteSearch.addEventListener('input', function(e) {
                const q = e.target.value.toLowerCase().trim();
                const links = searchResults.querySelectorAll('a');
                links.forEach(a => {
                    a.style.display = a.textContent.toLowerCase().includes(q) ? 'flex' : 'none';
                });
            });
        }

        if (whatsappTrigger && whatsappOptions) {
            whatsappTrigger.addEventListener('click', function(e) {
                e.stopPropagation();
                const isOpen = whatsappOptions.style.display !== 'none';
                whatsappOptions.style.display = isOpen ? 'none' : 'flex';
            });
            document.addEventListener('click', function(e) {
                if (!whatsappTrigger.contains(e.target) && !whatsappOptions.contains(e.target)) {
                    whatsappOptions.style.display = 'none';
                }
            });
        }
    });
    </script>

    @yield('scripts')
</body>
</html>
