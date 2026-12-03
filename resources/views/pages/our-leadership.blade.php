@extends('layouts.inner')

@section('title', 'Our Leadership | PARTASGEN Contracting Saudi Arabia')
@section('body_class', 'in-body no-slide')

@section('styles')
<style>
    .tltb-h { color: #9a7b32 !important; }
    hr.blue.br-2 { background-color: #9a7b32 !important; border-color: #9a7b32 !important; opacity: 1 !important; }
    .hist-cnt .wake-fig .yr,
    .gallery-thumbs .swiper-slide-active .cse-itm { color: #9a7b32 !important; }
    .pg-founder-quote {
        color: #9a7b32 !important;
        font-weight: 700;
        text-transform: uppercase;
        line-height: 1.18;
    }
    .pg-quote-mark {
        color: #9a7b32;
        font-family: Georgia, serif;
        font-size: 1.35em;
        line-height: 0;
        vertical-align: -0.15em;
    }
    .pg-founder-arch {
        width: 100%;
        max-width: 390px;
        aspect-ratio: 3 / 4;
        object-fit: cover;
        object-position: top center;
        border-radius: 220px 220px 18px 18px;
        display: block;
        margin: 0 auto;
    }
    .pg-leader-portrait {
        width: 100%;
        aspect-ratio: 4 / 5;
        max-height: 500px;
        object-fit: cover;
        object-position: top center;
    }
    .imscs img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>
@endsection

@section('content')
<div class="wrapper white-slide"></div>
<section class="wrapper">
    <div class="container py-lg-14 py-10 pb-0">
        <div class="mb-10 w-100" data-cues="slideInLeft" data-interval="-200">
            <h1 class="sbttl h2 tltb-h">OUR LEADERSHIP</h1>
            <hr class="mb-md-12 mt-6 mb-8 black op-35">
        </div>
    </div>
</section>

<section class="wrapper">
    <div class="container py-lg-14 py-10 pt-0 pb-4 pb-lg-14">
        <!-- Founder & General Manager: Mr. Bakht Munir (BEC Founder UI) -->
        <div class="row gx-lg-15 gy-lg-12 align-items-center" data-cues="slideInLeft">
            <div class="col-lg-7 order-lg-2">
                <h2 class="sbttl pg-founder-quote">
                    <span class="pg-quote-mark">&ldquo;</span>BUILDING WITH INTEGRITY, DELIVERING WITH PRECISION.<span class="pg-quote-mark">&rdquo;</span>
                </h2>
                <hr class="my-8 blue br-2">
                <div class="d-block d-lg-none mx-auto mb-6" style="max-width: 280px;">
                    <img src="{{ asset('assets/images/team/general-manager.jpg') }}" class="pg-founder-arch" alt="Mr. Bakht Munir - Founder & General Manager" loading="lazy">
                </div>
                <h3 class="fs-25 fw-normal text-uppercase mb-0">MR. BAKHT MUNIR</h3>
                <p class="mb-0 fs-19 fw-normal grey mb-6">Founder &amp; General Manager</p>
                <p>Overseeing daily construction operations, site engineering, technical manpower mobilization, and fleet coordination across Saudi Arabia, ensuring every contract meets client specifications, budgets, and completion dates.</p>
                <p>With steady site supervision and strict safety compliance, our operational teams turn demanding engineering plans into durable, completed facilities.</p>
            </div>
            <div class="col-lg-5 order-lg-1 d-none d-lg-block">
                <figure class="mb-0">
                    <img src="{{ asset('assets/images/team/general-manager.jpg') }}" class="pg-founder-arch" alt="Mr. Bakht Munir - Founder & General Manager" loading="lazy">
                </figure>
            </div>
        </div>

        <hr class="black op-35 mt-md-12 mb-md-12 mt-8 mb-8">

        <!-- CEO: Mr. Muhammad Naeem -->
        <div class="row gx-lg-15 gy-lg-12" data-cues="slideInLeft" data-interval="-200">
            <div class="col-lg-5 mb-8 mb-md-0">
                <img src="{{ asset('assets/images/team/ceo.jpg') }}" class="img-fluid lgcbx pg-leader-portrait" alt="Mr. Muhammad Naeem - CEO" loading="lazy">
            </div>
            <div class="col-lg-7 d-flex align-items-center">
                <div class="w-100">
                    <h3 class="fs-25 fw-normal text-uppercase mb-0">MR. MUHAMMAD NAEEM</h3>
                    <p class="mb-0 fs-19 fw-normal grey mb-3">CEO</p>
                    <hr class="my-8 blue br-2 mt-3 mb-3">
                    <p>Partasgen General Contracting Co. was founded in Riyadh with a straightforward goal: to deliver dependable construction, engineering, and workforce support across Saudi Arabia. Since 2018, we have grown into a reliable partner for civil works, MEP installations, infrastructure, and transport operations.</p>
                    <p>Guided by the growth of Saudi Vision 2030, our leadership remains focused on honest business practices, solid engineering, and long term client relationships, ensuring every project is completed safely and on time.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="wrapper">
    <div class="container d-block d-lg-none pb-2">
        <div class="mb-10 w-100" data-cues="slideInLeft" data-interval="-200">
            <hr class="my-6 black op-35">
        </div>
    </div>
</div>

<!-- History Timeline (2018 - Present) -->
<section class="wrapper position-relative">
    <div class="container pt-lg-14 pb-lg-14 pt-4 pb-10 mt-md-n12">
        <div class="hist-cnt">
            <div class="row gx-lg-12 h-100 d-flex align-items-center">
                <div class="col-lg-2 d-flex align-items-center">
                    <div class="fltbx">
                        <div class="rnd d-none d-lg-block"></div>
                        <h2 class="sbttl h2 d-none d-lg-block">History</h2>
                    </div>
                    <div>
                        <div class="swiper-container gallery-thumbs d-none d-lg-block">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide"><div class="cse-itm">2018</div></div>
                                <div class="swiper-slide"><div class="cse-itm">2019</div></div>
                                <div class="swiper-slide"><div class="cse-itm">2020</div></div>
                                <div class="swiper-slide"><div class="cse-itm">2021</div></div>
                                <div class="swiper-slide"><div class="cse-itm">2022</div></div>
                                <div class="swiper-slide"><div class="cse-itm">2023</div></div>
                                <div class="swiper-slide"><div class="cse-itm">2024</div></div>
                                <div class="swiper-slide"><div class="cse-itm">2025</div></div>
                                <div class="swiper-slide"><div class="cse-itm">2026</div></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-9">
                    <div class="slide-history ov-hidden">
                        <div class="swiper-container gallery-slider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="hsiv position-relative">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-md-5">
                                                <div class="hstr">
                                                    <div class="wake-fig rounded-pill mb-5 d-table d-block d-lg-none"><span class="yr fw-bold">2018</span></div>
                                                    <p class="mb-5 mb-md-0 yr-txt">
                                                        <b>Partasgen General Contracting Co. was established in Riyadh, Kingdom of Saudi Arabia,</b> laying the foundation for reliable civil contracting, technical manpower, and site logistics across the Kingdom.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-md-7">
                                                <div class="imscs">
                                                    <img src="{{ asset('assets/images/about-hero.jpg') }}" class="img-fluid ob-cvr rounded-3" alt="2018 - Established in Riyadh" loading="lazy">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="hsiv position-relative">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-md-5">
                                                <div class="hstr">
                                                    <div class="wake-fig rounded-pill mb-5 d-table d-block d-lg-none"><span class="yr fw-bold">2019</span></div>
                                                    <p class="mb-5 mb-md-0 yr-txt">
                                                        Expanded into <b>electromechanical (MEP) installations and commercial fit-out projects</b> across Riyadh, delivering turnkey building solutions for private and institutional clients.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-md-7">
                                                <div class="imscs">
                                                    <img src="{{ asset('assets/images/about-overview.jpg') }}" class="img-fluid ob-cvr rounded-3" alt="2019 - MEP Expansion" loading="lazy">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="hsiv position-relative">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-md-5">
                                                <div class="hstr">
                                                    <div class="wake-fig rounded-pill mb-5 d-table d-block d-lg-none"><span class="yr fw-bold">2020</span></div>
                                                    <p class="mb-5 mb-md-0 yr-txt">
                                                        Strengthened our <b>Skilled Manpower Deployment division</b>, mobilizing certified engineers, technicians, and specialized trades to keep critical KSA infrastructure sites operational.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-md-7">
                                                <div class="imscs">
                                                    <img src="{{ asset('assets/images/home/service-manpower.jpg') }}" class="img-fluid ob-cvr rounded-3" alt="2020 - Manpower Solutions" loading="lazy">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="hsiv position-relative">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-md-5">
                                                <div class="hstr">
                                                    <div class="wake-fig rounded-pill mb-5 d-table d-block d-lg-none"><span class="yr fw-bold">2021</span></div>
                                                    <p class="mb-5 mb-md-0 yr-txt">
                                                        Launched our dedicated <b>Transportation &amp; Heavy Fleet Division</b>, providing corporate buses, executive transport, and construction logistics throughout Saudi Arabia.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-md-7">
                                                <div class="imscs">
                                                    <img src="{{ asset('assets/images/divisions/divisions-hero.jpg') }}" class="img-fluid ob-cvr rounded-3" alt="2021 - Transportation Division" loading="lazy">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="hsiv position-relative">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-md-5">
                                                <div class="hstr">
                                                    <div class="wake-fig rounded-pill mb-5 d-table d-block d-lg-none"><span class="yr fw-bold">2022</span></div>
                                                    <p class="mb-5 mb-md-0 yr-txt">
                                                        Completed major <b>infrastructure, roadworks, and landscaping contracts</b> across central and eastern provinces, reinforcing our reputation for on-time delivery.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-md-7">
                                                <div class="imscs">
                                                    <img src="{{ asset('assets/images/how-we-work-hero.jpg') }}" class="img-fluid ob-cvr rounded-3" alt="2022 - Infrastructure Works" loading="lazy">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="hsiv position-relative">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-md-5">
                                                <div class="hstr">
                                                    <div class="wake-fig rounded-pill mb-5 d-table d-block d-lg-none"><span class="yr fw-bold">2023</span></div>
                                                    <p class="mb-5 mb-md-0 yr-txt">
                                                        Aligned operations with <b>Saudi Vision 2030 sustainability and QHSE benchmarks</b>, integrating green construction practices and zero-LTI site safety standards.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-md-7">
                                                <div class="imscs">
                                                    <img src="{{ asset('assets/images/sustainability/sustainability-hero.jpg') }}" class="img-fluid ob-cvr rounded-3" alt="2023 - Sustainability & Vision 2030" loading="lazy">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="hsiv position-relative">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-md-5">
                                                <div class="hstr">
                                                    <div class="wake-fig rounded-pill mb-5 d-table d-block d-lg-none"><span class="yr fw-bold">2024</span></div>
                                                    <p class="mb-5 mb-md-0 yr-txt">
                                                        Scaled integrated <b>Contracting &amp; Transport solutions</b> to support giga-projects and commercial developments across Riyadh, Jeddah, and Dammam.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-md-7">
                                                <div class="imscs">
                                                    <img src="{{ asset('assets/images/team-hero.jpg') }}" class="img-fluid ob-cvr rounded-3" alt="2024 - Kingdom-wide Growth" loading="lazy">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="hsiv position-relative">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-md-5">
                                                <div class="hstr">
                                                    <div class="wake-fig rounded-pill mb-5 d-table d-block d-lg-none"><span class="yr fw-bold">2025</span></div>
                                                    <p class="mb-5 mb-md-0 yr-txt">
                                                        Expanded corporate partnerships and modernized our engineering &amp; facility management capabilities to deliver <b>end-to-end turnkey excellence</b>.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-md-7">
                                                <div class="imscs">
                                                    <img src="{{ asset('assets/images/company-profile-hero.jpg') }}" class="img-fluid ob-cvr rounded-3" alt="2025 - Strategic Partnerships" loading="lazy">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="hsiv position-relative">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-md-5">
                                                <div class="hstr">
                                                    <div class="wake-fig rounded-pill mb-5 d-table d-block d-lg-none"><span class="yr fw-bold">2026</span></div>
                                                    <p class="mb-5 mb-md-0 yr-txt">
                                                        Continuing our commitment to <b>innovation, precision engineering, and nationwide KSA delivery</b> across contracting, manpower, and transportation.
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-md-7">
                                                <div class="imscs">
                                                    <img src="{{ asset('assets/images/about-hero.jpg') }}" class="img-fluid ob-cvr rounded-3" alt="2026 - Future Ready" loading="lazy">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
    var slider = new Swiper('.gallery-slider', {
        slidesPerView: 1,
        spaceBetween: 10,
        centeredSlides: true,
        loop: true,
        loopedSlides: 7,
        autoplay: window.innerWidth < 991 ? {
            delay: 3000,
            disableOnInteraction: false,
        } : false,
    });
    var thumbs = new Swiper('.gallery-thumbs', {
        slidesPerView: 'auto',
        spaceBetween: 0,
        centeredSlides: true,
        loop: true,
        loopedSlides: 7,
        slideToClickedSlide: true,
        direction: 'vertical',
    });
    slider.controller.control = thumbs;
    thumbs.controller.control = slider;
</script>
@endsection
