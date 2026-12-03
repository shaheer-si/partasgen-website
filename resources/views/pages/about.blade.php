@php
    $isAr = $isAr ?? (request()->is('ar') || request()->is('ar/*'));
    $prefix = $isAr ? '/ar' : '';
@endphp
@extends('layouts.inner')

@section('title', $isAr ? 'من نحن | شركة بارتاسجن للمقاولات العامة' : 'About Us | PARTASGEN Contracting Saudi Arabia')
@section('body_class', 'in-body')

@section('styles')
<style>
/* Golden & White Hexagon Theme + Clean Responsive Mobile Layout */
.hex1, .hex2 {
    position: relative;
}
.hex > * {
    position: relative;
    z-index: 1;
}
.hex-b, .hex-b-rev {
    background-image: none !important;
    color: #ffffff !important;
}
.hex-b::before, .hex-b-rev::before {
    content: "";
    position: absolute;
    inset: 4px;
    background: linear-gradient(135deg, #b39140 0%, #9a7b32 55%, #826524 100%);
    -webkit-clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);
    clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);
    z-index: 0;
    pointer-events: none;
}
.hex-g, .hex-g-rev {
    background-image: none !important;
    color: #1f242c !important;
}
.hex-g::before, .hex-g-rev::before {
    content: "";
    position: absolute;
    inset: 4px;
    background: #ffffff;
    -webkit-clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);
    clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);
    z-index: 0;
    pointer-events: none;
}
.hex-g::after, .hex-g-rev::after {
    content: "";
    position: absolute;
    inset: 2px;
    background: rgba(154, 123, 50, 0.35);
    -webkit-clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);
    clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);
    z-index: -1;
    pointer-events: none;
}

@media (max-width: 991.98px) {
    .hex-cont {
        margin: 0 auto 2.5rem !important;
    }
}

h2.dshelm {
    color: #9a7b32 !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    position: relative;
    padding-top: 13px;
    font-size: 2.1rem !important;
    line-height: 1.15 !important;
}
h2.dshelm::before {
    content: "" !important;
    position: absolute !important;
    width: 50px !important;
    height: 3px !important;
    background: #9a7b32 !important;
    top: 0 !important;
    left: 0 !important;
}
[dir="rtl"] h2.dshelm::before {
    left: auto !important;
    right: 0 !important;
}

