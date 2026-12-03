@extends('layouts.inner')

@section('title', 'Projects Portfolio | PARTASGEN Contracting Saudi Arabia')
@section('body_class', 'in-body')

@section('content')
<div class="wrapper banner-sc video-wrapper  prjt-bnr  ">
            <video poster="{{ asset('assets/images/home/hero-1.jpg') }}" class="" autoplay muted loop playsinline>
                <source src="{{ asset('assets/video/partasgen-projects-hero.webm') }}" type="video/webm">
                <source src="{{ asset('assets/video/partasgen-projects-hero.mp4') }}" type="video/mp4">
            </video>
        </div>
        <section class="btn-bnr">
            <div class="container">
                <div class="row align-items-center">
                    <div class="d-flex bnr-txt-ig mw-100">
                        <div class="col-xl-6 col-lg-5 col-md-12 lft-txt">
                            <div class="mnttls text-white d-flex flex-wrap fw-bold text-uppercase ">
                                <div class="ovrhdn">
                                    <h1 class="mnttls text-white" data-cue="slideInDown" data-group="bnr"> Projects</h1>
                                </div>
                            </div>
                            <div class="ovrhdn">
                                <p class="mb-3 mb-md-0 text-white text-uppercase " data-cue="slideInDown" data-group="bnr">
                                    Quality, Commitment, Value. Delivered.</p>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-7 col-md-12 mt-md-n17 pro-sl-search-col">
                            <div class="pro-sl-search">
                                <form action="{{ url("/projects/all") }}" method="get">
                                    <div class="row align-items-center">
                                        <div class="col-md-5 mb-4 mb-md-0">
                                            <div class="custom-select">
                                                <select name="Sector">
                                                    <option  value="">Sector</option>
                                                    <option class="fw-bold" selected value="Any">Any</option>
                                                                                                            <option value="1">
                                                            Hospitality &amp; Luxury Development</option>
                                                                                                            <option value="10">
                                                            Residential</option>
                                                                                                            <option value="12">
                                                            Commercial</option>
                                                                                                            <option value="7">
                                                            Healthcare</option>
                                                                                                            <option value="6">
                                                            Education</option>
                                                                                                            <option value="3">
                                                            Security Facilities</option>
                                                                                                            <option value="5">
                                                            Fast Track</option>
                                                                                                            <option value="9">
                                                            Religious Institutions</option>
                                                                                                            <option value="2">
                                                            Infrastructure</option>
                                                                                                            <option value="11">
                                                            Landscaping</option>
                                                                                                    </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-4 mb-md-0">
                                            <div class="custom-select">
                                                <select name="Type">
                                                    <option class="fw-bold" selected value="">Project Status</option>
                                                    <option value="Any">Any</option>
                                                    <option value="Ongoing">Ongoing</option>
                                                    <option value="Completed">Completed</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-4 mb-md-0">
                                            <button type="submit" class="btn fw-bold rounded-pill btnbec btnbrd-white w-100" data-cue="slideInLeft" data-group="bnr2">
                                                Search <span class="icnms"><i class="ti ti-arrow-right"></i></span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="wrapper ov-hidden pr-sector">
            <div class="container py-lg-14 py-10 pb-0">
                <h2 class="sbttl mb-5">SECTORS</h2>
            </div>
            <div class="container-fluid p-0 bg-bg sector-div sect-4" style="background: url(https://www.becarabia.com/assets/img/sector-bg.webp);">
                <div class="container py-lg-14 py-10 ">
                    <div class="square-main">
                        <div class="row">
                            <div class="col-xl-12 col-md-4 col-6 d-flex  justify-content-center ">
                                <div class="square-div d-flex flex-column flex-xl-row align-items-center" data-cues="slideInUp">
                                                                                                                    <div class="shape rounded w-18 h-18 d-flex align-items-center justify-content-center square b-square">
                                            <div class="s-dtl text-center">
                                                <figure class="mb-2 mb-sm-4 s-fig"><img src="/assets/images/icons/gold/Hospitality__1__20230524_b0240__2__20230807_08009.svg" class="s-img" alt="Hospitality &amp; Luxury Development" loading="lazy">
                                                </figure>
                                                <p class="fs-19 mb-0 text-uppercase">Hospitality &amp; Luxury Development
                                                </p>
                                            </div>
                                            <a href="{{ url("/sector/hospitality") }}"></a>
                                        </div>
                                                                                                                    <div class="shape rounded w-18 h-18 d-flex align-items-center justify-content-center square g-square">
                                            <div class="s-dtl text-center">
                                                <figure class="mb-2 mb-sm-4 s-fig"><img src="/assets/images/icons/gold/residential_20230616_7b4d5.svg" class="s-img" alt="Residential" loading="lazy">
                                                </figure>
                                                <p class="fs-19 mb-0 text-uppercase">Residential
                                                </p>
                                            </div>
                                            <a href="{{ url("/sector/residential") }}"></a>
                                        </div>
                                                                                                                    <div class="shape rounded w-18 h-18 d-flex align-items-center justify-content-center square b-square">
                                            <div class="s-dtl text-center">
                                                <figure class="mb-2 mb-sm-4 s-fig"><img src="/assets/images/icons/gold/comm__1__20230616_3c2a7.svg" class="s-img" alt="Commercial" loading="lazy">
                                                </figure>
                                                <p class="fs-19 mb-0 text-uppercase">Commercial
                                                </p>
                                            </div>
                                            <a href="{{ url("/sector/commercial") }}"></a>
                                        </div>
                                                                    </div>
                                <!--square-div-->
                            </div>
                            <div class="col-xl-12 col-md-4 col-6 d-flex  justify-content-center square-col2">
                                <div class="square-div d-flex middle-square flex-column flex-xl-row align-items-center" data-cues="slideInUp">
                                                                                                                    <div class="shape rounded w-18 h-18 d-flex align-items-center justify-content-center square g-square">
                                            <div class="s-dtl text-center">
                                                <figure class="mb-2 mb-sm-4 s-fig"><img src="/assets/images/icons/gold/healthcare_20230616_313e5.svg" class="s-img" alt="Healthcare" loading="lazy">
                                                </figure>
                                                <p class="fs-19 mb-0 text-uppercase">Healthcare
                                                </p>
                                            </div>
                                            <a href="{{ url("/sector/healthcare") }}"></a>
                                        </div>
                                                                                                                    <div class="shape rounded w-18 h-18 d-flex align-items-center justify-content-center square b-square">
                                            <div class="s-dtl text-center">
                                                <figure class="mb-2 mb-sm-4 s-fig"><img src="/assets/images/icons/gold/edu_20230620_bcf30.svg" class="s-img" alt="Education" loading="lazy">
                                                </figure>
                                                <p class="fs-19 mb-0 text-uppercase">Education
                                                </p>
                                            </div>
                                            <a href="{{ url("/sector/education") }}"></a>
                                        </div>
                                                                                                                    <div class="shape rounded w-18 h-18 d-flex align-items-center justify-content-center square g-square">
                                            <div class="s-dtl text-center">
                                                <figure class="mb-2 mb-sm-4 s-fig"><img src="/assets/images/icons/gold/Security_facilities_20230614_d59fc.svg" class="s-img" alt="Security Facilities" loading="lazy">
                                                </figure>
                                                <p class="fs-19 mb-0 text-uppercase">Security Facilities
                                                </p>
                                            </div>
                                            <a href="{{ url("/sector/security-facilities") }}"></a>
                                        </div>
                                                                                                                    <div class="shape rounded w-18 h-18 d-flex align-items-center justify-content-center square b-square">
                                            <div class="s-dtl text-center">
                                                <figure class="mb-2 mb-sm-4 s-fig"><img src="/assets/images/icons/gold/Fastrack_icon__1___3__20230616_48a93.svg" class="s-img" alt="Fast Track" loading="lazy">
                                                </figure>
                                                <p class="fs-19 mb-0 text-uppercase">Fast Track
                                                </p>
                                            </div>
                                            <a href="{{ url("/sector/fast-track") }}"></a>
                                        </div>
                                                                    </div>
                                <!--square-div-->
                            </div>
                            <div class="col-xl-12 col-md-4 col-6 d-flex  justify-content-center square-col3 lstsc">
                                <div class="square-div d-flex last-square last-sqr-main flex-column flex-xl-row align-items-center" data-cues="slideInUp">
                                                                                                                    <div class="shape rounded w-18 h-18 d-flex align-items-center justify-content-center square g-square">
                                            <div class="s-dtl text-center">
                                                <figure class="mb-2 mb-sm-4 s-fig"><img src="/assets/images/icons/gold/islamic__1__20230808_f39fd.svg" class="s-img" alt="Religious Institutions" loading="lazy">
                                                </figure>
                                                <p class="fs-19 mb-0 text-uppercase">Religious Institutions
                                                </p>
                                            </div>
                                            <a href="{{ url("/sector/religious-institutions") }}"></a>
                                        </div>
                                                                                                                    <div class="shape rounded w-18 h-18 d-flex align-items-center justify-content-center square b-square">
                                            <div class="s-dtl text-center">
                                                <figure class="mb-2 mb-sm-4 s-fig"><img src="/assets/images/icons/gold/infra_20230807_16d9b.svg" class="s-img" alt="Infrastructure" loading="lazy">
                                                </figure>
                                                <p class="fs-19 mb-0 text-uppercase">Infrastructure
                                                </p>
                                            </div>
                                            <a href="{{ url("/sector/infrastructure") }}"></a>
                                        </div>
                                                                                                                    <div class="shape rounded w-18 h-18 d-flex align-items-center justify-content-center square g-square">
                                            <div class="s-dtl text-center">
                                                <figure class="mb-2 mb-sm-4 s-fig"><img src="/assets/images/icons/gold/Landscaping-blue_20230614_e1190.svg" class="s-img" alt="Landscaping" loading="lazy">
                                                </figure>
                                                <p class="fs-19 mb-0 text-uppercase">Landscaping
                                                </p>
                                            </div>
                                            <a href="{{ url("/sector/landscaping") }}"></a>
                                        </div>
                                                                    </div>
                                <!--square-div-->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-5 mt-md-19 text-center btn-bnr pb-10">
                    <a class="btn rounded-pill btnbec btnbrd-white" href="{{ url("/projects/all") }}">View all projects<div class="icnms">
                            <i class="ti ti-arrow-right"></i>
                        </div> </a>
                </div>
            </div>
        </section>
        <section class="wrapper bg-gray-grad">
            <div class="container py-lg-14 py-10 ">
                <div class="d-flex justify-content-between align-items-md-end mb-5 flex-column flex-md-row">
                    <h2 class="sbttl">OUR HIGHLIGHTED<br>PROJECTS</h2>
                    <div class="h-nav-col mb-3">
                        <div class="swiper-pagination group-pagination justify-content-end"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="swiper groupSwiper project-main-swpr rounded-4">
                            <div class="swiper-wrapper rounded-4" data-cues="slideInLeft">
                                                                    <div class="swiper-slide p-0 rounded-4">
                                        <a class="d-flex row g-8 pro-row" href="{{ url("/project/amaala-staff-village") }}">
                                            <div class="col-md-12">
                                                <div class="ovrhdn rounded-3 position-relative pro-main-fig">
                                                    <img src="https://www.becarabia.com/source/uploads/2025/10/bec-arabia-amaala-staff-village.jpg" class="img-fluid ob-cvr rounded-3" alt="AMAALA Employee Village" loading="lazy">
                                                    <span class="pro-no fs-16">Residential</span>
                                                </div>
                                            </div>
                                            <!--col-->
                                            <div class="col-md-12">
                                                <div class="w-100">
                                                    <h6 class="text-uppercase grey fs-16">Completed
                                                    </h6>
                                                    <hr class="black op-1 mt-2 mb-4">
                                                    <h3 class="text-uppercase fw-normal">
                                                        AMAALA Employee Village</h3>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                                                    <div class="swiper-slide p-0 rounded-4">
                                        <a class="d-flex row g-8 pro-row" href="{{ url("/project/al-hadawi-residence") }}">
                                            <div class="col-md-12">
                                                <div class="ovrhdn rounded-3 position-relative pro-main-fig">
                                                    <img src="https://www.becarabia.com/source/uploads/2025/11/bec-arabia-al-hadawi-residence.png" class="img-fluid ob-cvr rounded-3" alt="Al Hadawi Residence" loading="lazy">
                                                    <span class="pro-no fs-16">Residential</span>
                                                </div>
                                            </div>
                                            <!--col-->
                                            <div class="col-md-12">
                                                <div class="w-100">
                                                    <h6 class="text-uppercase grey fs-16">Ongoing
                                                    </h6>
                                                    <hr class="black op-1 mt-2 mb-4">
                                                    <h3 class="text-uppercase fw-normal">
                                                        Al Hadawi Residence</h3>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                                                    <div class="swiper-slide p-0 rounded-4">
                                        <a class="d-flex row g-8 pro-row" href="{{ url("/project/stc-square-riyadh") }}">
                                            <div class="col-md-12">
                                                <div class="ovrhdn rounded-3 position-relative pro-main-fig">
                                                    <img src="https://www.becarabia.com/source/uploads/2025/11/bec-arabia-stc-square-riyadh.jpg" class="img-fluid ob-cvr rounded-3" alt="STC Square" loading="lazy">
                                                    <span class="pro-no fs-16">Commercial</span>
                                                </div>
                                            </div>
                                            <!--col-->
                                            <div class="col-md-12">
                                                <div class="w-100">
                                                    <h6 class="text-uppercase grey fs-16">Completed
                                                    </h6>
                                                    <hr class="black op-1 mt-2 mb-4">
                                                    <h3 class="text-uppercase fw-normal">
                                                        STC Square</h3>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                                            </div>
                            <!--swiper-wrapper-->
                        </div>
                        <div class="mt-5 text-end">
                            <a class="btn rounded-pill btnbec btnbrd-white" href="{{ url("/projects/all") }}">View all<div class="icnms">
                                    <i class="ti ti-arrow-right"></i>
                                </div> </a>
                        </div>
                    </div>
                </div>
                <div class="container py-lg-14 py-10 pb-0 d-none">
                    <hr class="black op-35 mt-0">
                    <div class="d-flex justify-content-between align-items-md-end mb-5 flex-column flex-md-row">
                        <div class="swiper-pagination probig-pagination w-auto position-static justify-content-end text-end">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="swiper probigSwiper  rounded-4">
                                <div class="swiper-wrapper rounded-4">
                                                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="wrapper">
            <div class="container pb-lg-14 pb-10">
                <div class="row">
                    <h2 class="sbttl p-4 pb-7">SOME OF OUR <br>MAJOR CLIENTS</h2>
                    <!--col-->
                    <div class="col-md-12 clients">
                                                    <div class="clntscs">
                                <div class="row row-cols-2 row-cols-md-4 gx-0 gx-md-10 gx-xl-15 gy-md-0  gy-5" data-cues="slideInLeft">
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/6/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2024/03/neom_20230522_591ad_20240325_59dd9.webp" alt="NEOM" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/60/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/1787650106_umm-al-qura-construction-developmentlogo.png" alt="Umm Al Qura For Development &amp; Construction" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/23/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2023/06/red-se_20230606_884e2.jpg" alt="Red Sea Global" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/56/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2025/11/qST53yYl5tLUHiI1npl9P5Nwaj7PWkvqXnC0TD3fNck_20251123_688d9.jpg" alt="Diriyah Company" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                    </div>
                            </div>
                                                    <div class="clntscs">
                                <div class="row row-cols-2 row-cols-md-4 gx-0 gx-md-10 gx-xl-15 gy-md-0  gy-5" data-cues="slideInLeft">
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/55/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2025/11/asfar-logo_20251123_44e67.png" alt="Asfar" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/20/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2024/03/003_20230607_27be9_20240325_875fe.webp" alt="Aqalat" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                            <div class="col">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2024/03/004_20230607_ca803_20240325_3161f.webp" alt="STC" loading="lazy">
                                                </figure>
                                                                                    </div>
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/17/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2024/03/005_20230607_7e927_20240325_e9d3b.webp" alt="Ministry of Interior" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                    </div>
                            </div>
                                                    <div class="clntscs">
                                <div class="row row-cols-2 row-cols-md-4 gx-0 gx-md-10 gx-xl-15 gy-md-0  gy-5" data-cues="slideInLeft">
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/12/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2024/03/ministry-of-education_20230522_eaa82_20240325_1965a.webp" alt="Ministry of Education" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                            <div class="col">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2024/03/ministry-of-housing_20230522_7b111_20240325_c3eca.webp" alt="Ministry of Housing" loading="lazy">
                                                </figure>
                                                                                    </div>
                                                                            <div class="col">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2024/03/ministry_20230606_a1bf0_20240325_963fc.webp" alt="Ministry of Islamic Affairs" loading="lazy">
                                                </figure>
                                                                                    </div>
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/13/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2024/03/nhc_20230522_cb0f5_20240325_ba71f.webp" alt="National Housing Company" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                    </div>
                            </div>
                                                    <div class="clntscs">
                                <div class="row row-cols-2 row-cols-md-4 gx-0 gx-md-10 gx-xl-15 gy-md-0  gy-5" data-cues="slideInLeft">
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/16/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2024/03/011_20230607_bceb4_20240325_3258e.webp" alt="Tatweer Building Company" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/46/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2023/11/RCA_Logo_20231120_c9571.png" alt="Royal Commision for AlUla" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/54/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2025/10/logo1_20251020_523ce.png" alt="Talaat Moustafa Group" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                            <div class="col">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2024/03/014_20230607_e7848_20240325_ae863.webp" alt="Vision Invest" loading="lazy">
                                                </figure>
                                                                                    </div>
                                                                    </div>
                            </div>
                                                    <div class="clntscs">
                                <div class="row row-cols-2 row-cols-md-4 gx-0 gx-md-10 gx-xl-15 gy-md-0  gy-5" data-cues="slideInLeft">
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/51/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2025/11/The_Olayan_Group_Logo_20251126_3c611.jpg" alt="OLAYAN Group" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/49/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2025/11/Rafed-Arabia-logo_(1)_20251123_94c77.png" alt="Rafed Arabia RE" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/57/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2025/11/CARE-Logo-03_20251126_bdb5a.png" alt="Care Medical" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/53/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2025/11/DANUBE_20251126_206f0.png" alt="Danube Properties" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                    </div>
                            </div>
                                                    <div class="clntscs">
                                <div class="row row-cols-2 row-cols-md-4 gx-0 gx-md-10 gx-xl-15 gy-md-0  gy-5" data-cues="slideInLeft">
                                                                            <div class="col">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2024/03/013_20230607_a9c56_20240325_c7a85.webp" alt="Tamasuk" loading="lazy">
                                                </figure>
                                                                                    </div>
                                                                            <div class="col">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2024/03/016_20230607_678cc_20240325_3ecff.webp" alt="Mada Holding" loading="lazy">
                                                </figure>
                                                                                    </div>
                                                                            <div class="col">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2024/03/ajan_20230522_4b887_20240325_d5031.webp" alt="Ajlan and Bros" loading="lazy">
                                                </figure>
                                                                                    </div>
                                                                            <div class="col">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2023/06/rikaz_20230606_95b39.jpg" alt="Rikaz" loading="lazy">
                                                </figure>
                                                                                    </div>
                                                                    </div>
                            </div>
                                                    <div class="clntscs">
                                <div class="row row-cols-2 row-cols-md-4 gx-0 gx-md-10 gx-xl-15 gy-md-0  gy-5" data-cues="slideInLeft">
                                                                            <div class="col">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2023/06/masic_20230606_ae422.jpg" alt="Masic" loading="lazy">
                                                </figure>
                                                                                    </div>
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/58/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2025/11/an3D2Rbv_400x400_20251127_da6ab.jpg" alt="Horizon Orbit Group" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                            <div class="col">
                                                                                        <a href="{{ url("/clients/59/projects") }}">
                                                                                            <figure class="px-3 px-md-0 px-xxl-4">
                                                    <img src="https://www.becarabia.com/source/uploads/2026/01/Screenshot_2026-01-05_095432_20260115_2c7ed.png" alt="Al Moosa Health" loading="lazy">
                                                </figure>
                                                                                        </a>
                                                                                    </div>
                                                                    </div>
                            </div>
                                            </div>
                    <!--col-->
                </div>
            </div>
        </section>
@endsection

@section('scripts')
<script>
        var swiper = new Swiper(".groupSwiper", {
            slidesPerView: 3,
            speed: 1500,
            loop: false,
            spaceBetween: 0,
            effect: 'slide',
            pagination: {
                el: ".group-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            breakpoints: {
                0: {
                    slidesPerView: 1,
                    spaceBetween: 30,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
            },
        });
    </script>
<script>
        var swiperbig = new Swiper(".probigSwiper", {
            slidesPerView: 3,
            speed: 1500,
            spaceBetween: 0,
            effect: 'slide',
            pagination: {
                el: ".probig-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            breakpoints: {
                0: {
                    slidesPerView: 1,
                    spaceBetween: 30,
                },
                1024: {
                    slidesPerView: 1,
                    spaceBetween: 30,
                },
            },
        });
    </script>
<script>
        $(document).ready(function() {
            var element = $('.prjt-bnr');
            if (element.height() < 400) {
                element.css({
                    'min-height': '450px ',
                });
            }
        });
    </script>
@endsection
