@extends('layouts.inner')

@section('title', 'PARTASGEN | Construction and General Contracting in Saudi Arabia')
@section('body_class', '')

@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
<style>
    /* Ensure hero photo layers sit above bg-dark while keeping exact BEC 5-stop shade and captions on top */
    .mnbnrcrsl .swiper-slide .v-wr-cont { z-index: 0 !important; }
    .mnbnrcrsl .swiper-slide::before { z-index: 1 !important; pointer-events: none; }
    .mnbnrcrsl .swiper-slide > .container { position: relative; z-index: 2; }
    .bg-video-wrap img.myVideo { width: 100%; height: 100%; object-fit: cover; }

    /* Fix project card top circle icon hover: keep clean white circle + subtle gold glow (no dark murky inset shadow) */
    .hom-prjcts .prj-card:hover .icon-circle {
        background-color: #ffffff !important;
        border-color: #9a7b32 !important;
        box-shadow: 0 10px 26px rgba(154, 123, 50, 0.25) !important;
    }

    /* Sustainability vertical oval frame matching reference UI */
    @media (min-width: 768px) {
        .istnbbxs {
            border-radius: 9999px !important;
            overflow: hidden;
            aspect-ratio: 7 / 9.8;
        }
        .istnbbxs figure, .istnbbxs img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    }

    /* Ensure service card hover content stays clipped inside rounded card */
    .service-slider .service-card {
        overflow: hidden;
    }
</style>
@endsection

@section('content')
<section class="wrapper bg-dark">
    <div class="swiper-hero swiper-container dots-over swcncrsl mnbnrcrsl" data-margin="0" data-autoplay="true"
        data-autoplaytime="7000" data-nav="false" data-dots="true" data-items="1">
        <div class="swiper h-Swiper">
            <div class="swiper-wrapper">
                                                        <div class="swiper-slide">
                        <div class="v-wr-cont"><div class="bg-video-wrap"><img class="myVideo" src="{{ asset('assets/images/home/hero-1.jpg') }}" alt="Partasgen Contracting architectural project" fetchpriority="high"></div></div>
                        <div class="container h-100">
                            <div class="row h-100">
                                <div class="col-md-12 justify-content-end align-self-end mb-15 px-5 px-sm-0">
                                    <div class="row d-flex align-items-end gx-md-0">
                                        <div class="col-md-7">
                                            <div class="mnttls text-white d-flex flex-wrap">
                                                <div class="ovrhdn">
                                                    <h1 class="mnttls text-white">
                                                        Building<br>tomorrow<br>today
                                                    </h1>
                                                </div>
                                            </div>
                                            <div class="ovrhdn">
                                                <hr>
                                            </div>
                                            <div class="ovrhdn">
                                                <p class="mb-3 mb-md-0">Experience the pinnacle of construction excellence</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3 text-md-center">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                                                                            <div class="swiper-slide">
                        <div class="v-wr-cont"><div class="bg-video-wrap"><img class="myVideo" src="{{ asset('assets/images/home/hero-2.jpg') }}" alt="Partasgen Contracting architectural project"></div></div>
                        <div class="container h-100">
                            <div class="row h-100">
                                <div class="col-md-12 justify-content-end align-self-end mb-15 px-5 px-sm-0">
                                    <div class="row d-flex align-items-end gx-md-0">
                                        <div class="col-md-7">
                                            <div class="mnttls text-white d-flex flex-wrap">
                                                <div class="ovrhdn">
                                                    <h2 class="mnttls text-white">
                                                        Transparency,<br>Quality &<br>Commitment
                                                    </h2>
                                                </div>
                                            </div>
                                            <div class="ovrhdn">
                                                <hr>
                                            </div>
                                            <div class="ovrhdn">
                                                <p class="mb-3 mb-md-0">Professionalism that’s unparalleled in the construction industry</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3 text-md-center">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                                                                            <div class="swiper-slide">
                        <div class="v-wr-cont"><div class="bg-video-wrap"><img class="myVideo" src="{{ asset('assets/images/home/hero-3.jpg') }}" alt="Partasgen Contracting architectural project"></div></div>
                        <div class="container h-100">
                            <div class="row h-100">
                                <div class="col-md-12 justify-content-end align-self-end mb-15 px-5 px-sm-0">
                                    <div class="row d-flex align-items-end gx-md-0">
                                        <div class="col-md-7">
                                            <div class="mnttls text-white d-flex flex-wrap">
                                                <div class="ovrhdn">
                                                    <h2 class="mnttls text-white">
                                                        Prioritizing<br>health<br>and safety
                                                    </h2>
                                                </div>
                                            </div>
                                            <div class="ovrhdn">
                                                <hr>
                                            </div>
                                            <div class="ovrhdn">
                                                <p class="mb-3 mb-md-0">Be a part of the generation that puts health and safety on priority</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3 text-md-center">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                                                </div>
            <!--/.swiper-wrapper -->
            <div class="cntnbsx">
                <div class="container">
                    <div class="row">
                        <div class="col-md-10"></div>
                        <div class="col-md-2 text-md-end">
                            <div class="text-right">
                                <div class="swiper-pagination hero-pagination" style="position:relative;width:fit-content;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="nvgts">
                <div class="swiper-button-next h-next"></div>
                <div class="swiper-button-prev h-prev"></div>
            </div>
        </div>
        <!-- /.swiper -->
    </div>
    <!-- /.swiper-container -->
</section>