.hex .lf-tlb {
    font-size: 2rem !important;
    line-height: 2rem !important;
    font-weight: 700 !important;
    margin-bottom: 0;
    text-align: center !important;
}
.hex-b .lf-tlb, .hex-b-rev .lf-tlb { color: #ffffff !important; }
.hex-g .lf-tlb, .hex-g-rev .lf-tlb { color: #1f242c !important; }
.hex-b img.ic-icon, .hex-b-rev img.ic-icon { filter: brightness(0) invert(1); }

.hex-b p, .hex-b-rev p { color: #ffffff !important; }
.hex-g p, .hex-g-rev p { color: #2d333d !important; }

.hex .ic-para {
    font-size: 11px !important;
    line-height: 15px !important;
    letter-spacing: 0.3px !important;
    text-align: center !important;
}

@media (max-width: 767.98px) {
    .hex-cont {
        width: 100% !important;
        max-width: 360px !important;
        min-height: auto !important;
        display: grid !important;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        justify-items: center;
        margin: 0 auto 2.5rem !important;
    }
    .hex-cont .hex,
    .hex-cont .hex1,
    .hex-cont .hex2,
    .hex-cont .hex3,
    .hex-cont .hex4,
    .hex-cont .hex5,
    .hex-cont .hex6,
    .hex-cont .hex7 {
        position: relative !important;
        top: auto !important;
        left: auto !important;
        right: auto !important;
        width: 164px !important;
        height: 148px !important;
        padding: 12px 20px !important;
        margin: 0 !important;
    }
    .hex-cont .hex7 {
        grid-column: span 2;
    }
    .hex-cont img.ic-icon {
        height: 24px !important;
    }
    .hex-cont .hex .lf-tlb {
        font-size: 1.15rem !important;
        line-height: 1.2 !important;
        margin-top: 6px !important;
    }
    .hex-cont .hex .ic-para {
        font-size: 8px !important;
        line-height: 10.5px !important;
        letter-spacing: 0.15px !important;
        margin-top: 4px !important;
    }

    /* Match mobile alignment of metrics grid below with centered 2-col hexagons above */
    #experience-section .d-flex.justify-content-sm-end {
        display: block !important;
        width: 100% !important;
    }
    #experience-section .ic-list,
    #experience-section .ic-list.first,
    #experience-section .ic-list.last {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 16px 12px !important;
        width: 100% !important;
        max-width: 360px !important;
        margin: 0 auto 16px !important;
        padding: 0 !important;
        position: static !important;
    }
    #experience-section .ic-list li,
    #experience-section .ic-list.first li,
    #experience-section .ic-list.last li {
        position: static !important;
        float: none !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        height: auto !important;
        margin: 0 !important;
        padding: 14px 6px !important;
        display: flex !important;
        justify-content: center !important;
        text-align: center !important;
        border-bottom: 1px solid rgba(154, 123, 50, 0.22) !important;
    }
    #experience-section .ic-list.first li:last-child {
        grid-column: span 2 !important;
        max-width: 200px !important;
        justify-self: center !important;
    }
    #experience-section .ic-list .ic-div {
        position: static !important;
        width: 100% !important;
        margin: 0 auto !important;
        padding: 0 !important;
        text-align: center !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        border: none !important;
    }
    #experience-section .ic-list .ic-div img.ic-icon {
        margin: 0 auto !important;
        height: 36px !important;
    }
    #experience-section .ic-list .tltb {
        font-size: 1.75rem !important;
        line-height: 1.15 !important;
        margin-top: 10px !important;
    }
    #experience-section .ic-list .ic-para {
        font-size: 10px !important;
        line-height: 1.35 !important;
        white-space: normal !important;
    }
}

.tltb {
    color: #1f242c !important;
    font-weight: 700 !important;
    font-size: 2.2rem !important;
    line-height: 2.2rem !important;
    margin-top: 15px !important;
}
.ic-list .ic-para {
    color: #3a3a3a !important;
    font-size: 11.5px !important;
    letter-spacing: 0.3px !important;
    font-weight: 600 !important;
}

/* Partasgen Mission, Vision, and Values Section (BEC Structure + Architectural Glass Texture) */
#values {
    position: relative !important;
    background: linear-gradient(105deg, rgba(112, 86, 28, 0.92) 0%, rgba(154, 123, 50, 0.78) 52%, rgba(154, 123, 50, 0.48) 100%),
                url('{{ asset('assets/bec/img/vis-bg.jpg') }}') center center / cover no-repeat !important;
}
#values .sbttl {
    font-weight: 700 !important;
    color: #ffffff !important;
    letter-spacing: 0.5px;
    line-height: 1.15;
}
#values .b-icon {
    width: 72px !important;
    height: 72px !important;
    line-height: 68px !important;
    background: #9a7b32 !important;
    border: 1.5px solid rgba(255, 255, 255, 0.4) !important;
    border-radius: 50% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25) !important;
    flex-shrink: 0;
}
#values .b-icon img {
    width: 38px !important;
    height: 38px !important;
    object-fit: contain !important;
}
#values .mis-row {
    position: relative;
}
@media (min-width: 768px) {
    #values .mis-row:after {
        content: "" !important;
        width: 1px !important;
        height: 100% !important;
        background: rgba(255, 255, 255, 0.25) !important;
        position: absolute !important;
        top: 0 !important;
        left: 50% !important;
        display: block !important;
    }
}
#values .accordion-wrapper .card {
    background: transparent !important;
    border: none !important;
}
#values .accordion-wrapper .card-header {
    background: transparent !important;
    border: none !important;
    padding: 0 !important;
}
#values .accordion-wrapper .card-header button {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    width: 100% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 8px 0 !important;
    position: relative !important;
    color: #ffffff !important;
    cursor: pointer !important;
}
#values .accordion-wrapper .card-header button:before,
#values .accordion-wrapper .card-header button:after {
    display: none !important;
}
#values .p-div {
    display: flex !important;
    align-items: center !important;
    gap: 16px;
}
#values .p-icon {
    width: 52px !important;
    height: 52px !important;
    border-radius: 50% !important;
    background: #ffffff !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.2) !important;
}
#values .p-icon img {
    width: 28px !important;
    height: 28px !important;
    object-fit: contain !important;
}
#values .valuesttl {
    font-size: 1.15rem !important;
    font-weight: 600 !important;
    letter-spacing: 0.5px !important;
    color: #ffffff !important;
    margin-bottom: 0 !important;
    text-transform: uppercase !important;
}
#values .acc-arrow {
    width: 34px !important;
    height: 34px !important;
    border-radius: 50% !important;
    border: 1.5px solid rgba(255, 255, 255, 0.45) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: #ffffff !important;
    font-size: 12px !important;
    flex-shrink: 0 !important;
    transition: transform 0.25s ease, background 0.25s ease;
}
#values .accordion-wrapper .card-header button:not(.collapsed) .acc-arrow {
    transform: rotate(180deg);
    background: rgba(255, 255, 255, 0.15);
    border-color: #ffffff;
}
#values hr.hr-white {
    border: none !important;
    height: 1px !important;
    background: rgba(255, 255, 255, 0.2) !important;
    margin: 14px 0 !important;
}

