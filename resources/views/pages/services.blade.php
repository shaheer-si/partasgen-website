@extends('layouts.inner')

@section('title', 'Services | PARTASGEN Contracting Saudi Arabia')
@section('body_class', 'in-body')

@section('content')
<section class="wrapper banner-sc">
            <figure class="imgLiquid">
                <img src="{{ asset('assets/images/home/services-hero.jpg') }}" alt="Partasgen Contracting Services" width="1920" height="720" fetchpriority="high">
            </figure>
            <div class="container pt-md-21 pb-md-14 pt-16 pb-10">
                <div class="row align-items-center">
                    <div class="col-md-12 ">
                        <div class="mnttls text-white d-flex flex-wrap">
                            <div class="ovrhdn">
                                <h1 class="mnttls text-white" data-cue="slideInDown" data-group="bnr">
                                    Our Services
                                </h1>
                            </div>
                        </div>
                        <div class="ovrhdn">
                            <p class="mb-3 mb-md-0" data-cue="slideInDown" data-group="bnr">
                                AIMING FOR EXCELLENCE AT EVERY STEP</p>
                        </div>
                    </div>
                    <!--/.row -->
                </div>
                <!--/.container -->
            </div>
        </section>
        <section class="wrapper">
            <div class="container py-lg-14 py-10">
                <div class="row d-flex align-items-stretch gx-lg-12 gy-lg-12 gy-md-8 gy-4" data-cues="slideInLeft"
                    data-intervel="1000" data-duration="1000">
                    <div class="col-md-6 order-md-1">
                        <figure class="imgfls ovrhdn rounded-4 imgLiquid">
                            <img src="{{ asset('assets/images/home/services-overview.jpg') }}"
                                class="img-fluid w-100 mvlfrt1" loading="lazy" alt="Our Construction Services">
                        </figure>
                    </div>
                    <!--col-->
                    <div class="col-md-6 order-md-2">
                        <h2 class="sbttl mb-lg-5 mb-2" id="#head-ttl">Our Services</h2>
                        <p>Partasgen Contracting offers a wide array of contracting services. With an excellent track record spanning over a quarter-century of industry experience, the company has built a reputation as a vital regional entity. Our expertise is rooted in a deep understanding of the construction landscape, enabling us to deliver projects that seamlessly combine quality, innovation, and efficiency.</p>