<section class="wrapper">
    <div class="container py-lg-14 py-10">
        <div class="row d-flex align-items-center gx-lg-15">
            <div class="col-md-6">
                <figure class="mb-5 mb-md-0 ovrhdn d-none d-md-block" data-cues="slideInLeft" data-duration="2000">
                    <img src="{{ asset('assets/images/home/overview-architecture.png') }}"
                        alt="Partasgen Contracting Architecture in Saudi Arabia" loading="lazy">
                </figure>
            </div>
            <!--col-->
            <div class="col-md-6" data-cues="slideInLeft" data-interval="-200">
                <h6 class="tplns">Overview</h6>
                <h2 class="sbttl">Think Big.<br>Build Better.</h2>
                <figure class="mb-5 mb-md-0 ovrhdn d-block d-md-none" data-cues="slideInLeft" data-duration="2000">
                    <img src="{{ asset('assets/images/home/overview-architecture.png') }}" alt="Partasgen Contracting Architecture in Saudi Arabia" loading="lazy">
                </figure>
                <div data-snippet="true"><p>Partasgen General Contracting has emerged as one of Saudi Arabia&rsquo;s leading construction players. Headquartered in Riyadh, Partasgen has transformed into a dynamic regional contracting organization, offering turnkey projects comprising civil construction,<a href="/division/proservice-international" style="color:#0a1f8f; "> electromechanical works</a>, <a href="/division/externa-arabia" style="color:#0a1f8f;">infrastructure</a>, <a href="/division/green-dimensions-arabia" style="color:#0a1f8f; ">landscaping</a>, engineering services, and <a href="/divisions" style="color:#0a1f8f; "> more</a>.</p></div>
                <a class="btn rounded-pill btnbec btnbrd-white"
                    href="about">READ MORE
                    <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                </a>
            </div>
            <!--col-->
        </div>
        <div class="row mt-xxl-12 mt-8">
            <div class="col-xl-12 mx-auto">
                <div class="row counter-wrapper gy-6 text-left gx-md-0" data-cues="slideInLeft">
                    <div class="col-md-3 col-6">
                        <div class="cntrmsx">
                            <p class="counter cnt-tlt ">25+</p>
                            <p>Years of Experience</p>
                        </div>
                    </div>
                    <!--/column -->
                    <div class="col-md-3 col-6">
                        <div class="cntrmsx ">
                            <p class="counter cnt-tlt">10K+</p>
                            <p>TALENTED PROFESSIONALS</p>
                        </div>
                    </div>
                    <!--/column -->
                    <div class="col-md-3 col-6">
                        <div class="cntrmsx">
                            <p class="counter cnt-tlt">120+</p>
                            <p>PROJECTS DELIVERED</p>
                        </div>
                    </div>
                    <!--/column -->
                    <div class="col-md-3 col-6">
                        <div class="cntrmsx">
                            <p class="counter cnt-tlt">600+</p>
                            <p>ENGINEERS &amp; TECHNICIANS</p>
                        </div>
                    </div>
                    <!--/column -->
                </div>
                <!--/.row -->
            </div>
            <!-- /column -->
        </div>
        <!-- /.row -->
    </div>
</section>


<section class="wrapper service-slider pb-lg-14 pb-10 px-4 px-md-2">
    <div class="container px-0 px-md-3">
        <div class="text-center mb-3">
            <h2 class="sbttl">OUR SERVICES</h2>
            <p class="sbttl-p">AIMING FOR EXCELLENCE AT EVERY STEP</p>
        </div>
        <div class="service-slider__div">
            <div class="swiper serviceSwiper mb-5">
                <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-turnkey.jpg') }}')">
                            <div class="service-card__header">
                                <h3>Turnkey Contracting</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/service/turnkey-contracting') }}" class="service-link"></a>
                                <h3>Turnkey Contracting</h3>
                                <p>Our contracting division focuses on practical engineering, dependable site supervision, and disciplined cost control. Every commercial, industrial, and residential build is planned carefully to meet Saudi building codes and client timelines.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/service/turnkey-contracting') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-infrastructure.jpg') }}')">
                            <div class="service-card__header">
                                <h3>Infrastructure</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/service/infrastructure') }}" class="service-link"></a>
                                <h3>Infrastructure</h3>
                                <p>Our infrastructure division handles earthworks, road networks, storm drainage, water supply, sewage lines, and utility corridors across Saudi Arabia. We manage every stage from excavation and grading through testing and ongoing maintenance to support growing urban and industrial districts.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/service/infrastructure') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-landscaping.jpg') }}')">
                            <div class="service-card__header">
                                <h3>Landscaping &amp; Plantation</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/service/landscaping-and-lantation') }}" class="service-link"></a>
                                <h3>Landscaping &amp; Plantation</h3>
                                <p>We design, build, and maintain outdoor spaces suited to the Saudi climate, combining smart irrigation with durable hardscape and native greenery. Our landscaping teams help commercial complexes, public parks, and residential communities stay green while conserving water.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/service/landscaping-and-lantation') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-mep.jpg') }}')">
                            <div class="service-card__header">
                                <h3>MEP Solutions</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/service/mep-services') }}" class="service-link"></a>
                                <h3>MEP Solutions</h3>
                                <p>Our MEP specialists handle HVAC, electrical power distribution, lighting, plumbing, and fire protection systems under one roof. By coordinating closely with structural teams from day one, we deliver reliable building systems that operate safely and efficiently.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/service/mep-services') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-facade.jpg') }}')">
                            <div class="service-card__header">
                                <h3>Facade &amp; Fitout Solutions</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/service/facade-fitout-solutions') }}" class="service-link"></a>
                                <h3>Facade &amp; Fitout Solutions</h3>
                                <p>Our interior fit out teams turn empty shells into functional offices, retail spaces, hospitality venues, and institutional interiors. From partitioning and ceilings to joinery and lighting, we manage materials, workmanship, and handover schedules with strict attention to detail.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/service/facade-fitout-solutions') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-concrete.jpg') }}')">
                            <div class="service-card__header">
                                <h3>Concrete Solutions</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/service/concrete-solutions') }}" class="service-link"></a>
                                <h3>Concrete Solutions</h3>
                                <p>We supply tested ready mixed concrete engineered for structural strength and local weather conditions across the Kingdom. With strict batching quality checks and punctual fleet dispatch, we keep pour schedules on track for foundations, slabs, and civil structures.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/service/concrete-solutions') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-flooring.jpg') }}')">
                            <div class="service-card__header">
                                <h3>Flooring Solutions</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/service/flooring-solutions') }}" class="service-link"></a>
                                <h3>Flooring Solutions</h3>
                                <p>We install heavy duty industrial epoxy, polished concrete, marble, terrazzo, and commercial tile flooring built for high traffic environments. Every surface is leveled, cured, and finished to hold up under daily operational wear.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/service/flooring-solutions') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-realestate.jpg') }}')">
                            <div class="service-card__header">
                                <h3>Real Estate Investment and Development</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/service/real-estate-investment-and-development') }}" class="service-link"></a>
                                <h3>Real Estate Investment and Development</h3>
                                <p>Our development group plans and builds residential and commercial properties across Saudi Arabia with direct oversight from land assessment through handover. We focus on durable construction, practical layouts, and long term value for property owners and residents.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/service/real-estate-investment-and-development') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-manpower.jpg') }}')">
                            <div class="service-card__header">
                                <h3>Manpower Solutions</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/service/manpower-solutions') }}" class="service-link"></a>
                                <h3>Manpower Solutions</h3>
                                <p>We deploy vetted civil engineers, MEP technicians, site supervisors, safety officers, and certified tradespeople to project sites across Saudi Arabia, helping contractors scale their workforce quickly without compromising site discipline.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/service/manpower-solutions') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-facility.jpg') }}')">
                            <div class="service-card__header">
                                <h3>Facility Management</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/service/facility-management') }}" class="service-link"></a>
                                <h3>Facility Management</h3>
                                <p>Our facility management teams keep commercial towers, compounds, and industrial sites running smoothly through preventive maintenance, MEP upkeep, cleaning, and site safety services tailored to each property.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/service/facility-management') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                    </div>
                <!--/.swiper-wrapper -->
            </div>
            <div class="swiper-button-next sernav-nxt">
                <i class="ti ti-arrow-right"></i>
            </div>
            <div class="swiper-button-prev sernav-prv">
                <i class="ti ti-arrow-left"></i>
            </div>

            <div class="service-slider__bottom d-flex align-items-center justify-content-end">
                <a class="btn rounded-pill btnbec btnbrd-white" href="{{ url('/services') }}">View All Services
                    <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                </a>
                <div class="dot-wrapper">
                    <div class="dot-one"></div>
                    <div class="dot-two active-dot"></div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="hom-prjcts">
    <div class="hom-prjcts__bg pt-lg-14 pt-10" style="background-image:url({{ asset('assets/images/hom-prjbg-gold.webp') }})">
    </div>
    <div class="hom-prjcts__div py-lg-14 py-10">
        <div class="container">
            <div class="hom-prjcts__title text-center text-white">
                <h2 class="sbttl text-white">OUR HIGHLIGHTED PROJECTS</h2>
                <p class="sbttl-p">QUALITY, COMMITMENT, VALUE. DELIVERED</p>
            </div>
        </div>
        <div class="container">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home"
                        type="button" role="tab" aria-controls="home" aria-selected="true">COMPLETED</button>
                </li>
                <li class="hr-line">|</li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile"
                        type="button" role="tab" aria-controls="profile" aria-selected="false">ONGOING</button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                
                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                    <div class="hom-prjcts__slider">
                        <div class="swiper prjctsSwiper">
                            <div class="swiper-wrapper ">
                                                                <div class="swiper-slide">
                                    <div class="prj-card">
                                        <div class="prj-card__header">
                                            <div class="icon-circle">
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="Project sector" loading="lazy">
                                            </div>
                                            <h3>Gamra Resort</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CLIENT</span>Asfar
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CONSULTANT</span>Saudi Consult
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">LOCATION</span>Al Baha
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">COMPLETION DATE</span>
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/1790837302_khairah-mountain-resort.jpg" alt="Gamra Resort" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">Details
                                                    <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                                                <div class="swiper-slide">
                                    <div class="prj-card">
                                        <div class="prj-card__header">
                                            <div class="icon-circle">
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="Project sector" loading="lazy">
                                            </div>
                                            <h3>Hampton by Hilton I &amp; II</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CLIENT</span>NEOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CONSULTANT</span>Consolidated Consultant Group
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">LOCATION</span>Sharma
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">COMPLETION DATE</span>2024
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/2025/11/bec-arabia-hampton-by-hilton-i-ii.jpeg" alt="Hampton by Hilton I &amp; II" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">Details
                                                    <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                                                <div class="swiper-slide">
                                    <div class="prj-card">
                                        <div class="prj-card__header">
                                            <div class="icon-circle">
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="Project sector" loading="lazy">
                                            </div>
                                            <h3>ORAYA, An Autograph Collection Hotel</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CLIENT</span>NEOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CONSULTANT</span>AECOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">LOCATION</span>NEOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">COMPLETION DATE</span>2024
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/2025/11/bec-arabia-oraya-an-autograph-collection-hotel.jpg" alt="ORAYA, An Autograph Collection Hotel" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">Details
                                                    <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                                                <div class="swiper-slide">
                                    <div class="prj-card">
                                        <div class="prj-card__header">
                                            <div class="icon-circle">
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="Project sector" loading="lazy">
                                            </div>
                                            <h3>Wadi Al Hada Residential Compound</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CLIENT</span>Wadi Hanifa Real Estate Development
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CONSULTANT</span>Saudi Consult
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">LOCATION</span>Riyadh
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">COMPLETION DATE</span>2024
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/2025/07/bec-arabia-wadi-al-hada-residential-compound.jpg" alt="Wadi Al Hada Residential Compound" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">Details
                                                    <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                                                <div class="swiper-slide">
                                    <div class="prj-card">
                                        <div class="prj-card__header">
                                            <div class="icon-circle">
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="Project sector" loading="lazy">
                                            </div>
                                            <h3>Golf Club</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CLIENT</span>NEOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CONSULTANT</span>AECOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">LOCATION</span>NEOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">COMPLETION DATE</span>2024
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/2025/07/bec-arabia-sindalah-golf-club.jpg" alt="Golf Club" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">Details
                                                    <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                                                <div class="swiper-slide">
                                    <div class="prj-card">
                                        <div class="prj-card__header">
                                            <div class="icon-circle">
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="Project sector" loading="lazy">
                                            </div>
                                            <h3>Beach Club</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CLIENT</span>NEOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CONSULTANT</span>AECOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">LOCATION</span>NEOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">COMPLETION DATE</span>2024
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/2025/07/bec-arabia-sindalah-beach-club.jpg" alt="Beach Club" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">Details
                                                    <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                                            </div>
                        </div>
                        <div class="swiper-button-next prjcts-nxt">
                            <i class="ti ti-arrow-right"></i>
                        </div>
                        <div class="swiper-button-prev prjcts-prv">
                            <i class="ti ti-arrow-left"></i>
                        </div>
                    </div>

                    <div class="hom-prjcts__bottom d-flex align-items-center justify-content-center mt-6 mt-md-8">
                        <a class="btn rounded-pill btnbec btnbrd-white bg-white" href="{{ url('/awards') }}">View Completed Projects
                            <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                        </a>
                        <div class="dot-wrapper">
                            <div class="dot-onep"></div>
                            <div class="dot-twop active-dot"></div>
                        </div>
                    </div>
                </div>

                
                <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                    <div class="hom-prjcts__slider">
                        <div class="swiper prjctsSwiper">
                            <div class="swiper-wrapper ">
                                                                <div class="swiper-slide">
                                    <div class="prj-card">
                                        <div class="prj-card__header">
                                            <div class="icon-circle">
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="Project sector" loading="lazy">
                                            </div>
                                            <h3>Hilton Garden Inn</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CLIENT</span>Umm Al Qura For Development &amp; Construction
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CONSULTANT</span>DAR Engineering Consultancy
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">LOCATION</span>Makkah
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/1786977175_hilton-garden-inn-hotel-in-masar.jpg" alt="Hilton Garden Inn" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">Details
                                                    <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                                                <div class="swiper-slide">
                                    <div class="prj-card">
                                        <div class="prj-card__header">
                                            <div class="icon-circle">
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="Project sector" loading="lazy">
                                            </div>
                                            <h3>One Hotel</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CLIENT</span>Diriyah Company
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CONSULTANT</span>EGIS
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">LOCATION</span>Riyadh
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/1785766483_one-hotel-diriyah.png" alt="One Hotel" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">Details
                                                    <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                                                <div class="swiper-slide">
                                    <div class="prj-card">
                                        <div class="prj-card__header">
                                            <div class="icon-circle">
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="Project sector" loading="lazy">
                                            </div>
                                            <h3>Al Moosa Specialist Hospital</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CLIENT</span>Al Moosa Health
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CONSULTANT</span>EHAF Consulting
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">LOCATION</span>Al Khobar
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/2026/01/bec-arabia-al-moosa-specialist-hospital.jpg" alt="Al Moosa Specialist Hospital" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">Details
                                                    <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                                                <div class="swiper-slide">
                                    <div class="prj-card">
                                        <div class="prj-card__header">
                                            <div class="icon-circle">
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="Project sector" loading="lazy">
                                            </div>
                                            <h3>Marriott  Le Méridien</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CLIENT</span>Horizon Orbit Group
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CONSULTANT</span>Saudi Architects
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">LOCATION</span>Riyadh, KSA
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/1785405317_le-meridien.jpg" alt="Marriott  Le Méridien" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">Details
                                                    <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                                                <div class="swiper-slide">
                                    <div class="prj-card">
                                        <div class="prj-card__header">
                                            <div class="icon-circle">
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="Project sector" loading="lazy">
                                            </div>
                                            <h3>Al Narjis Hospital</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CLIENT</span>Care Medical
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CONSULTANT</span>Zuhair Fayez Partnership
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">LOCATION</span>Riyadh, KSA
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/2025/11/bec-arabia-al-narjis-hospital.jpg" alt="Al Narjis Hospital" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">Details
                                                    <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                                                <div class="swiper-slide">
                                    <div class="prj-card">
                                        <div class="prj-card__header">
                                            <div class="icon-circle">
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="Project sector" loading="lazy">
                                            </div>
                                            <h3>Diriyah Media &amp; Innovation District</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CLIENT</span>Diriyah Company
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">CONSULTANT</span>Egis
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">LOCATION</span>RIYADH, KSA
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/2025/11/bec-arabia-diriyah-media-innovation-district.png" alt="Diriyah Media &amp; Innovation District" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">Details
                                                    <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                                            </div>
                        </div>
                        <div class="swiper-button-next prjcts-nxt prjcts-nxt-tw">
                            <i class="ti ti-arrow-right"></i>
                        </div>
                        <div class="swiper-button-prev prjcts-prv prjcts-prv-tw">
                            <i class="ti ti-arrow-left"></i>
                        </div>
                    </div>
                    <div class="hom-prjcts__bottom d-flex align-items-center justify-content-center mt-6 mt-md-8">
                        <a class="btn rounded-pill btnbec btnbrd-white bg-white" href="{{ url('/awards') }}">View Ongoing Projects
                            <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                        </a>
                        <div class="dot-wrapper">
                            <div class="dot-onep-tw"></div>
                            <div class="dot-twop-tw active-dot"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="wrapper bg-gray-grad">
    <div class="container pt-lg-14 pt-10 pb-lg-14 pb-10">
        <div class="row d-flex align-items-center gx-lg-14">
            <div class="col-md-4" data-cues="slideInLeft" data-interval="-200">
                <h6 class="tplns">Sustainability</h6>
                <h2 class="sbttl">Toward a Sustainable Future</h2>
                <div class="ovrhdn istnbbxs my-md-0 my-5 d-block d-md-none">
                    <figure class="my-0">
                        <img src="{{ asset('assets/images/home/sustainable-tower.jpg') }}"
                            loading="lazy" alt="Sustainable Construction Practices">
                    </figure>
                </div>
                <p>Innovating construction solutions to shaping a greener, more equitable world.</p>
                <div class="d-block d-md-none">
                    <div class="row ">
                                                <div class="col-md-12 col-6 d-flex align-items-center sstnb">
                            <img class="me-4" src="{{ asset('assets/images/icons/gold/sustainable-materials_20230522_5ddf4.svg') }}" alt="Sustainable 