</style>
@endsection

@section('content')
<section class="wrapper banner-sc">
    <figure class="imgLiquid">
        <img src="{{ asset('assets/images/about-hero.jpg') }}" alt="{{ $isAr ? 'من نحن - بارتاسجن للمقاولات' : 'About Partasgen Contracting' }}" width="1920" height="720" fetchpriority="high">
    </figure>
    <div class="container pt-md-21 pb-md-14 pt-16 pb-10">
        <div class="row align-items-center">
            <div class="col-md-12 ">
                <h1 class="mnttls text-white d-flex flex-wrap">
                    <div class="ovrhdn">
                        <div data-cue="slideInDown" data-group="bnr">{{ $isAr ? 'من نحن' : 'About Us' }}</div>
                    </div>
                </h1>
                <div class="ovrhdn">
                    <p class="mb-3 mb-md-0" data-cue="slideInDown" data-group="bnr">
                        {{ $isAr ? 'نبني إرثاً مستداماً للأجيال القادمة' : 'Building a sustainable legacy for future generations' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="wrapper " id="overview">
    <div class="container py-lg-14 py-10">
        <div class="row d-flex align-items-stretch gx-lg-12 gy-lg-12 gy-8">
            <!--col-->
            <div class="col-md-6 order-md-2" data-cues="slideInLeft" data-interval="-200">
                <h2 class="sbttl dshelm mb-5">{{ $isAr ? 'نبذة عن الشركة' : 'Overview' }}</h2>
                <div class="rounded-4 overflow-hidden d-block d-md-none mb-3">
                    <img src="{{ asset('assets/images/about-overview.jpg') }}" class="img-fluid w-100" alt="{{ $isAr ? 'عمليات بارتاسجن للمقاولات في الرياض' : 'Partasgen Contracting Operations in Riyadh' }}" style="object-fit: cover; max-height: 360px;">
                </div>
                <div data-snippet="true">
                @if($isAr)
                    <p>تتخذ شركة بارتاسجن للمقاولات العامة من مدينة الرياض في المملكة العربية السعودية مقراً رئيسياً لها، وتعمل كشريك موثوق في مجال الإنشاءات وتوفير القوى العاملة وخدمات النقل، حيث تنفذ <a href="{{ url('/ar/service/mep-services') }}" style="color:#9a7b32; font-weight: 600;">الأعمال الكهروميكانيكية</a> و<a href="{{ url('/ar/service/infrastructure') }}" style="color:#9a7b32; font-weight: 600;">مشاريع البنية التحتية</a> و<a href="{{ url('/ar/service/landscaping-and-lantation') }}" style="color:#9a7b32; font-weight: 600;">تنسيق المواقع والتشجير</a> و<a href="{{ url('/ar/divisions') }}" style="color:#9a7b32; font-weight: 600;">حلول المقاولات والنقل المتكاملة</a> في جميع أنحاء المملكة.</p>
                    <p>وإلى جانب <a href="{{ url('/ar/division/contracting-solutions') }}" style="color:#9a7b32; font-weight: 600;">المقاولات العامة</a>، ندعم عملاءنا في كافة مراحل المشروع بدءاً من تجهيز المواقع و<a href="{{ url('/ar/service/manpower-solutions') }}" style="color:#9a7b32; font-weight: 600;">تعبئة الكوادر الفنية المؤهلة</a> و<a href="{{ url('/ar/division/transportation-solutions') }}" style="color:#9a7b32; font-weight: 600;">خدمات النقل الثقيل والتنفيذي</a> وصولاً إلى التشغيل والتسليم النهائي مع الالتزام الصارم بالجودة والسلامة والمواعيد.</p>
                @else
                    <p>Based in Riyadh, Saudi Arabia, Partasgen General Contracting Co. is a construction, skilled manpower, and transport company executing civil works, <a href="{{ url('/service/mep-services') }}" style="color:#9a7b32; font-weight: 600;">electromechanical installations</a>, <a href="{{ url('/service/infrastructure') }}" style="color:#9a7b32; font-weight: 600;">infrastructure</a>, <a href="{{ url('/service/landscaping-and-lantation') }}" style="color:#9a7b32; font-weight: 600;">landscaping</a>, and integrated <a href="{{ url('/divisions') }}" style="color:#9a7b32; font-weight: 600;">contracting &amp; transport solutions</a> across the Kingdom.</p>

                    <p>Beyond <a href="{{ url('/division/contracting-solutions') }}" style="color:#9a7b32; font-weight: 600;">general contracting</a>, we support clients through every stage of a project. From early site mobilization, certified <a href="{{ url('/service/manpower-solutions') }}" style="color:#9a7b32; font-weight: 600;">manpower deployment</a>, and <a href="{{ url('/division/transportation-solutions') }}" style="color:#9a7b32; font-weight: 600;">heavy and executive transport</a> to commissioning and final handover, our teams maintain clear safety standards and reliable schedules on every site.</p>
                @endif
                </div>
            </div>
            <!--col-->
            <div class="col-md-6 order-md-1 d-none d-md-block" data-cues="slideInLeft" data-duration="2000">
                <div class="ovrhdn rounded-4 ftrvd h-100">
                    <img src="{{ asset('assets/images/about-overview.jpg') }}" class="img-fluid w-100 h-100" alt="{{ $isAr ? 'عمليات بارتاسجن للمقاولات في الرياض' : 'Partasgen Contracting Operations in Riyadh' }}" style="object-fit: cover; min-height: 380px;">
                </div>
            </div>
        </div>
    </div>
</section>
<section class="wrapper" id="experience-section">
    <div class="container pt-0 pb-0">
        <hr class="black op-35 mt-0 mb-0">
    </div>
    <div class="container py-lg-14 py-10">
        <h2 class="sbttl dshelm mb-5 text-uppercase">{!! $isAr ? 'خبرتنا <br>وكفاءتنا' : 'OUR EXPERIENCE <br>AND EXPERTISE' !!}</h2>
        <div class="row gx-lg-12 gy-lg-12">
            <!--col (Honeycomb 7 Hexagons)-->
            <div class="col-lg-4" data-cues="slideInLeft" data-interval="-200">
                <div class="position-relative mt-15 hex-cont">
                    <div class="hex-b d-flex flex-column align-items-center justify-content-center hex1 hex">
                        <img src="/assets/images/icons/gold/5.svg" class="ic-icon" loading="lazy" alt="25 Years in Construction">
                        <p class="sbttl mt-3 fw-bold counter lf-tlb">25</p>
                        <p class="ic-para mb-0 fw-normal text-uppercase text-center">
                            YEARS IN <br>CONSTRUCTION</p>
                    </div>
                    <div class="hex-g d-flex flex-column align-items-center justify-content-center hex2 hex">
                        <img src="/assets/images/icons/gold/6.svg" class="ic-icon" loading="lazy" alt="120 Projects Delivered">
                        <p class="sbttl mt-3 fw-bold counter lf-tlb">120</p>
                        <p class="ic-para mb-0 fw-normal text-uppercase text-center">
                            PROJECTS <br>DELIVERED</p>
                    </div>
                    <div class="hex-g-rev d-flex flex-column align-items-center justify-content-center hex3 hex">
                        <img src="/assets/images/icons/gold/7.svg" class="ic-icon" loading="lazy" alt="5 Million Total Built-Up Area">
                        <p class="sbttl mt-3 fw-bold counter lf-tlb">5 MILLION</p>
                        <p class="ic-para mb-0 fw-normal text-uppercase text-center">
                            TOTAL BUILT-UP <br>AREA</p>
                    </div>
                    <div class="hex-b d-flex flex-column align-items-center justify-content-center hex4 hex">
                        <img src="/assets/images/icons/gold/8.svg" class="ic-icon" loading="lazy" alt="10,000 Professionals In Our Talent Pool">
                        <p class="sbttl mt-3 fw-bold counter lf-tlb">10,000</p>
                        <p class="ic-para mb-0 fw-normal text-uppercase text-center">
                            PROFESSIONALS IN OUR <br>TALENT POOL</p>
                    </div>
                    <div class="hex-b-rev d-flex flex-column align-items-center justify-content-center hex5 hex">
                        <img src="/assets/images/icons/gold/9.svg" class="ic-icon" loading="lazy" alt="600 Engineers & Technicians">
                        <p class="sbttl mt-3 fw-bold counter lf-tlb">600</p>
                        <p class="ic-para mb-0 fw-normal text-uppercase text-center">
                            ENGINEERS &amp; <br>TECHNICIANS</p>
                    </div>
                    <div class="hex-g d-flex flex-column align-items-center justify-content-center hex6 hex">
                        <img src="/assets/images/icons/gold/11.svg" class="ic-icon" loading="lazy" alt="1,000 Plants, Machinery & Vehicles">
                        <p class="sbttl mt-3 fw-bold counter lf-tlb">1,000</p>
                        <p class="ic-para mb-0 fw-normal text-uppercase text-center">
                            PLANTS, MACHINERY, <br>&amp; VEHICLES</p>
                    </div>
                    <div class="hex-g-rev d-flex flex-column align-items-center justify-content-center hex7 hex">
                        <img src="/assets/images/icons/gold/10.svg" class="ic-icon" loading="lazy" alt="2,000 Suppliers & Contracting Partners">
                        <p class="sbttl mt-3 fw-bold counter lf-tlb">2,000</p>
                        <p class="ic-para mb-0 fw-normal text-uppercase text-center">
                            SUPPLIERS &amp; <br>CONTRACTING <br>PARTNERS</p>
                    </div>
                </div>
            </div>
            <!--col (Metrics Grid)-->
            <div class="col-lg-8" data-cues="slideInLeft" data-duration="2000">
                <ul class="ic-list list-unstyled d-flex justify-content-end first flex-row flex-wrap flex-sm-nowrap">
                    <li>
                        <div class="ic-div">
                            <img src="/assets/images/icons/gold/2.svg" class="ic-icon" loading="lazy" alt="$8 Billion Value">
                            <p class="sbttl counter tltb">$8</p>
                            <p class="ic-para mb-0 fw-normal text-uppercase">
                                BILLION VALUE OF <br>COMPLETED PROJECTS</p>
                        </div>
                    </li>
                    <li>
                        <div class="ic-div me-4">
                            <img src="/assets/images/icons/gold/2.svg" class="ic-icon" loading="lazy" alt="$4 Billion Value">
                            <p class="sbttl counter tltb">$4</p>
                            <p class="ic-para mb-0 fw-normal text-uppercase">
                                BILLION VALUE OF ONGOING <br>PROJECTS</p>
                        </div>
                    </li>
                    <li>
                        <div class="ic-div">
                            <img src="/assets/images/icons/gold/3.svg" class="ic-icon" loading="lazy" alt="100 Million Hours">
                            <p class="sbttl counter tltb">100</p>
                            <p class="ic-para mb-0 fw-normal text-uppercase">
                                MILLION HOURS <br>WITHOUT LTI</p>
                        </div>
                    </li>
                </ul>
                <hr class="black op-35 mt-4 mb-4 d-none d-sm-block">
                <div class="d-flex justify-content-sm-end">
                    <ul class="ic-list list-unstyled d-flex justify-content-end last flex-column flex-sm-row">
                        <li>
                            <div class="ic-div me-3">
                                <img src="/assets/images/icons/gold/1.svg" class="ic-icon" loading="lazy" alt="07 Concrete Production Plants">
                                <p class="sbttl tltb counter">07</p>
                                <p class="ic-para mb-0 fw-normal text-uppercase">
                                    CONCRETE PRODUCTION <br>PLANTS</p>
                            </div>
                        </li>
                        <li>
                            <div class="ic-div">
                                <img src="/assets/images/icons/gold/4.svg" class="ic-icon" loading="lazy" alt="06 International Certificates">
                                <p class="sbttl tltb counter">06</p>
                                <p class="ic-para mb-0 fw-normal text-uppercase">
                                    INTERNATIONAL <br>CERTIFICATES</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="wrapper text-white o-values bg-bg" id="values">
    <div class="container py-lg-14 py-10">
        <div class="row d-flex gx-lg-12 mis-row">
            <div class="col-md-6">
                <div class="d-flex align-items-center justify-content-between mb-5">
                    <h2 class="sbttl mb-0 text-white text-uppercase">{!! $isAr ? 'رسالتنا' : 'OUR <br>MISSION' !!}</h2>
                    <div class="b-icon">
                        <img alt="{{ $isAr ? 'رسالتنا' : 'OUR MISSION' }}" loading="lazy" src="/assets/images/icons/gold/mission.svg">
                    </div>
                </div>
                <p class="text-white" style="opacity: 0.92; line-height: 1.8;">
                    {{ $isAr ? 'تخطيط وبناء مساحات متينة وعالية الجودة في المملكة العربية السعودية بالاعتماد على الهندسة العملية والفرق المؤهلة والشراكات الموثوقة والتنفيذ الميداني المتقن.' : 'To plan and build durable, high quality spaces across Saudi Arabia using practical engineering, skilled teams, trusted partners, and dependable site execution.' }}
                </p>
            </div>
            <div class="col-md-6 mt-5 mt-md-0">
                <div class="d-flex align-items-center justify-content-between mb-5">
                    <h2 class="sbttl mb-0 text-white text-uppercase">{!! $isAr ? 'رؤيتنا' : 'OUR <br>VISION' !!}</h2>
                    <div class="b-icon">
                        <img alt="{{ $isAr ? 'رؤيتنا' : 'OUR VISION' }}" loading="lazy" src="/assets/images/icons/gold/vision.svg">
                    </div>
                </div>
                <p class="text-white" style="opacity: 0.92; line-height: 1.8;">
                    {{ $isAr ? 'المساهمة في تطوير البنية التحتية الحديثة في المملكة بأعلى معايير الجودة والسلامة المهنية وممارسات البناء المسؤولة.' : 'Contributing to modern infrastructure across the Kingdom with consistent quality, workplace safety, and responsible building practices.' }}
                </p>
            </div>
        </div>

        <h2 class="sbttl mb-5 mt-md-10 mt-10 text-white text-uppercase">{{ $isAr ? 'قيمنا' : 'OUR VALUES' }}</h2>

        <div class="accordion accordion-wrapper" id="accordionExample">
            <div class="row gx-lg-8">
                <!-- Integrity -->
                <div class="col-lg-6">
                    <div class="card accordion-item mb-0">
                        <div class="card-header" id="headingOne">
                            <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                                aria-expanded="false" aria-controls="collapseOne">
                                <div class="p-div">
                                    <div class="p-icon">
                                        <img alt="Integrity" loading="lazy" src="/assets/images/icons/gold/v1.svg">
                                    </div>
                                    <h3 class="valuesttl">{{ $isAr ? 'النزاهة' : 'INTEGRITY' }}</h3>
                                </div>
                                <span class="acc-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </button>
                        </div>
                        <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne"
                            data-bs-parent="#accordionExample">
                            <div class="card-body text-white pt-2 pb-3 ps-5"><p class="mb-0 text-white" style="opacity: 0.9;">{{ $isAr ? 'نتعامل بصدق وشفافية مع عملائنا وشركائنا وفرق العمل في كل مشروع.' : 'We deal honestly and clearly with our clients, partners, and site teams in every project.' }}</p></div>
                        </div>
                    </div>
                    <hr class="hr-white op-50 mt-3 mb-3">
                </div>

                <!-- Accountability -->
                <div class="col-lg-6">
                    <div class="card accordion-item mb-0">
                        <div class="card-header" id="heading2">
                            <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#collapse2"
                                aria-expanded="false" aria-controls="collapse2">
                                <div class="p-div">
                                    <div class="p-icon">
                                        <img alt="Accountability" loading="lazy" src="/assets/images/icons/gold/v2.svg">
                                    </div>
                                    <h3 class="valuesttl">{{ $isAr ? 'المسؤولية' : 'ACCOUNTABILITY' }}</h3>
                                </div>
                                <span class="acc-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </button>
                        </div>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2"
                            data-bs-parent="#accordionExample">
                            <div class="card-body text-white pt-2 pb-3 ps-5"><p class="mb-0 text-white" style="opacity: 0.9;">{{ $isAr ? 'نتحمل المسؤولية الكاملة عن التزامنا بالجداول الزمنية والميزانيات وجودة التنفيذ.' : 'We take full ownership of our schedules, budgets, and site quality from start to finish.' }}</p></div>
                        </div>
                    </div>
                    <hr class="hr-white op-50 mt-3 mb-3">
                </div>

                <!-- Continuous Learning -->
                <div class="col-lg-6">
                    <div class="card accordion-item mb-0">
                        <div class="card-header" id="heading3">
                            <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#collapse3"
                                aria-expanded="false" aria-controls="collapse3">
                                <div class="p-div">
                                    <div class="p-icon">
                                        <img alt="Continuous Learning" loading="lazy" src="/assets/images/icons/gold/v3.svg">
                                    </div>
                                    <h3 class="valuesttl">{{ $isAr ? 'التعلم المستمر' : 'CONTINUOUS LEARNING' }}</h3>
                                </div>
                                <span class="acc-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </button>
                        </div>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3"
                            data-bs-parent="#accordionExample">
                            <div class="card-body text-white pt-2 pb-3 ps-5"><p class="mb-0 text-white" style="opacity: 0.9;">{{ $isAr ? 'نستثمر في التدريب الهندسي المستمر وبرامج السلامة لتطوير كفاءات فرقنا.' : 'We invest in ongoing technical training and safety education so our teams keep improving.' }}</p></div>
                        </div>
                    </div>
                    <hr class="hr-white op-50 mt-3 mb-3 d-lg-none">
                </div>

                <!-- Innovation -->
                <div class="col-lg-6">
                    <div class="card accordion-item mb-0">
                        <div class="card-header" id="heading4">
                            <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#collapse4"
                                aria-expanded="false" aria-controls="collapse4">
                                <div class="p-div">
                                    <div class="p-icon">
                                        <img alt="Innovation" loading="lazy" src="/assets/images/icons/gold/v4.svg">
                                    </div>
                                    <h3 class="valuesttl">{{ $isAr ? 'الابتكار' : 'INNOVATION' }}</h3>
                                </div>
                                <span class="acc-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </button>
                        </div>
                        <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4"
                            data-bs-parent="#accordionExample">
                            <div class="card-body text-white pt-2 pb-3 ps-5"><p class="mb-0 text-white" style="opacity: 0.9;">{{ $isAr ? 'نعتمد أساليب هندسية عملية ومعدات حديثة لبناء أسرع وأكثر أماناً.' : 'We adopt practical engineering methods and modern equipment to build faster, safer, and cleaner.' }}</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection


