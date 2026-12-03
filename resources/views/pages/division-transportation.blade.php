@php
    $isAr = $isAr ?? (request()->is('ar') || request()->is('ar/*'));
    $prefix = $isAr ? '/ar' : '';
    $pageTitle = $isAr ? 'خدمات النقل الثقيل والفاخر | بارتاسجن للمقاولات العامة' : 'Heavy & Luxury Transportation | PARTASGEN Contracting';
@endphp
@extends('layouts.inner')

@section('title', $pageTitle)
@section('body_class', 'in-body')

@section('content')
<section class="wrapper banner-sc">
    <figure class="imgLiquid d-none d-md-block">
        <img src="{{ asset('assets/images/divisions/banner-transportation.jpg') }}" alt="{{ $isAr ? 'خدمات النقل الثقيل والفاخر' : 'Heavy & Luxury Transportation' }}">
    </figure>
    <figure class="imgLiquid d-block d-md-none">
        <img src="{{ asset('assets/images/divisions/banner-transportation.jpg') }}" alt="{{ $isAr ? 'خدمات النقل الثقيل والفاخر' : 'Heavy & Luxury Transportation' }}">
    </figure>
    <div class="container pt-md-21 pb-md-14 pt-16 pb-10">
        <div class="row align-items-center">
            <div class="col-md-12">
                <h1 class="mnttls text-white d-flex flex-wrap">
                    <div class="ovrhdn">
                        <div data-cue="slideInDown" data-group="bnr">
                            {{ $isAr ? 'خدمات النقل الثقيل والفاخر' : 'Heavy & Luxury Transportation' }}
                        </div>
                    </div>
                </h1>
            </div>
        </div>
    </div>
</section>