materials" width="50" height="50" loading="lazy">
                            <p>Sustainable 
materials</p>
                        </div>
                                                <div class="col-md-12 col-6 d-flex align-items-center sstnb">
                            <img class="me-4" src="{{ asset('assets/images/icons/gold/smart_20230522_628ba.svg') }}" alt="Smart &amp; digital 
solutions" width="50" height="50" loading="lazy">
                            <p>Smart &amp; digital 
solutions</p>
                        </div>
                                                <div class="col-md-12 col-6 d-flex align-items-center sstnb">
                            <img class="me-4" src="{{ asset('assets/images/icons/gold/reusing_20230522_06071.svg') }}" alt="Maximizing 
Resource 
Utilization" width="50" height="50" loading="lazy">
                            <p>Maximizing 
Resource 
Utilization</p>
                        </div>
                                                <div class="col-md-12 col-6 d-flex align-items-center sstnb">
                            <img class="me-4" src="{{ asset('assets/images/icons/gold/carbon_20230522_c0f93.svg') }}" alt="Reducing carbon 
emissions" width="50" height="50" loading="lazy">
                            <p>Reducing carbon 
emissions</p>
                        </div>
                                                <div class="col-md-12 col-6 d-flex align-items-center sstnb">
                            <img class="me-4" src="{{ asset('assets/images/icons/gold/solar-panel_20230522_621f6.svg') }}" alt="Solar 
