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
<header class="wrapper bg-soft-primary">
    <nav class="navbar navbar-expand-lg center-nav transparent navbar-dark position-absolute mnvnsc caret-none">
        <div class="container flex-lg-row flex-nowrap align-items-center">
            <div class="navbar-brand w-auto">
                <a href="{{ url($isAr ? '/ar' : '/') }}" class="pg-brand-lockup">
                    <img class="logo-dark" src="{{ asset('assets/images/logo-original.png') }}" alt="Partas General Contracting Co." style="height: 58px; width: auto;">
                    <img class="logo-light" src="{{ asset('assets/images/logo-white.png') }}" alt="Partas General Contracting Co." style="height: 58px; width: auto;">
                    <span class="pg-brand-text" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
                        <span class="pg-brand-main">{{ $isAr ? 'بارتاس' : 'PARTAS' }}</span>
                        <span class="pg-brand-sub">{{ $isAr ? 'للمقاولات العامة' : 'GENERAL CONTRACTING CO.' }}</span>
                    </span>
                </a>
            </div>
            <div class="navbar-collapse offcanvas offcanvas-nav offcanvas-start">
                <div class="offcanvas-header d-lg-none">
                    <a href="{{ url($isAr ? '/ar' : '/') }}" class="pg-brand-lockup">
                        <img src="{{ asset('assets/images/logo-white.png') }}" alt="{{ $isAr ? 'شركة بارتاس للمقاولات العامة' : 'Partas General Contracting Co.' }}" style="height: 50px; width: auto;">
                        <span class="pg-brand-text" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
                            <span class="pg-brand-main">{{ $isAr ? 'بارتاس' : 'PARTAS' }}</span>
                            <span class="pg-brand-sub">{{ $isAr ? 'للمقاولات العامة' : 'GENERAL CONTRACTING CO.' }}</span>
                        </span>
                    </a>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body m-auto d-flex flex-column h-100">
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-none d-md-block" href="{{ url($prefix . '/about-us') }}">{{ $isAr ? 'من نحن' : 'About' }}</a>
                            <a class="nav-link dropdown-toggle d-block d-md-none" data-bs-toggle="dropdown">{{ $isAr ? 'من نحن' : 'About' }}</a>
                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a class="dropdown-item" href="{{ url($prefix . '/about-us') }}">
                                        <img src="/assets/images/icons/gold/Overview.svg" width="30" height="30" alt="Overview"> {{ $isAr ? 'نبذة عن الشركة' : 'Overview' }}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="dropdown-item" href="{{ url($prefix . '/our-leadership') }}">
                                        <img src="/assets/images/icons/gold/Legacy-History.svg" width="30" height="30" alt="Our Leadership"> {{ $isAr ? 'قيادتنا' : 'Our Leadership' }}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="dropdown-item" href="{{ url($prefix . '/how-we-work') }}">
                                        <img src="/assets/images/icons/gold/Integrated-system-management.svg" width="30" height="30" alt="How We Work" loading="lazy"> {{ $isAr ? 'نظام إدارة متكامل' : 'How we work' }}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="dropdown-item" href="{{ url($prefix . '/company-profile') }}">
                                        <img src="/assets/images/icons/gold/Overview.svg" width="30" height="30" alt="Company Profile" loading="lazy"> {{ $isAr ? 'الملف التعريفي للشركة' : 'Company profile' }}
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="{{ url($prefix . '/services') }}">{{ $isAr ? 'خدماتنا' : 'Services' }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url($prefix . '/divisions') }}">{{ $isAr ? 'الأقسام' : 'Divisions' }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url($prefix . '/sustainability') }}">{{ $isAr ? 'الاستدامة' : 'Sustainability' }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url($prefix . '/licenses') }}">{{ $isAr ? 'التراخيص والشهادات' : 'Licenses' }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url($prefix . '/contact') }}">{{ $isAr ? 'التواصل' : 'Contact' }}</a></li>
                    </ul>
                    <div class="d-lg-none mt-auto pt-6 pb-6 order-4">
                        <a href="mailto:info@partasgen.com" class="link-inverse">info@partasgen.com</a>
                        <br>
                        <span dir="ltr">+966 53 910 8642</span> <br>
                        <nav class="nav social social-white mt-4">
                            <a href="https://www.linkedin.com/company/bec-arabia/" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="ti ti-linkedin"></i></a>
                            <a href="https://x.com/BEC_Arabia" target="_blank" rel="noopener" aria-label="Twitter"><i class="ti ti-twitter-alt"></i></a>
                        </nav>
                    </div>
                </div>
            </div>
            <div class="navbar-other w-auto d-flex mavmargin h-100">
                <ul class="navbar-nav flex-row align-items-center ms-auto">
                    <li class="nav-item srchs">
                        <a class="nav-link" data-bs-toggle="offcanvas" data-bs-target="#offcanvas-search" aria-label="Search"><i class="uil uil-search"></i></a>
                    </li>
                    <li class="nav-item srchs d-center">
                        <a class="nav-link d-center" href="{{ $toggleUrl }}" aria-label="{{ $isAr ? 'Switch to English' : 'Switch to Arabic' }}" title="{{ $isAr ? 'English' : 'العربية' }}">
                            @if($isAr)
                                <span class="lang-en-badge">EN</span>
                            @else
                                <img src="{{ asset('assets/images/icons/arabic-lang.svg') }}" alt="Switch to Arabic" style="width: 13px; height: 20px; object-fit: contain; display: block; margin: auto;">
                            @endif
                        </a>
                    </li>
                    <li class="nav-item srchs d-center d-none d-sm-block">
                        <a href="javascript:void(0);"
                           class="nav-link d-center"
                           title="{{ $isAr ? 'حمل البروشور' : 'Download Company Brochure' }}"
                           aria-label="Download Company Brochure"
                           data-brochure-download="1"
                           onclick="openLeadModal()">
                            <img src="/assets/images/icons/gold/profile-download.svg" alt="Download Company Brochure">
                        </a>
                    </li>
                    <li class="nav-item srchs d-center d-none d-sm-block">
                        <a class="nav-link d-center" href="{{ url($prefix . '/vendors-registration') }}" title="{{ $isAr ? 'تسجيل الموردين' : 'Vendor Registration' }}" aria-label="Vendor Registration">
                            <img src="/assets/images/icons/gold/vendor.svg" alt="Vendor Registration">
                        </a>
                    </li>
                    <li class="nav-item d-lg-none">
                        <button class="hamburger offcanvas-nav-btn" aria-label="Open navigation menu"><span></span></button>
                    </li>
                    <li class="vsnlgos">
                        <img src="{{ asset('assets/images/Saudi_Vision_2030_logo.webp') }}" alt="Saudi Vision 2030" loading="lazy" width="200" height="34">
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="offcanvas offcanvas-top bg-light" id="offcanvas-search" data-bs-scroll="true">
        <div class="container d-flex flex-row py-4">
            <form class="search-form w-100" action="{{ url($prefix . '/projects-main') }}">
                <input id="search-form" type="text" name="keyword" value=""
                    class="form-control" placeholder="{{ $isAr ? 'اكتب كلمة للبحث واضغط Enter...' : 'Type keyword and hit enter' }}">
            </form>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>
</header>
