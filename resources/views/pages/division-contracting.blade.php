@php
    $isAr = $isAr ?? (request()->is('ar') || request()->is('ar/*'));
    $prefix = $isAr ? '/ar' : '';
    $pageTitle = $isAr ? 'المقاولات والقوى العاملة | بارتاسجن للمقاولات العامة' : 'Contracting & Manpower Solutions | PARTASGEN Contracting';
@endphp
@extends('layouts.inner')

@section('title', $pageTitle)
@section('body_class', 'in-body')

@section('content')
<section class="wrapper banner-sc">
    <figure class="imgLiquid d-none d-md-block">
        <img src="{{ asset('assets/images/divisions/banner-contracting.jpg') }}" alt="{{ $isAr ? 'المقاولات والقوى العاملة' : 'Contracting & Manpower Solutions' }}">
    </figure>
    <figure class="imgLiquid d-block d-md-none">
        <img src="{{ asset('assets/images/divisions/banner-contracting.jpg') }}" alt="{{ $isAr ? 'المقاولات والقوى العاملة' : 'Contracting & Manpower Solutions' }}">
    </figure>
    <div class="container pt-md-21 pb-md-14 pt-16 pb-10">
        <div class="row align-items-center">
            <div class="col-md-12">
                <h1 class="mnttls text-white d-flex flex-wrap">
                    <div class="ovrhdn">
                        <div data-cue="slideInDown" data-group="bnr">
                            {{ $isAr ? 'المقاولات والقوى العاملة' : 'Contracting & Manpower Solutions' }}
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
                    <img src="{{ asset('assets/images/logo-original.png') }}" width="64" height="64" loading="lazy" alt="Partasgen Contracting" style="object-fit:contain;">
                    <div>
                        <div style="font-weight:800;font-size:18px;letter-spacing:1.2px;color:#9a7b32;">PARTASGEN</div>
                        <div style="font-weight:600;font-size:11px;letter-spacing:0.8px;color:#555;">CONTRACTING &amp; MANPOWER</div>
                    </div>
                </div>
                <div class="ovrhdn rounded-4 d-block d-lg-none mb-2" style="height: 350px;">
                    <figure class="imgfls ovrhdn rounded-4 imgLiquid">
                        <img src="{{ asset('assets/images/divisions/thumb-contracting.jpg') }}" class="img-fluid w-100" alt="{{ $isAr ? 'المقاولات والقوى العاملة' : 'Contracting & Manpower' }}">
                    </figure>
                </div>
                <ul class="color-list list-unstyled mb-8 mb-lg-0">
                    <li>
                        <p class="cl-pr mb-0 text-uppercase">{{ $isAr ? 'المقاولات' : 'Turnkey' }}</p>
                        <h5 class="text-uppercase mb-0">{{ $isAr ? 'مشاريع البناء المدني والتجاري والبنية التحتية' : 'Civil, Commercial & Infrastructure Contracting' }}</h5>
                    </li>
                    <li>
                        <p class="cl-pr mb-0 text-uppercase">{{ $isAr ? 'القوى العاملة' : 'Manpower' }}</p>
                        <h5 class="text-uppercase mb-0">{{ $isAr ? 'توفير مهندسين وفنيين وعمالة مهنية معتمدة' : 'Engineers, MEP Technicians & Certified Site Crew' }}</h5>
                    </li>
                    <li>
                        <p class="cl-pr mb-0 text-uppercase">{{ $isAr ? 'المعايير' : 'Compliance' }}</p>
                        <h5 class="text-uppercase mb-0">{{ $isAr ? 'الالتزام بأنظمة العمل السعودية ومعايير السلامة' : 'Saudi Labor Compliance & Strict Site Safety' }}</h5>
                    </li>
                </ul>
            </div>
            <div class="col-lg-6 order-lg-1 d-none d-lg-block" data-cues="slideInLeft">
                <div class="ovrhdn rounded-4 dvsndtls h-100">
                    <figure class="imgfls ovrhdn rounded-4 imgLiquid">
                        <img src="{{ asset('assets/images/divisions/thumb-contracting.jpg') }}" class="img-fluid w-100 mvlfrt1" alt="{{ $isAr ? 'المقاولات والقوى العاملة' : 'Contracting & Manpower' }}">
                    </figure>
                </div>
            </div>
        </div>

        <div class="row d-flex align-items-center pt-lg-14 pt-10">
            <div class="col-lg-12 order-lg-2" data-cues="slideInLeft">
                <div class="row gx-lg-12 gx-8">
                    <div class="col-lg-8">
                        <h2 class="text-uppercase sbttl dshelm mb-8">
                            {{ $isAr ? 'نظرة عامة على المقاولات والقوى العاملة' : 'Contracting & Manpower Overview' }}
                        </h2>
                        <div class="gen-list" data-snippet="true">
                            @if($isAr)
                                <ul>
                                    <li>تتولى شركة بارتاسجن للمقاولات العامة تنفيذ مشاريع البناء المتكامل والأعمال الإنشائية والبنية التحتية والأعمال الكهروميكانيكية وتشطيبات المباني التجارية والصناعية والسكنية في المملكة العربية السعودية.</li>
                                    <li>يقدّم قسم <a href="{{ url('/ar/service/manpower-solutions') }}" style="color:#9a7b32;">القوى العاملة</a> كوادر فنية وهندسية مؤهلة تشمل مهندسي المواقع ومراقبي الجودة (QA/QC) ومسؤولي السلامة والكهربائيين وفنيي التكييف والنجارين وحدادي التسليح ومشغلي المعدات.</li>
                                    <li>نلتزم بتطبيق جدول تنفيذ منضبط وفحص فني للعمالة قبل التوزيع لضمان جاهزية المواقع واستمرارية العمل وفق متطلبات المشاريع الكبرى.</li>
                                </ul>
                            @else
                                <ul>
                                    <li>Partasgen Contracting delivers full-scope building construction, civil structural works, infrastructure development, electromechanical installations, and commercial fit-out across Saudi Arabia.</li>
                                    <li>Our dedicated <a href="{{ url('/service/manpower-solutions') }}" style="color:#9a7b32;">Manpower Solutions</a> division supplies vetted civil engineers, QA/QC inspectors, safety officers, licensed MEP technicians, masons, steel fixers, shuttering carpenters, and heavy machinery operators.</li>
                                    <li>Every workforce deployment follows trade qualification testing, Saudi labor compliance, and scheduled site mobilization to keep project milestones on track.</li>
                                </ul>
                            @endif
                        </div>

                        <h3 class="text-uppercase fs-25 mb-5 text-primary">{{ $isAr ? 'خدمات القسم الرئيسية' : 'Core Division Services' }}</h3>
                        <div class="row g-4 mb-8">
                            <div class="col-md-6">
                                <div class="p-4 rounded-4 border bg-light h-100">
                                    <img src="{{ asset('assets/images/home/service-turnkey.jpg') }}" class="img-fluid rounded-3 mb-3 w-100" style="height:210px;object-fit:cover;" alt="{{ $isAr ? 'المقاولات العامة' : 'General Contracting' }}">
                                    <h4 class="text-primary mb-2">{{ $isAr ? 'المقاولات العامة والبناء' : 'General & Turnkey Contracting' }}</h4>
                                    <p class="mb-0">{{ $isAr ? 'تنفيذ الأعمال المدنية والخرسانية والواجهات والتشطيبات وإدارة المواقع من التأسيس حتى التسليم.' : 'Civil works, concrete structures, facades, MEP integration, and complete site execution from groundwork to handover.' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-4 rounded-4 border bg-light h-100">
                                    <img src="{{ asset('assets/images/home/service-manpower.jpg') }}" class="img-fluid rounded-3 mb-3 w-100" style="height:210px;object-fit:cover;" alt="{{ $isAr ? 'توفير القوى العاملة' : 'Technical Manpower Supply' }}">
                                    <h4 class="text-primary mb-2">{{ $isAr ? 'توفير القوى العاملة الفنية' : 'Technical Manpower Supply' }}</h4>
                                    <p class="mb-0">{{ $isAr ? 'تأمين الفرق الهندسية والفنية والحرفية المدربة لمشاريع المقاولات والبنية التحتية بعقود مرنة ومعتمدة.' : 'Trained site engineers, safety supervisors, MEP technicians, and structural craftsmen mobilized for active construction sites.' }}</p>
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
                            <h4 class="text-primary mb-3">{{ $isAr ? 'الاستفسار عن المقاولات والقوى العاملة' : 'Request Contracting or Manpower' }}</h4>
                            <p class="mb-4">{{ $isAr ? 'تواصل مع فريقنا في الرياض لمتطلبات المشاريع أو توفير الكوادر الفنية.' : 'Contact our Riyadh team for project tendering or skilled workforce mobilization.' }}</p>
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
                <a class="d-block div-a cl-in" href="{{ url($prefix . '/division/transportation-solutions') }}">
                    <div class="imblk ovrhdn rounded-4 mb-5">
                        <div class="lgtxt d-flex align-items-center">
                            <span class="pg-div-lockup" dir="ltr">
                                <img src="{{ asset('assets/images/logo-original.png') }}" alt="Partasgen Transportation">
                                <span class="pg-div-brand">
                                    <strong>PARTAS</strong>
                                    <small>GENERAL</small>
                                </span>
                                <span class="pg-div-sep"></span>
                                <span class="pg-div-label">TRANSPORTATION</span>
                            </span>
                        </div>
                        <figure>
                            <img src="{{ asset('assets/images/divisions/thumb-transportation.jpg') }}" class="img-fluid w-100 mvlfrt1" alt="{{ $isAr ? 'خدمات النقل الثقيل والفاخر' : 'Heavy & Luxury Transportation' }}" loading="lazy">
                        </figure>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="text-uppercase logo-text dgb mb-md-0">
                            {{ $isAr ? 'خدمات النقل الثقيل والفاخر' : 'Heavy & Luxury Transportation' }}
                        </h3>
                        <span class="more-btn"><i class="ti {{ $isAr ? 'ti-arrow-left' : 'ti-arrow-right' }}"></i></span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