panels" width="50" height="50" loading="lazy">
                            <p>Solar 
panels</p>
                        </div>
                                            </div>
                </div>
                <a class="btn rounded-pill btnbec btnbrd-white mb-md-0 mt-md-0 mt-3 mb-5"
                    href="{{ url('/sustainability') }}">READ MORE
                    <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                </a>
                <hr class="grdntlns my-3 my-md-5 d-none d-md-block">
                <div class="d-flex align-items-center justify-content-between sstnbl" data-cues="slideInLeft">
                    <img src="{{ asset('assets/images/icons/eco-commitment.svg') }}"
                        loading="lazy" width="100" height="100" alt="Sustainable Construction Initiative">
                </div>
            </div>
            <!--col-->
            <div class="col-md-4 d-none d-md-block">
                <div class="ovrhdn istnbbxs my-md-0 my-3" data-cues="slideInDown" data-duration="2000">
                    <figure class="my-0">
                        <img src="{{ asset('assets/images/home/sustainable-tower.jpg') }}"
                            loading="lazy" alt="Sustainable Construction Practices">
                    </figure>
                </div>
            </div>
            <!--col-->
            <div class="col-md-4 mt-md-0 mt-5 d-none d-md-block">
                <div class="row">
                                        <div class="col-md-12 col-6 d-flex align-items-center sstnb" data-cue="slideInLeft" data-interval="-100">
                        <img class="me-4" src="{{ asset('assets/images/icons/gold/sustainable-materials_20230522_5ddf4.svg') }}" alt="Sustainable 
materials" width="50" height="50" loading="lazy">
                        <p>Sustainable 
materials</p>
                    </div>
                                        <div class="col-md-12 col-6 d-flex align-items-center sstnb" data-cue="slideInLeft" data-interval="-100">
                        <img class="me-4" src="{{ asset('assets/images/icons/gold/smart_20230522_628ba.svg') }}" alt="Smart &amp; digital 
solutions" width="50" height="50" loading="lazy">
                        <p>Smart &amp; digital 
solutions</p>
                    </div>
                                        <div class="col-md-12 col-6 d-flex align-items-center sstnb" data-cue="slideInLeft" data-interval="-100">
                        <img class="me-4" src="{{ asset('assets/images/icons/gold/reusing_20230522_06071.svg') }}" alt="Maximizing 
Resource 
Utilization" width="50" height="50" loading="lazy">
                        <p>Maximizing 
Resource 
Utilization</p>
                    </div>
                                        <div class="col-md-12 col-6 d-flex align-items-center sstnb" data-cue="slideInLeft" data-interval="-100">
                        <img class="me-4" src="{{ asset('assets/images/icons/gold/carbon_20230522_c0f93.svg') }}" alt="Reducing carbon 
emissions" width="50" height="50" loading="lazy">
                        <p>Reducing carbon 
emissions</p>
                    </div>
                                        <div class="col-md-12 col-6 d-flex align-items-center sstnb" data-cue="slideInLeft" data-interval="-100">
                        <img class="me-4" src="{{ asset('assets/images/icons/gold/solar-panel_20230522_621f6.svg') }}" alt="Solar 
panels" width="50" height="50" loading="lazy">
                        <p>Solar 
panels</p>
                    </div>
                                    </div>
            </div>
            <!--col-->
        </div>
    </div>
</section>


