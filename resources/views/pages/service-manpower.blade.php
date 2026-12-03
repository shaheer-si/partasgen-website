@php
    $isAr = $isAr ?? (request()->is('ar') || request()->is('ar/*'));
    $prefix = $isAr ? '/ar' : '';
    $pageTitle = $isAr ? 'حلول القوى العاملة | بارتاسجن للمقاولات العامة' : 'Manpower Solutions | PARTASGEN Contracting Saudi Arabia';
    $relatedServices = [
        ['slug' => 'turnkey-contracting', 'img' => 'service-turnkey.jpg', 'en' => 'Turnkey Contracting', 'en_d' => 'Operational effectiveness and value engineering across all contracting services.', 'ar' => 'البناء والتشييد', 'ar_d' => 'تنفيذ متكامل وهندسة قيمة عبر جميع خدمات المقاولات بأعلى معايير الجودة.'],
        ['slug' => 'infrastructure', 'img' => 'service-infrastructure.jpg', 'en' => 'Infrastructure', 'en_d' => 'Comprehensive infrastructure execution from earthwork and roads to utility networks.', 'ar' => 'البنية التحتية', 'ar_d' => 'حلول متكاملة من أعمال الحفر والطرق إلى شبكات المياه والطاقة والمرافق.'],
        ['slug' => 'landscaping-and-lantation', 'img' => 'service-landscaping.jpg', 'en' => 'Landscaping & Plantation', 'en_d' => 'Sustainable landscape design, installation, and maintenance services.', 'ar' => 'الزراعة وتنسيق الحدائق', 'ar_d' => 'تصميم وتنفيذ وصيانة المساحات الخضراء بما يحافظ على المياه والبيئة.'],
        ['slug' => 'mep-services', 'img' => 'service-mep.jpg', 'en' => 'MEP Solutions', 'en_d' => 'Mechanical, Electrical, and Plumbing installations integrated into modern structures.', 'ar' => 'الخدمات الكهروميكانيكية', 'ar_d' => 'أعمال ميكانيكية وكهربائية وسباكة دقيقة ومتكاملة للمباني والمنشآت.'],
        ['slug' => 'facade-fitout-solutions', 'img' => 'service-facade.jpg', 'en' => 'Facade & Fitout Solutions', 'en_d' => 'Architectural facades and bespoke interior fit-out solutions across sectors.', 'ar' => 'الواجهات والتجهيز الداخلي', 'ar_d' => 'تجهيز واجهات ومساحات داخلية شاملة مصممة بدقة عالية.'],
        ['slug' => 'concrete-solutions', 'img' => 'service-concrete.jpg', 'en' => 'Concrete Solutions', 'en_d' => 'High-grade ready-mixed concrete supply delivered reliably on schedule.', 'ar' => 'الحلول الخرسانية', 'ar_d' => 'توريد خرسانة جاهزة عالية الجودة في الوقت المحدد للمشاريع الكبرى.'],
        ['slug' => 'flooring-solutions', 'img' => 'service-flooring.jpg', 'en' => 'Flooring Solutions', 'en_d' => 'Durable industrial, commercial, and residential flooring systems.', 'ar' => 'حلول الأرضيات', 'ar_d' => 'تركيب أرضيات متينة وعالية الجودة للتطبيقات الصناعية والتجارية والسكنية.'],
        ['slug' => 'real-estate-investment-and-development', 'img' => 'service-realestate.jpg', 'en' => 'Real Estate Investment and Development', 'en_d' => 'Integrated property development from land acquisition to project handover.', 'ar' => 'الاستثمار والتطوير العقاري', 'ar_d' => 'تطوير واستثمار عقاري شامل من تملك الأراضي حتى تسليم الوحدات.'],
        ['slug' => 'facility-management', 'img' => 'service-facility.jpg', 'en' => 'Facility Management', 'en_d' => 'Hard and Soft facility operations, security, and QHSE support.', 'ar' => 'إدارة المرافق', 'ar_d' => 'إدارة وتشغيل المرافق الصلبة والناعمة وخدمات السلامة والأمن المهني.'],
    ];