<p>Driven by a commitment to excellence, we partner with clients to bring their visions to life while maintaining the highest standards of safety, sustainability, and operational integrity. With a presence across various industries, we ensure top-tier quality and service through every stage of our projects.</p>
                    </div>
                </div>
                <!--col-->
            </div>
        </section>
        <section class="wrapper">
            <div class="container pb-lg-14 pb-10">
                <div class="row gy-6 gx-xxl-10 row-cols-1 row-cols-sm-1 row-cols-md-2 row-cols-lg-3">
                                        <div class="col">
                        <div class="service-card border-0"
                            style="background-image:url({{ asset('assets/images/home/service-turnkey.jpg') }})">
                            <div class="service-card__header">
                                <h3>Turnkey Contracting</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url("/service/turnkey-contracting") }}" class="service-link"></a>
                                <h3>Turnkey Contracting</h3>
                                <p>Our contracting division focuses on practical engineering, dependable site supervision, and disciplined cost control. Every commercial, industrial, and residential build is planned carefully to meet Saudi building codes and client timelines.</p>
                                <div class="circle-link">
                                    <a href="{{ url("/service/turnkey-contracting") }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="col">
                        <div class="service-card border-0"
                            style="background-image:url({{ asset('assets/images/home/service-infrastructure.jpg') }})">
                            <div class="service-card__header">
                                <h3>Infrastructure</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url("/service/infrastructure") }}" class="service-link"></a>
                                <h3>Infrastructure</h3>
                                <p>Our infrastructure division handles earthworks, road networks, storm drainage, water supply, sewage lines, and utility corridors across Saudi Arabia. We manage every stage from excavation and grading through testing and ongoing maintenance to support growing urban and industrial districts.</p>
                                <div class="circle-link">
                                    <a href="{{ url("/service/infrastructure") }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="col">
                        <div class="service-card border-0"
                            style="background-image:url({{ asset('assets/images/home/service-landscaping.jpg') }})">
                            <div class="service-card__header">
                                <h3>Landscaping & Plantation</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url("/service/landscaping-and-lantation") }}" class="service-link"></a>
                                <h3>Landscaping & Plantation</h3>
                                <p>We design, build, and maintain outdoor spaces suited to the Saudi climate, combining smart irrigation with durable hardscape and native greenery. Our landscaping teams help commercial complexes, public parks, and residential communities stay green while conserving water.</p>
                                <div class="circle-link">
                                    <a href="{{ url("/service/landscaping-and-lantation") }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="col">
                        <div class="service-card border-0"
                            style="background-image:url({{ asset('assets/images/home/service-mep.jpg') }})">
                            <div class="service-card__header">
                                <h3>MEP Solutions</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url("/service/mep-services") }}" class="service-link"></a>
                                <h3>MEP Solutions</h3>
                                <p>Our MEP specialists handle HVAC, electrical power distribution, lighting, plumbing, and fire protection systems under one roof. By coordinating closely with structural teams from day one, we deliver reliable building systems that operate safely and efficiently.</p>
                                <div class="circle-link">
                                    <a href="{{ url("/service/mep-services") }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="col">
                        <div class="service-card border-0"
                            style="background-image:url({{ asset('assets/images/home/service-facade.jpg') }})">
                            <div class="service-card__header">
                                <h3>Facade & Fitout Solutions</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url("/service/facade-fitout-solutions") }}" class="service-link"></a>
                                <h3>Facade & Fitout Solutions</h3>
                                <p>Our interior fit out teams turn empty shells into functional offices, retail spaces, hospitality venues, and institutional interiors. From partitioning and ceilings to joinery and lighting, we manage materials, workmanship, and handover schedules with strict attention to detail.</p>
                                <div class="circle-link">
                                    <a href="{{ url("/service/facade-fitout-solutions") }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="col">
                        <div class="service-card border-0"
                            style="background-image:url({{ asset('assets/images/home/service-concrete.jpg') }})">
                            <div class="service-card__header">
                                <h3>Concrete Solutions</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url("/service/concrete-solutions") }}" class="service-link"></a>
                                <h3>Concrete Solutions</h3>
                                <p>We supply tested ready mixed concrete engineered for structural strength and local weather conditions across the Kingdom. With strict batching quality checks and punctual fleet dispatch, we keep pour schedules on track for foundations, slabs, and civil structures.</p>
                                <div class="circle-link">
                                    <a href="{{ url("/service/concrete-solutions") }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="col">
                        <div class="service-card border-0"
                            style="background-image:url({{ asset('assets/images/home/service-flooring.jpg') }})">
                            <div class="service-card__header">
                                <h3>Flooring Solutions</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url("/service/flooring-solutions") }}" class="service-link"></a>
                                <h3>Flooring Solutions</h3>
                                <p>We install heavy duty industrial epoxy, polished concrete, marble, terrazzo, and commercial tile flooring built for high traffic environments. Every surface is leveled, cured, and finished to hold up under daily operational wear.</p>
                                <div class="circle-link">
                                    <a href="{{ url("/service/flooring-solutions") }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="col">
                        <div class="service-card border-0"
                            style="background-image:url({{ asset('assets/images/home/service-realestate.jpg') }})">
                            <div class="service-card__header">
                                <h3>Real Estate Investment and Development</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url("/service/real-estate-investment-and-development") }}" class="service-link"></a>
                                <h3>Real Estate Investment and Development</h3>
                                <p>Our development group plans and builds residential and commercial properties across Saudi Arabia with direct oversight from land assessment through handover. We focus on durable construction, practical layouts, and long term value for property owners and residents.</p>
                                <div class="circle-link">
                                    <a href="{{ url("/service/real-estate-investment-and-development") }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="col">
                        <div class="service-card border-0"
                            style="background-image:url({{ asset('assets/images/home/service-manpower.jpg') }})">
                            <div class="service-card__header">
                                <h3>Manpower Solutions</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url("/service/manpower-solutions") }}" class="service-link"></a>
                                <h3>Manpower Solutions</h3>
                                <p>We deploy vetted civil engineers, MEP technicians, site supervisors, safety officers, and certified tradespeople to project sites across Saudi Arabia, helping contractors scale their workforce quickly without compromising site discipline.</p>
                                <div class="circle-link">
                                    <a href="{{ url("/service/manpower-solutions") }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="col">
                        <div class="service-card border-0"
                            style="background-image:url({{ asset('assets/images/home/service-facility.jpg') }})">
                            <div class="service-card__header">
                                <h3>Facility Management</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url("/service/facility-management") }}" class="service-link"></a>
                                <h3>Facility Management</h3>
                                <p>Our facility management teams keep commercial towers, compounds, and industrial sites running smoothly through preventive maintenance, MEP upkeep, cleaning, and site safety services tailored to each property.</p>
                                <div class="circle-link">
                                    <a href="{{ url("/service/facility-management") }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                    </div>
            </div>
        </section>
@endsection

@section('scripts')
<script>
    var swiper = new Swiper(".groupSwiper", {
        slidesPerView: 3,
        speed: 2000,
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
            delay: 6000,
            disableOnInteraction: false,
        },
        breakpoints: {
            0: {
                slidesPerView: 1,
                spaceBetween: 20,
            },
            1024: {
                slidesPerView: 1,
                spaceBetween: 20,
            },
        },
    });
    </script>
@endsection