<section class="nw-blg py-lg-14 py-10">
    <div class="container">
        <div class="text-center pb-4 ">
            <h2 class="sbttl">MEDIA & PRESS RELEASES</h2>
            <p class="sbttl-p">NEWS, EVENTS, BLOGS</p>
        </div>

        <div class="nw-blg__div">
            <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                    <button class="nav-link active" id="nav-news-tab" data-bs-toggle="tab"
                        data-bs-target="#nav-news" type="button" role="tab" aria-controls="nav-news"
                        aria-selected="true">NEWS</button>
                    <span class="hr-line">|</span>
                    <button class="nav-link" id="nav-blog-tab" data-bs-toggle="tab" data-bs-target="#nav-blog"
                        type="button" role="tab" aria-controls="nav-blog" aria-selected="false">BLOGS</button>
                </div>
            </nav>
            <div class="tab-content" id="nav-tabContent">
                
                <div class="tab-pane fade show active" id="nav-news" role="tabpanel" aria-labelledby="nav-news-tab">
                    <div class="splide media-slider" id="main-slider">
                        <div class="splide__track">
                            <ul class="splide__list">
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="https://www.becarabia.com/source/uploads/1785419230_sindalah-golf-club-wins-luxury-property-of-the-year-at-the-2025-construction-week-awards.jfif" loading="lazy" width="300" height="154" alt="Sindalah Golf Club Wins Luxury Property of the Year at the 2025 Construction Week Awards">
                                        <div class="media-slider__content">
                                            <h3>Sindalah Golf Club Wins Luxury Property of the Year at the 2025 Construction Week Awards</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/award/sindalah-golf-club-luxury-property-of-the-year-2025') }}">Read More
                                                <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="{{ asset('assets/images/home/media-school.jpg') }}" loading="lazy" width="300" height="154" alt="Wave II Schools Project Wins Best Educational Project at the 2025 Saudi Building &amp; Infrastructure Awards">
                                        <div class="media-slider__content">
                                            <h3>Wave II Schools Project Wins Best Educational Project at the 2025 Saudi Building &amp; Infrastructure Awards</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/award/wave-ii-schools-best-educational-project-2025') }}">Read More
                                                <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="{{ asset('assets/images/home/media-hospital.jpg') }}" loading="lazy" width="300" height="154" alt="Tharba Medical Center Wins Best Hospital Project at the 2025 Saudi Building &amp; Infrastructure Awards">
                                        <div class="media-slider__content">
                                            <h3>Tharba Medical Center Wins Best Hospital Project at the 2025 Saudi Building &amp; Infrastructure Awards</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/award/tharba-medical-center-best-hospital-project-2025') }}">Read More
                                                <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                                            </ul>
                        </div>
                    </div>

                    <div id="thumbnail-slider" class="splide media-thumb-slider">
                        <div class="splide__track">
                            <ul class="splide__list">
                                                                <li class="splide__slide">
                                    <img src="https://www.becarabia.com/source/uploads/1785419230_sindalah-golf-club-wins-luxury-property-of-the-year-at-the-2025-construction-week-awards.jfif" loading="lazy" alt="Sindalah Golf Club Wins Luxury Property of the Year at the 2025 Construction Week Awards">
                                    <div class="thumb-title">
                                        <h3>Sindalah Golf Club Wins Luxury Property of the Year at the 2025 Construction Week Awards</h3>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <img src="{{ asset('assets/images/home/media-school.jpg') }}" loading="lazy" alt="Wave II Schools Project Wins Best Educational Project at the 2025 Saudi Building &amp; Infrastructure Awards">
                                    <div class="thumb-title">
                                        <h3>Wave II Schools Project Wins Best Educational Project at the 2025 Saudi Building &amp; Infrastructure Awards</h3>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <img src="{{ asset('assets/images/home/media-hospital.jpg') }}" loading="lazy" alt="Tharba Medical Center Wins Best Hospital Project at the 2025 Saudi Building &amp; Infrastructure Awards">
                                    <div class="thumb-title">
                                        <h3>Tharba Medical Center Wins Best Hospital Project at the 2025 Saudi Building &amp; Infrastructure Awards</h3>
                                    </div>
                                </li>
                                                            </ul>
                        </div>
                        <div class="splide__arrows">
                            <button class="splide__arrow splide__arrow--prev">
                                <i class="ti ti-arrow-left"></i>
                            </button>
                            <button class="splide__arrow splide__arrow--next">
                                <i class="ti ti-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                    <div class="tab-pane__footer mt-5">
                        <a class="btn rounded-pill btnbec btnbrd-white bg-white" href="{{ url('/awards') }}">View All News
                            <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                        </a>
                    </div>
                </div>

                
                <div class="tab-pane fade" id="nav-blog" role="tabpanel" aria-labelledby="nav-blog-tab">
                    <div class="splide media-slider" id="main-slider2">
                        <div class="splide__track">
                            <ul class="splide__list">
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="{{ asset('assets/images/home/media-award.jpg') }}" loading="lazy" alt="Construction Quality: From Inspection to Performance">
                                        <div class="media-slider__content">
                                            <h3>Construction Quality: From Inspection to Performance</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/blog/construction-quality-inspection-to-performance') }}">Read More
                                                <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="{{ asset('assets/images/home/media-sustainability.jpg') }}" loading="lazy" alt="The Role of Sustainability in Modern Construction">
                                        <div class="media-slider__content">
                                            <h3>The Role of Sustainability in Modern Construction</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/blog/sustainable-construction-saudi-arabia') }}">Read More
                                                <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="{{ asset('assets/images/home/media-hospital.jpg') }}" loading="lazy" alt="Partasgen Contracting Turns Breast Cancer Awareness into Action">
                                        <div class="media-slider__content">
                                            <h3>Partasgen Contracting Turns Breast Cancer Awareness into Action</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/blog/bec-arabia-breast-cancer-screening-day') }}">Read More
                                                <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="{{ asset('assets/images/home/media-women-eng.jpg') }}" loading="lazy" alt="International Women in Engineering Day">
                                        <div class="media-slider__content">
                                            <h3>International Women in Engineering Day</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/blog/international-women-in-engineering-day') }}">Read More
                                                <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="{{ asset('assets/images/home/media-safety.jpg') }}" loading="lazy" alt="Beyond Helmets &amp; Rules: The Real Discipline Behind Saving Lives on Construction Sites">
                                        <div class="media-slider__content">
                                            <h3>Beyond Helmets &amp; Rules: The Real Discipline Behind Saving Lives on Construction Sites</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/blog/beyond-helmets-rules-the-real-discipline-behind-saving-lives-on-construction-sites') }}">Read More
                                                <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="{{ asset('assets/images/home/media-safety.jpg') }}" loading="lazy" alt="Partasgen Contracting Honors World Day for Safety and Health at Work 2025">
                                        <div class="media-slider__content">
                                            <h3>Partasgen Contracting Honors World Day for Safety and Health at Work 2025</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/blog/bec-arabia-honors-world-health-and-safety-day-2025') }}">Read More
                                                <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                                            </ul>
                        </div>
                    </div>

                    <div id="thumbnail-slider2" class="splide media-thumb-slider">
                        <div class="splide__track">
                            <ul class="splide__list">
                                                                <li class="splide__slide">
                                    <img src="{{ asset('assets/images/home/media-award.jpg') }}" loading="lazy" alt="Construction Quality: From Inspection to Performance">
                                    <div class="thumb-title">
                                        <h3>Construction Quality: From Inspection to Performance</h3>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <img src="{{ asset('assets/images/home/media-sustainability.jpg') }}" loading="lazy" alt="The Role of Sustainability in Modern Construction">
                                    <div class="thumb-title">
                                        <h3>The Role of Sustainability in Modern Construction</h3>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <img src="{{ asset('assets/images/home/media-hospital.jpg') }}" loading="lazy" alt="Partasgen Contracting Turns Breast Cancer Awareness into Action">
                                    <div class="thumb-title">
                                        <h3>Partasgen Contracting Turns Breast Cancer Awareness into Action</h3>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <img src="{{ asset('assets/images/home/media-women-eng.jpg') }}" loading="lazy" alt="International Women in Engineering Day">
                                    <div class="thumb-title">
                                        <h3>International Women in Engineering Day</h3>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <img src="{{ asset('assets/images/home/media-safety.jpg') }}" loading="lazy" alt="Beyond Helmets &amp; Rules: The Real Discipline Behind Saving Lives on Construction Sites">
                                    <div class="thumb-title">
                                        <h3>Beyond Helmets &amp; Rules: The Real Discipline Behind Saving Lives on Construction Sites</h3>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <img src="{{ asset('assets/images/home/media-safety.jpg') }}" loading="lazy" alt="Partasgen Contracting Honors World Day for Safety and Health at Work 2025">
                                    <div class="thumb-title">
                                        <h3>Partasgen Contracting Honors World Day for Safety and Health at Work 2025</h3>
                                    </div>
                                </li>
                                                            </ul>
                        </div>
                    </div>

                    <div class="tab-pane__footer mt-5">
                        <a class="btn rounded-pill btnbec btnbrd-white bg-white" href="{{ url('/blogs') }}">View All Blogs
                            <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="wrapper mt-lg-14 mt-10 d-none">
    <div class="container testimonials-mns ">
        <div class="row ">
            <div class="col-md-12 m-0" data-cues="slideInLeft" data-interval="-200">
                <h2 class="sbttl text-center" data-cue="slideInLeft" data-interval="-200">TESTIMONIALS</h2>
                <p class="mb-0 font-ds text-center sbttl-p">WHAT OUR HAPPY CLIENT SAYS</p>
            </div>
        </div>

        <div class="swiper-container blog grid-view mb-6" data-margin="30" data-nav="true" data-dots="true"
            data-items-xl="3" data-items-md="2" data-items-xs="1">
            <div class="swiper">
                <div class="swiper-wrapper">
                                    </div>
                <!--/.swiper-wrapper -->
            </div>
            <!-- /.swiper -->
        </div>
        <!-- /.swiper-container -->
    </div>