@endphp
@extends('layouts.inner')

@section('title', $pageTitle)
@section('body_class', 'in-body no-slide')

@section('styles')
<style>
.service-main-img {
    background: #ffffff;
}
.service-main-img, .service-main-img img {
    opacity: 1 !important;
    visibility: visible !important;
    width: 100%;
    object-fit: contain !important;
}
</style>
@endsection

@section('content')
<div class="wrapper white-slide"></div>
<section class="wrapper strsgn">
    <div class="container pt-lg-14 pt-10 cpt-0">
        <div class="row gy-md-4 gy-4 awrd-dtl">
            <div class="col-md-12">
                <h1 class="h2 sbttl fs-h3 mb-5">
                    {{ $isAr ? 'حلول القوى العاملة' : 'Manpower Solutions' }}
                </h1>
                <div class="awritms mb-4 mb-md-6 mb-lg-10">
                    <div class="row d-flex align-items-center gx-md-12">
                        <div class="col-md-12">
                            <div class="swiper mySwiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide swiper-slide-active">
                                        <div class="service-main-img">
                                            <img src="{{ asset('assets/images/services/banner-manpower.jpg') }}" alt="{{ $isAr ? 'حلول القوى العاملة' : 'Manpower Solutions' }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="rms-padding">
                    @if($isAr)
                        <p>تقدّم شركة بارتاسجن للمقاولات العامة خدمات توفير المهندسين المؤهلين والفنيين المهرة ومشرفي المواقع والعمالة الحرفية المعتمدة لمشاريع البناء المدني والأعمال الكهروميكانيكية والبنية التحتية في المملكة العربية السعودية، مع الالتزام الكامل بمتطلبات السلامة المهنية وجداول التنفيذ المعتمدة.</p>
                        <p>نعتمد في تجهيز الكوادر على اختبارات الكفاءة العملية والتحقق من الخبرات والامتثال الكامل لأنظمة العمل السعودية، لتوفير فرق فنية جاهزة للعمل الفوري وفق حجم المشروع ومتطلباته الهندسية.</p>
                        <h2 class="text-primary">مجالات خبرتنا</h2>
                        <h4 class="text-primary">الحرف الإنشائية والمدنية</h4>
                        <p>توفير البنّائين وحدّادي التسليح ونجاري الشدات وفنيي الخرسانة والعمالة الميدانية المدربة لأعمال الهيكل الإنشائي.</p>
                        <h4 class="text-primary">فنيو الأعمال الكهروميكانيكية (MEP)</h4>
                        <p>كهربائيون مرخصون وفنيو تكييف وتبريد وسباكون وفنيو تمديدات أنابيب واختبار تشغيل للمباني التجارية والصناعية.</p>
                        <h4 class="text-primary">الهندسة والإشراف الميداني</h4>
                        <p>مهندسو مشاريع ومشرفو مواقع ومراقبو جودة (QA/QC) ومسؤولو سلامة مهنية لمتابعة الأعمال اليومية في الموقع.</p>
                        <h4 class="text-primary">مشغلو المعدات الثقيلة والرفع</h4>
                        <p>مشغلو رافعات ومعدات ثقيلة وفنيو سقالات وعمليات رفع معتمدون للعمل في المشاريع الكبرى بأعلى معايير الأمان.</p>
                    @else
                        <p>Partasgen Contracting provides qualified engineers, skilled technicians, site supervisors, and certified craftsmen for civil construction, electromechanical installations, and infrastructure developments across Saudi Arabia. Our workforce mobilization ensures every site maintains safety compliance, technical readiness, and disciplined project progress.</p>
                        <p>Through structured trade testing, credential verification, and full compliance with Saudi labor regulations, we deploy dependable technical teams scaled directly to your construction schedule and site workload.</p>
                        <h2 class="text-primary">Our Areas of Expertise</h2>
                        <h4 class="text-primary">Civil &amp; Structural Trades</h4>
                        <p>Certified masons, steel fixers, shuttering carpenters, concrete finishers, and general site crew deployed for structural works.</p>
                        <h4 class="text-primary">MEP &amp; Electromechanical Technicians</h4>
                        <p>Licensed electricians, HVAC technicians, pipefitters, plumbers, and testing technicians experienced in commercial and industrial facilities.</p>
                        <h4 class="text-primary">Engineering &amp; Site Supervision</h4>
                        <p>Civil engineers, site superintendents, QA/QC inspectors, and site safety officers supporting daily construction supervision.</p>
                        <h4 class="text-primary">Equipment Operators &amp; Rigging</h4>
                        <p>Certified crane operators, heavy machinery operators, riggers, and scaffolders trained for high-volume project sites.</p>
                    @endif
                </div>
                <hr class="black op-35 mt-4 mt-xl-8 mt-xxl-12 mb-5">
            </div>
            <div class="ctrlbt mt-0" id="prev-nxt-icn">
                <div class="d-flex w-100 justify-content-end align-items-center gap-3 mb-12">
                    <div class="vall-mn d-flex align-items-center gap-2">
                        <a href="{{ url($prefix . '/services') }}">
                            <p class="mb-0">{{ $isAr ? 'عرض جميع الخدمات' : 'View all Services' }}</p>
                        </a>
                        <a href="{{ url($prefix . '/services') }}" class="align-items-center d-flex">
                            <span class="more-btn"><i class="ti {{ $isAr ? 'ti-arrow-left' : 'ti-arrow-right' }}"></i></span>
                        </a>
                    </div>
                    <a href="{{ url($prefix . '/service/real-estate-investment-and-development') }}" class="align-items-center d-flex">
                        <span class="flex-center">
                            <i class="ti {{ $isAr ? 'ti-arrow-right' : 'ti-arrow-left' }}"></i>
                        </span>
                    </a>
                    <a href="{{ url($prefix . '/service/facility-management') }}" class="align-items-center d-flex">
                        <span class="flex-center">
                            <i class="ti {{ $isAr ? 'ti-arrow-left' : 'ti-arrow-right' }}"></i>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="wrapper service-slider mb-10 px-4 px-md-2">
    <div class="container px-0 px-md-3">
        <div class="mb-3">
            <h2 class="sbttl mb-8">{{ $isAr ? 'خدمات أخرى' : 'OTHER SERVICES' }}</h2>
        </div>
        <div class="service-slider__div">
            <div class="swiper serviceSwiper mb-5">
                <div class="swiper-wrapper">
                    @foreach($relatedServices as $srv)
                        <div class="swiper-slide">
                            <div class="service-card {{ $isAr ? 'service-card-ar' : '' }}" style="background-image:url({{ asset('assets/images/home/' . $srv['img']) }})">
                                <div class="service-card__header">
                                    <h3>{{ $isAr ? $srv['ar'] : $srv['en'] }}</h3>
                                </div>
                                <div class="service-card__content">
                                    <a href="{{ url($prefix . '/service/' . $srv['slug']) }}" class="service-link"></a>
                                    <h3>{{ $isAr ? $srv['ar'] : $srv['en'] }}</h3>
                                    <p>{{ $isAr ? $srv['ar_d'] : $srv['en_d'] }}</p>
                                    <div class="circle-link">
                                        <a href="{{ url($prefix . '/service/' . $srv['slug']) }}"><i class="ti {{ $isAr ? 'ti-arrow-left' : 'ti-arrow-right' }}"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="swiper-button-next sernav-nxt"><i class="ti {{ $isAr ? 'ti-arrow-left' : 'ti-arrow-right' }}"></i></div>
            <div class="swiper-button-prev sernav-prv"><i class="ti {{ $isAr ? 'ti-arrow-right' : 'ti-arrow-left' }}"></i></div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Swiper === 'function') {
        new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 0
        });
        new Swiper(".serviceSwiper", {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            navigation: { nextEl: '.sernav-nxt', prevEl: '.sernav-prv' },
            breakpoints: {
                320: { slidesPerView: 1, spaceBetween: 20 },
                480: { slidesPerView: 1, spaceBetween: 30 },
                640: { slidesPerView: 2, spaceBetween: 30 },
                991: { slidesPerView: 3 }
            }
        });
    }
});
</script>
@endsection