<section class="wrapper">
    <div class="container py-lg-14 py-10">
        <div class="row d-flex align-items-stretch gx-lg-12 gy-lg-12">
            <div class="col-lg-6 order-lg-2 h-100" data-cues="slideInLeft">
                <div class="d-inline-flex align-items-center gap-3 mb-8" dir="ltr">
                    <img src="{{ asset('assets/images/logo-original.png') }}" width="64" height="64" loading="lazy" alt="Partasgen Transportation" style="object-fit:contain;">
                    <div>
                        <div style="font-weight:800;font-size:18px;letter-spacing:1.2px;color:#9a7b32;">PARTASGEN</div>
                        <div style="font-weight:600;font-size:11px;letter-spacing:0.8px;color:#555;">TRANSPORTATION DIVISION</div>
                    </div>
                </div>
                <div class="ovrhdn rounded-4 d-block d-lg-none mb-2" style="height: 350px;">
                    <figure class="imgfls ovrhdn rounded-4 imgLiquid">
                        <img src="{{ asset('assets/images/divisions/thumb-transportation.jpg') }}" class="img-fluid w-100" alt="{{ $isAr ? 'خدمات النقل الثقيل والفاخر' : 'Heavy & Luxury Transportation' }}">
                    </figure>
                </div>
                <ul class="color-list list-unstyled mb-8 mb-lg-0">
                    <li>
                        <p class="cl-pr mb-0 text-uppercase">{{ $isAr ? 'النقل الثقيل' : 'Heavy Fleet' }}</p>
                        <h5 class="text-uppercase mb-0">{{ $isAr ? 'نقل المعدات الثقيلة ومواد البناء والحمولات الضخمة' : 'Equipment Haulage, Flatbeds & Bulk Site Logistics' }}</h5>
                    </li>
                    <li>
                        <p class="cl-pr mb-0 text-uppercase">{{ $isAr ? 'النقل الفاخر' : 'Executive VIP' }}</p>
                        <h5 class="text-uppercase mb-0">{{ $isAr ? 'سيارات فاخرة وسائقون محترفون لكبار الشخصيات والتنفيذيين' : 'Chauffeur-Driven Luxury Sedans & VIP SUVs' }}</h5>
                    </li>
                    <li>
                        <p class="cl-pr mb-0 text-uppercase">{{ $isAr ? 'التغطية' : 'Coverage' }}</p>
                        <h5 class="text-uppercase mb-0">{{ $isAr ? 'تشغيل موثوق داخل الرياض وجميع مناطق المملكة' : 'Riyadh & Nationwide KSA Fleet Operations' }}</h5>
                    </li>
                </ul>
            </div>
            <div class="col-lg-6 order-lg-1 d-none d-lg-block" data-cues="slideInLeft">
                <div class="ovrhdn rounded-4 dvsndtls h-100">
                    <figure class="imgfls ovrhdn rounded-4 imgLiquid">
                        <img src="{{ asset('assets/images/divisions/thumb-transportation.jpg') }}" class="img-fluid w-100 mvlfrt1" alt="{{ $isAr ? 'خدمات النقل الثقيل والفاخر' : 'Heavy & Luxury Transportation' }}">
                    </figure>
                </div>
            </div>
        </div>

        <div class="row d-flex align-items-center pt-lg-14 pt-10">
            <div class="col-lg-12 order-lg-2" data-cues="slideInLeft">
                <div class="row gx-lg-12 gx-8">
                    <div class="col-lg-8">
                        <h2 class="text-uppercase sbttl dshelm mb-8">
                            {{ $isAr ? 'نظرة عامة على خدمات النقل' : 'Transportation Division Overview' }}
                        </h2>
                        <div class="gen-list" data-snippet="true">
                            @if($isAr)
                                <ul>
                                    <li>يقدّم قسم النقل في بارتاسجن حلول النقل الثقيل للمشاريع واللوجستيات إلى جانب خدمات النقل الفاخر للتنفيذيين والوفود الرسمية في المملكة العربية السعودية.</li>
                                    <li>تشمل خدمات النقل الثقيل شاحنات السطحة واللوابد ونقل المعدات الإنشائية والحديد والخرسانة مسبقة الصب والمواد الميدانية وفق مواعيد دقيقة ومعايير سلامة مرورية معتمدة.</li>
                                    <li>تشمل خدمات النقل الفاخر أسطولاً حديثاً من السيارات الفارهة وسيارات الدفع الرباعي التنفيذية مع سائقين محترفين لتنقلات الإدارة العليا والضيوف والمطارات والاجتماعات.</li>
                                </ul>
                            @else
                                <ul>
                                    <li>Partasgen Transportation delivers both Heavy Transport logistics for construction and industrial sites and Luxury Chauffeur Transport for corporate executives and VIP guests across Saudi Arabia.</li>
                                    <li>Our Heavy Transport fleet handles flatbed haulage, low-bed machinery mobilization, structural steel delivery, bulk building materials, and scheduled site-to-site logistics.</li>
                                    <li>Our Luxury Transport service operates late-model executive sedans and VIP SUVs with uniformed chauffeurs for airport transfers, corporate delegations, and daily executive travel.</li>
                                </ul>
                            @endif
                        </div>

                        <h3 class="text-uppercase fs-25 mb-5 text-primary">{{ $isAr ? 'خدمات النقل المتخصصة' : 'Our Transportation Services' }}</h3>
                        <div class="row g-4 mb-8">
                            <div class="col-md-6">
                                <div class="p-4 rounded-4 border bg-light h-100">
                                    <img src="{{ asset('assets/images/divisions/transport-heavy.jpg') }}" class="img-fluid rounded-3 mb-3 w-100" style="height:210px;object-fit:cover;" alt="{{ $isAr ? 'خدمات النقل الثقيل' : 'Heavy Transport Services' }}">
                                    <h4 class="text-primary mb-2">{{ $isAr ? 'خدمات النقل الثقيل' : 'Heavy Transport Services' }}</h4>
                                    <p class="mb-0">{{ $isAr ? 'نقل المعدات الثقيلة والحفارات والرافعات والشحنات الإنشائية بين المدن والمواقع بشاحنات مجهزة وتراخيص نقل معتمدة.' : 'Low-bed machinery haulage, flatbed freight, steel & material transport, and inter-city logistics for active project sites.' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-4 rounded-4 border bg-light h-100">
                                    <img src="{{ asset('assets/images/divisions/transport-luxury.jpg') }}" class="img-fluid rounded-3 mb-3 w-100" style="height:210px;object-fit:cover;" alt="{{ $isAr ? 'خدمات النقل الفاخر' : 'Luxury Transport Services' }}">
                                    <h4 class="text-primary mb-2">{{ $isAr ? 'خدمات النقل الفاخر' : 'Luxury Transport Services' }}</h4>
                                    <p class="mb-0">{{ $isAr ? 'سيارات فاخرة ومجهزة بالكامل مع سائقين مدربين لاستقبال المطارات والوفود الرسمية والتنقل التنفيذي داخل الرياض والمملكة.' : 'Executive sedans and VIP SUVs with professional chauffeurs for corporate travel, airport transfers, and official delegations.' }}</p>
                                </div>
                            </div>
                        </div>

                        <h3 class="text-uppercase fs-25 mb-5 text-primary">{{ $isAr ? 'تواصل معنا' : 'Connect With Us' }}</h3>
                        <nav class="nav social-nws sclftrs mb-0">
                            <a href="{{ url($prefix . '/contact') }}" aria-label="Contact Partasgen"><i class="ti ti-mail"></i></a>
                            <a href="https://www.linkedin.com/company/bec-arabia/" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="ti ti-linkedin"></i></a>
                        </nav>
                    </div>
                    <div class="col-lg-4 order-lg-1">
                        <div class="p-5 rounded-4 bg-light border">
                            <h4 class="text-primary mb-3">{{ $isAr ? 'احجز أسطول النقل' : 'Book Fleet & Transport Services' }}</h4>
                            <p class="mb-4">{{ $isAr ? 'اطلب عرض سعر للنقل الثقيل للمشاريع أو عقود النقل الفاخر للشركات.' : 'Request a quote for heavy project haulage or corporate luxury transport contracts.' }}</p>
                            <a href="{{ url($prefix . '/contact') }}" class="btn btn-primary w-100">{{ $isAr ? 'تواصل معنا' : 'Contact Us' }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="wrapper bg-gray-grad o-divisions">
    <div class="container py-lg-14 py-10">
        <div class="txt-rgt-btms mb-8">
            <h2 class="sbttl dshelm mb-0">{{ $isAr ? 'القسم الآخر' : 'Other Division' }}</h2>
        </div>
        <div class="row">
            <div class="col-lg-6 col-md-8">
                <a class="d-block div-a cl-in" href="{{ url($prefix . '/division/contracting-solutions') }}">
                    <div class="imblk ovrhdn rounded-4 mb-5">
                        <div class="lgtxt d-flex align-items-center">
                            <span class="pg-div-lockup" dir="ltr">
                                <img src="{{ asset('assets/images/logo-original.png') }}" alt="Partasgen Contracting">
                                <span class="pg-div-brand">
                                    <strong>PARTAS</strong>
                                    <small>GENERAL</small>
                                </span>
                                <span class="pg-div-sep"></span>
                                <span class="pg-div-label">CONTRACTING</span>
                            </span>
                        </div>
                        <figure>
                            <img src="{{ asset('assets/images/divisions/thumb-contracting.jpg') }}" class="img-fluid w-100 mvlfrt1" alt="{{ $isAr ? 'المقاولات العامة' : 'Contracting' }}" loading="lazy">
                        </figure>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="text-uppercase logo-text dgb mb-md-0">
                            {{ $isAr ? 'المقاولات العامة' : 'Contracting' }}
                        </h3>
                        <span class="more-btn"><i class="ti {{ $isAr ? 'ti-arrow-left' : 'ti-arrow-right' }}"></i></span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