</section>


<section class="wrapper bg-light wrapper-border pt-lg-14 pt-10">
    <div class="container">
        <div class="text-center mb-3">
            <h2 class="sbttl">CLIENTS</h2>
            <p class="sbttl-p">HOW WE BECAME INDUSTRY LEADERS</p>
        </div>
    </div>
    <div class="container pb-10 pb-md-14 pt-md-0 pt-5">
        <div class="swiper-container clients mb-0" data-margin="30" data-dots="false" data-loop="true"
            data-autoplay="true" data-autoplaytime="1" data-drag="false" data-speed="10000" data-items-xxl="4"
            data-items-xl="4" data-items-lg="4" data-items-md="4" data-items-xs="2">
            <div class="swiper">
                <div class="swiper-wrapper ticker">
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2024/03/neom_20230522_591ad_20240325_59dd9.webp" alt="NEOM" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/1787650106_umm-al-qura-construction-developmentlogo.png" alt="Umm Al Qura For Development &amp; Construction" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2023/06/red-se_20230606_884e2.jpg" alt="Red Sea Global" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2025/11/qST53yYl5tLUHiI1npl9P5Nwaj7PWkvqXnC0TD3fNck_20251123_688d9.jpg" alt="Diriyah Company" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2025/11/asfar-logo_20251123_44e67.png" alt="Asfar" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2024/03/003_20230607_27be9_20240325_875fe.webp" alt="Aqalat" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2024/03/004_20230607_ca803_20240325_3161f.webp" alt="STC" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2024/03/005_20230607_7e927_20240325_e9d3b.webp" alt="Ministry of Interior" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2024/03/ministry-of-education_20230522_eaa82_20240325_1965a.webp" alt="Ministry of Education" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2024/03/ministry-of-housing_20230522_7b111_20240325_c3eca.webp" alt="Ministry of Housing" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2024/03/ministry_20230606_a1bf0_20240325_963fc.webp" alt="Ministry of Islamic Affairs" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2024/03/nhc_20230522_cb0f5_20240325_ba71f.webp" alt="National Housing Company" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2024/03/011_20230607_bceb4_20240325_3258e.webp" alt="Tatweer Building Company" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2023/11/RCA_Logo_20231120_c9571.png" alt="Royal Commision for AlUla" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2025/10/logo1_20251020_523ce.png" alt="Talaat Moustafa Group" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2024/03/014_20230607_e7848_20240325_ae863.webp" alt="Vision Invest" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2025/11/The_Olayan_Group_Logo_20251126_3c611.jpg" alt="OLAYAN Group" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2025/11/Rafed-Arabia-logo_(1)_20251123_94c77.png" alt="Rafed Arabia RE" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2025/11/CARE-Logo-03_20251126_bdb5a.png" alt="Care Medical" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2025/11/DANUBE_20251126_206f0.png" alt="Danube Properties" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2024/03/013_20230607_a9c56_20240325_c7a85.webp" alt="Tamasuk" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2024/03/016_20230607_678cc_20240325_3ecff.webp" alt="Mada Holding" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2024/03/ajan_20230522_4b887_20240325_d5031.webp" alt="Ajlan and Bros" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2023/06/rikaz_20230606_95b39.jpg" alt="Rikaz" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2023/06/masic_20230606_ae422.jpg" alt="Masic" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2025/11/an3D2Rbv_400x400_20251127_da6ab.jpg" alt="Horizon Orbit Group" width="300" height="200" loading="lazy">
                    </div>
                                        <div class="swiper-slide px-md-5 px-xxl-10">
                        <img src="https://www.becarabia.com/source/uploads/2026/01/Screenshot_2026-01-05_095432_20260115_2c7ed.png" alt="Al Moosa Health" width="300" height="200" loading="lazy">
                    </div>
                                    </div>
                <!--/.swiper-wrapper -->
            </div>
            <!-- /.swiper -->
        </div>
        <!-- /.swiper-container -->
    </div>
    <!-- /.container -->
</section>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
<script>
$(".h-Swiper").each(function() {
    this.slidesQuantity = this.querySelectorAll(".swiper-slide").length;
    new Swiper(this, {
        speed: 2500,
        rewind: true,
        autoplay: {
            delay: 5000,
        },
        pagination: {
            el: ".hero-pagination",
            clickable: true
        },
        navigation: {
            nextEl: ".h-next",
            prevEl: ".h-prev",
        },
    });
});
</script>
<script>
let serviceSwiper = new Swiper(".serviceSwiper", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    navigation: {
        nextEl: '.sernav-nxt',
        prevEl: '.sernav-prv',
    },
    breakpoints: {
        320: {
            slidesPerView: 1,
            spaceBetween: 20
        },
        480: {
            slidesPerView: 1,
            spaceBetween: 30
        },
        640: {
            slidesPerView: 2,
            spaceBetween: 30
        },
        991: {
            slidesPerView: 3,
        }
    }
});

// Select the dot elements
const dotOne = document.querySelector('.dot-one');
const dotTwo = document.querySelector('.dot-two');

// Function to handle dot activation
function activateDot(dotToActivate, dotToDeactivate) {
    dotToActivate.classList.add('active-dot');
    dotToDeactivate.classList.remove('active-dot');
}

// Event listener for next button
if (document.querySelector('.sernav-prv')) document.querySelector('.sernav-prv').addEventListener('click', function() {
    activateDot(dotOne, dotTwo);
});

// Event listener for previous button
if (document.querySelector('.sernav-nxt')) document.querySelector('.sernav-nxt').addEventListener('click', function() {
    activateDot(dotTwo, dotOne);
});

// Make dots clickable
if (dotOne) dotOne.addEventListener('click', function() { serviceSwiper.slidePrev(); activateDot(dotOne, dotTwo); });
if (dotTwo) dotTwo.addEventListener('click', function() { serviceSwiper.slideNext(); activateDot(dotTwo, dotOne); });

// project slider script
let prjctsSwiper = new Swiper("#home .prjctsSwiper", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    navigation: {
        nextEl: '.prjcts-nxt',
        prevEl: '.prjcts-prv',
    },
    breakpoints: {
        320: {
            slidesPerView: 1,
            spaceBetween: 20
        },
        638: {
            slidesPerView: 1,
        },
        990: {
            slidesPerView: 2,
            spaceBetween: 30
        },
        1366: {
            slidesPerView: 3,
            spaceBetween: 30
        }
    }
});

let prjctsSwiperOngoing = new Swiper("#profile .prjctsSwiper", { slidesPerView: 1, spaceBetween: 30, loop: true, navigation: { nextEl: '.prjcts-nxt-tw', prevEl: '.prjcts-prv-tw' }, breakpoints: { 320: { slidesPerView: 1, spaceBetween: 20 }, 638: { slidesPerView: 1 }, 990: { slidesPerView: 2, spaceBetween: 30 }, 1366: { slidesPerView: 3, spaceBetween: 30 } } });

// Select the dot elements
const dotOneP = document.querySelector('.dot-onep');
const dotTwoP = document.querySelector('.dot-twop');
const dotOnePTw = document.querySelector('.dot-onep-tw');
const dotTwoPTw = document.querySelector('.dot-twop-tw');

// Event listener for next button
if (document.querySelector('.prjcts-prv')) document.querySelector('.prjcts-prv').addEventListener('click', function() {
    activateDot(dotOneP, dotTwoP);
});

// Event listener for previous button
if (document.querySelector('.prjcts-nxt')) document.querySelector('.prjcts-nxt').addEventListener('click', function() {
    activateDot(dotTwoP, dotOneP);
});
// Event listener for next button
if (document.querySelector('.prjcts-prv-tw')) document.querySelector('.prjcts-prv-tw').addEventListener('click', function() {
    activateDot(dotOnePTw, dotTwoPTw);
});

// Event listener for previous button
if (document.querySelector('.prjcts-nxt-tw')) document.querySelector('.prjcts-nxt-tw').addEventListener('click', function() {
    activateDot(dotTwoPTw, dotOnePTw);
});

// Make project dots clickable
if (dotOneP) dotOneP.addEventListener('click', function() { prjctsSwiper.slidePrev(); activateDot(dotOneP, dotTwoP); });
if (dotTwoP) dotTwoP.addEventListener('click', function() { prjctsSwiper.slideNext(); activateDot(dotTwoP, dotOneP); });
if (dotOnePTw) dotOnePTw.addEventListener('click', function() { activateDot(dotOnePTw, dotTwoPTw); });
if (dotTwoPTw) dotTwoPTw.addEventListener('click', function() { activateDot(dotTwoPTw, dotOnePTw); });


// News and Blog Thumbnail slider start

// news slide
var main = new Splide('#main-slider', {
    type: 'fade',
    fixedHeight: 600,
    heightRatio: 0.5,
    pagination: false,
    arrows: false,
    cover: true,
    breakpoints: {
        640: {
            fixedHeight: 400,
        },
    },
});

var thumbnails = new Splide('#thumbnail-slider', {
    type: 'loop',
    rewind: true,
    fixedHeight: 270,
    isNavigation: true,
    gap: 50,
    focus: 'center',
    pagination: false,
    cover: true,
    perPage: 3,
    classes: {
        arrows: 'splide__arrows',
        arrow: 'splide__arrow',
        prev: 'splide__arrow--prev',
        next: 'splide__arrow--next',
    },
    dragMinThreshold: {
        mouse: 4,
        touch: 10,
    },
    breakpoints: {
        1600: {
            gap: 40,
        },
        640: {
            fixedWidth: 220,
            fixedHeight: 150,
            perPage: 3,
            gap: 15,
            isNavigation: false,
        },
    },
});

main.sync(thumbnails);
main.mount();
thumbnails.mount();

// news slide end

// blog slide
var main2 = new Splide('#main-slider2', {
    type: 'fade',
    fixedHeight: 600,
    heightRatio: 0.5,
    pagination: false,
    arrows: false,
    cover: true,
    breakpoints: {
        640: {
            fixedHeight: 400,
        },
    },
});

var thumbnails2 = new Splide('#thumbnail-slider2', {
    type: 'loop',
    rewind: true,
    fixedHeight: 270,
    isNavigation: true,
    gap: 50,
    focus: 'center',
    pagination: false,
    cover: true,
    perPage: 3,
    dragMinThreshold: {
        mouse: 4,
        touch: 10,
    },
    breakpoints: {
        1600: {
            gap: 40,
        },
        640: {
            fixedWidth: 220,
            fixedHeight: 150,
            perPage: 3,
            gap: 15,
            isNavigation: false,
        },
    },
});

main2.sync(thumbnails2);
main2.mount();
thumbnails2.mount();

// blog slide end
// News and Blog Thumbnail slider end
</script>
@endsection
