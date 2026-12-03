@extends('layouts.inner')

@section('title', 'بارتاسجن | البناء والمقاولات العامة في المملكة العربية السعودية')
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
                        <div class="v-wr-cont"><div class="bg-video-wrap"><img class="myVideo" src="{{ asset('assets/images/home/hero-1.jpg') }}" alt="شركة بارتاسجن للمقاولات العامة" fetchpriority="high"></div></div>
                        <div class="container h-100">
                            <div class="row h-100">
                                <div class="col-md-12 justify-content-end align-self-end mb-15 px-5 px-sm-0">
                                    <div class="row d-flex align-items-end gx-md-0">
                                        <div class="col-md-7">
                                            <div class="mnttls text-white d-flex flex-wrap">
                                                <div class="ovrhdn">
                                                    <h1 class="mnttls text-white">
                                                        ابنِ غدك
اليوم
                                                    </h1>
                                                </div>
                                            </div>
                                            <div class="ovrhdn">
                                                <hr>
                                            </div>
                                            <div class="ovrhdn">
                                                <p class="mb-3 mb-md-0">استمتع بقمة التميز في عالم التشييد</p>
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
                        <div class="v-wr-cont"><div class="bg-video-wrap"><img class="myVideo" src="{{ asset('assets/images/home/hero-2.jpg') }}" alt="شركة بارتاسجن للمقاولات العامة"></div></div>
                        <div class="container h-100">
                            <div class="row h-100">
                                <div class="col-md-12 justify-content-end align-self-end mb-15 px-5 px-sm-0">
                                    <div class="row d-flex align-items-end gx-md-0">
                                        <div class="col-md-7">
                                            <div class="mnttls text-white d-flex flex-wrap">
                                                <div class="ovrhdn">
                                                    <h2 class="mnttls text-white">
                                                        الشفافية، الجودة،<br> الالتزام
                                                    </h2>
                                                </div>
                                            </div>
                                            <div class="ovrhdn">
                                                <hr>
                                            </div>
                                            <div class="ovrhdn">
                                                <p class="mb-3 mb-md-0">الاحترافية التي لا تضاهى في عالم التشييد</p>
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
                        <div class="v-wr-cont"><div class="bg-video-wrap"><img class="myVideo" src="{{ asset('assets/images/home/hero-3.jpg') }}" alt="شركة بارتاسجن للمقاولات العامة"></div></div>
                        <div class="container h-100">
                            <div class="row h-100">
                                <div class="col-md-12 justify-content-end align-self-end mb-15 px-5 px-sm-0">
                                    <div class="row d-flex align-items-end gx-md-0">
                                        <div class="col-md-7">
                                            <div class="mnttls text-white d-flex flex-wrap">
                                                <div class="ovrhdn">
                                                    <h2 class="mnttls text-white">
                                                        الصحة والسلامة<br> على رأس أولوياتنا
                                                    </h2>
                                                </div>
                                            </div>
                                            <div class="ovrhdn">
                                                <hr>
                                            </div>
                                            <div class="ovrhdn">
                                                <p class="mb-3 mb-md-0">كُن جزءًا من الجيل الذي يجعل الصحة والسلامة على رأس أولوياته لتحقيق التميز</p>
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
                        alt="عن بارتاسجن للمقاولات العامة" loading="lazy">
                </figure>
            </div>
            <!--col-->
            <div class="col-md-6" data-cues="slideInLeft" data-interval="-200">
                <h6 class="tplns">نبذة عامة</h6>
                <h2 class="sbttl">نعمل بفكر مميز لنشيد أفضل المباني</h2>
                <figure class="mb-5 mb-md-0 ovrhdn d-block d-md-none" data-cues="slideInLeft" data-duration="2000">
                    <img src="{{ asset('assets/images/home/overview-architecture.png') }}" alt="عن بارتاسجن للمقاولات العامة" loading="lazy">
                </figure>
                <div data-snippet="true"><p>تأسست شركة بارتاسجن للمقاولات العامة في الرياض لتعلن عن مسيرة رائدة من النجاح بمشروعات كبرى ذات طابع معماري حديث، لتتحول بارتاسجن بذلك إلى شركة مقاولات متكاملة ورائدة توفر مشروعات تتضمن تنفيذ كافة المراحل من البنية التحتية وحتى مراحل التسليم النهائية ، إذ تنوعت تلك المشروعات ما بين مدنية وإنشائية والأعمال الكهروميكانيكية، فضلا عن مشروعات البنية التحتية والمناظر الطبيعية والخدمات الهندسية واللوجيستية ، وغيرها العديد والمزيد.</p></div>
                <a class="btn rounded-pill btnbec btnbrd-white"
                    href="ar/about">لمزيد من القراءة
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
                            <p class="counter cnt-tlt ">+25</p>
                            <p>عاما من الخبرة</p>
                        </div>
                    </div>
                    <!--/column -->
                    <div class="col-md-3 col-6">
                        <div class="cntrmsx ">
                            <p class="counter cnt-tlt">+10K</p>
                            <p>موظف محترف</p>
                        </div>
                    </div>
                    <!--/column -->
                    <div class="col-md-3 col-6">
                        <div class="cntrmsx">
                            <p class="counter cnt-tlt">+120</p>
                            <p>مشروع تم تسليمه</p>
                        </div>
                    </div>
                    <!--/column -->
                    <div class="col-md-3 col-6">
                        <div class="cntrmsx">
                            <p class="counter cnt-tlt">+600</p>
                            <p>مهندس وفني</p>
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
            <h2 class="sbttl">خدماتنا</h2>
            <p class="sbttl-p">نسعى للتميز في كل خطوة</p>
        </div>
        <div class="service-slider__div">
            <div class="swiper serviceSwiper mb-5">
                <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-turnkey.jpg') }}')">
                            <div class="service-card__header">
                                <h3>البناء والتشييد</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/ar/service/turnkey-contracting') }}" class="service-link"></a>
                                <h3>البناء والتشييد</h3>
                                <p>نقدّم أداءً تشغيليًا متميزًا وهندسة قيمة عبر جميع خدماتنا التعاقدية. ترتكز منهجيتنا على تقديم حلول مبتكرة بأعلى المعايير، مما يضمن أن كل مشروع نتولاه يتجاوز توقعات العملاء من حيث الجودة والكفاءة.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/ar/service/turnkey-contracting') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-infrastructure.jpg') }}')">
                            <div class="service-card__header">
                                <h3>البنية التحتية</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/ar/service/infrastructure') }}" class="service-link"></a>
                                <h3>البنية التحتية</h3>
                                <p>نحن نقدم خدمات البنية التحتية الشاملة المصممة خصيصًا لتلبية الاحتياجات المتنوعة لمشاريع البناء الحديثة. وبفضل خبرتنا الواسعة في إدارة وتنفيذ أعمال البنية التحتية، فإننا نقدم حلولاً شاملة من أعمال الحفر وبناء الطرق إلى أنظمة المرافق المتقدمة، بما في ذلك أنظمة المياه والصرف الصحي والتيار المنخفض. تضمن خبرتنا تنفيذ المشروع بسلاسة والصيانة المستمرة، مما يوفر بنية تحتية متينة وفعالة للتطورات الحضرية والصناعية.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/ar/service/infrastructure') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-landscaping.jpg') }}')">
                            <div class="service-card__header">
                                <h3>الزراعة وتنسيق الحدائق</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/ar/service/landscaping-and-lantation') }}" class="service-link"></a>
                                <h3>الزراعة وتنسيق الحدائق</h3>
                                <p>نقدّم حلولاً مبتكرة وفعّالة لتنسيق المساحات الخضراء تهدف إلى تحسين البيئة مع الحفاظ على المياه والطاقة. خدماتنا مصممة لتحويل المساحات غير المستخدمة إلى مناظر طبيعية حيوية تعزز جودة الحياة. نحن متخصصون في تصميم وتركيب وتشغيل وصيانة العناصر المختلفة للمناظر الطبيعية، مع ضمان أن تكون كل المشاريع ممتعة من الناحية الجمالية ومستدامة.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/ar/service/landscaping-and-lantation') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-mep.jpg') }}')">
                            <div class="service-card__header">
                                <h3>الخدمات الميكانيكية والكهربائية والصرف الصحي</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/ar/service/mep-services') }}" class="service-link"></a>
                                <h3>الخدمات الميكانيكية والكهربائية والصرف الصحي</h3>
                                <p>تعتمد خدماتنا الميكانيكية والكهربائية والسباكة (MEP) على التميز الفني والالتزام بتقديم المرافق الأساسية التي تلبي أعلى المعايير. من خلال فريق MEP/HVAC الداخلي المتخصص في الهندسة الميكانيكية والكهربائية وأعمال السباكة، فإننا نضمن تنفيذ كل مشروع بدقة وكفاءة. تتكامل حلول الهندسة الكهربائية والميكانيكية الشاملة الخاصة بنا بسلاسة في تصميمات المباني، مع التركيز على الكفاءة والموثوقية والاستدامة، مما يعزز الأداء العام والراحة لكل مبنى.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/ar/service/mep-services') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-facade.jpg') }}')">
                            <div class="service-card__header">
                                <h3>الواجهات والتجهيز الداخلي</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/ar/service/facade-fitout-solutions') }}" class="service-link"></a>
                                <h3>الواجهات والتجهيز الداخلي</h3>
                                <p>نحن متخصصون في تقديم حلول تجهيز شاملة مصممة لتلبية الاحتياجات الفريدة لعملائنا. تمتد خبرتنا عبر مختلف القطاعات، ويركز فريقنا الماهر من المصممين والمهندسين ومديري المشاريع على مرحلة التجهيز، وتحويل المفاهيم إلى مساحات مادية تلبي متطلبات عملائنا المحددة.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/ar/service/facade-fitout-solutions') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-concrete.jpg') }}')">
                            <div class="service-card__header">
                                <h3>الحلول الخرسانية</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/ar/service/concrete-solutions') }}" class="service-link"></a>
                                <h3>الحلول الخرسانية</h3>
                                <p>نحن من الموردين الرائدين للخرسانة الجاهزة في المملكة، ونشتهر بمساهماتنا الناجحة في المشاريع المميزة في جميع أنحاء المنطقة. إن نهجنا في كل مشروع يرتكز على الشراكة، مما يضمن التزامنا الكامل بتلبية مواعيد المشروع وتجاوز التوقعات. نحن نفخر بالالتزام بالمواعيد، ونقوم باستمرار بتسليم الخرسانة عالية الجودة ذات القيمة المضافة في الوقت المحدد، في كل مرة. إن سمعتنا في الموثوقية والتميز تجعل من بارتاسجن الحلول الخرسانية شريكًا موثوقًا به في صناعة البناء.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/ar/service/concrete-solutions') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-flooring.jpg') }}')">
                            <div class="service-card__header">
                                <h3>حلول الأرضيات</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/ar/service/flooring-solutions') }}" class="service-link"></a>
                                <h3>حلول الأرضيات</h3>
                                <p>تم تصميم حلول الأرضيات لدينا لتمزج بين المتانة والأداء العالي والأناقة، لتلبية احتياجات مجموعة متنوعة من التطبيقات الصناعية والتجارية والسكنية. من خلال التركيز على الدقة واستخدام مواد فائقة الجودة، نضمن تركيبًا خاليًا من العيوب وأداءً طويل الأمد، مقدمين بذلك جودة استثنائية تعزز من الجمال والوظيفة.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/ar/service/flooring-solutions') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-realestate.jpg') }}')">
                            <div class="service-card__header">
                                <h3>الاستثمار والتطوير العقاري</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/ar/service/real-estate-investment-and-development') }}" class="service-link"></a>
                                <h3>الاستثمار والتطوير العقاري</h3>
                                <p>تقدم شركة بارتاسجن للمقاولات العامة خدمات استثمار عقاري شاملة، مع التركيز على تقديم حلول إسكان اجتماعية ميسورة التكلفة وفعالة. يشارك فريق تطوير العقارات لدينا في كل جانب من جوانب دورة حياة التطوير، من الاستحواذ على الأراضي إلى خدمة ما بعد البيع. وهذا يضمن أن يتمتع الفريق بالسيطرة الكاملة على عملية التطوير بأكملها، مما يسمح بتجربة أكثر سلاسة وتكاملاً.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/ar/service/real-estate-investment-and-development') }}"><i class="ti ti-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card service-card-ar"
                            style="background-image:url('{{ asset('assets/images/home/service-manpower.jpg') }}')">
                            <div class="service-card__header">
                                <h3>حلول القوى العاملة</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/ar/service/manpower-solutions') }}" class="service-link"></a>
                                <h3>حلول القوى العاملة</h3>
                                <p>نوفّر مهندسين ومشرفي مواقع وفنيين وعمالة مهنية معتمدة لتنفيذ المشاريع الإنشائية والكهروميكانيكية ومشاريع البنية التحتية في المملكة العربية السعودية.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/ar/service/manpower-solutions') }}"><i class="ti ti-arrow-left"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                                        <div class="swiper-slide">
                        <div class="service-card"
                            style="background-image:url('{{ asset('assets/images/home/service-facility.jpg') }}')">
                            <div class="service-card__header">
                                <h3>إدارة المرافق</h3>
                            </div>
                            <div class="service-card__content">
                                <a href="{{ url('/ar/service/facility-management') }}" class="service-link"></a>
                                <h3>إدارة المرافق</h3>
                                <p>نحن نقدم مجموعة كاملة من خدمات إدارة المرافق المصممة لتعظيم إمكانات منشأتك وضمان عمليات سلسة وفعالة. يقدم فريق الخبراء لدينا خدمات إدارة المرافق الصلبة والناعمة، إلى جانب حلول الأمن والصحة والسلامة والبيئة المتخصصة، المصممة لتلبية احتياجاتك الفريدة.</p>
                                <div class="circle-link">
                                    <a href="{{ url('/ar/service/facility-management') }}"><i class="ti ti-arrow-right"></i></a>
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
                <a class="btn rounded-pill btnbec btnbrd-white" href="{{ url('/ar/services') }}">عرض جميع الخدمات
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
                <h2 class="sbttl text-white">مشاريعنا المميزة</h2>
                <p class="sbttl-p">الجودة، الالتزام، القيمة. تم التسليم</p>
            </div>
        </div>
        <div class="container">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home"
                        type="button" role="tab" aria-controls="home" aria-selected="true">المنجزة</button>
                </li>
                <li class="hr-line">|</li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile"
                        type="button" role="tab" aria-controls="profile" aria-selected="false">الجارية</button>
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
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="قطاع المشروع" loading="lazy">
                                            </div>
                                            <h3>منتجع وحديقة مغامرات جبل خيرة</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">العميل</span>Asfar
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الاستشاري</span>Saudi Consult
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الموقع</span>Al Baha
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">تاريخ الإنجاز</span>
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/1790837302_khairah-mountain-resort.jpg" alt="منتجع وحديقة مغامرات جبل خيرة" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">التفاصيل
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
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="قطاع المشروع" loading="lazy">
                                            </div>
                                            <h3>هامتون باي هيلتون</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">العميل</span>NEOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الاستشاري</span>Consolidated Consultant Group
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الموقع</span>Sharma
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">تاريخ الإنجاز</span>2024
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/2025/11/bec-arabia-hampton-by-hilton-i-ii.jpeg" alt="هامتون باي هيلتون" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">التفاصيل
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
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="قطاع المشروع" loading="lazy">
                                            </div>
                                            <h3>أوتوجراف كوليكشن من ماريوت</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">العميل</span>NEOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الاستشاري</span>AECOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الموقع</span>NEOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">تاريخ الإنجاز</span>2024
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/2025/11/bec-arabia-oraya-an-autograph-collection-hotel.jpg" alt="أوتوجراف كوليكشن من ماريوت" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">التفاصيل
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
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="قطاع المشروع" loading="lazy">
                                            </div>
                                            <h3>مجمع وادي الهدا السكني</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">العميل</span>Wadi Hanifa Real Estate Development
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الاستشاري</span>Saudi Consult
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الموقع</span>Riyadh
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">تاريخ الإنجاز</span>2024
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/2025/07/bec-arabia-wadi-al-hada-residential-compound.jpg" alt="مجمع وادي الهدا السكني" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">التفاصيل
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
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="قطاع المشروع" loading="lazy">
                                            </div>
                                            <h3>نادي الجولف</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">العميل</span>NEOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الاستشاري</span>AECOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الموقع</span>NEOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">تاريخ الإنجاز</span>2024
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/2025/07/bec-arabia-sindalah-golf-club.jpg" alt="نادي الجولف" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">التفاصيل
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
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="قطاع المشروع" loading="lazy">
                                            </div>
                                            <h3>نادي شاطئ</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">العميل</span>NEOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الاستشاري</span>AECOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الموقع</span>NEOM
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">تاريخ الإنجاز</span>2024
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/2025/07/bec-arabia-sindalah-beach-club.jpg" alt="نادي شاطئ" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">التفاصيل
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
                        <a class="btn rounded-pill btnbec btnbrd-white bg-white" href="{{ url('/ar/awards') }}">عرض المشاريع المنجزة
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
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="قطاع المشروع" loading="lazy">
                                            </div>
                                            <h3>هيلتون جاردن ان</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">العميل</span>Umm Al Qura For Development &amp; Construction
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الاستشاري</span>DAR Engineering Consultancy
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الموقع</span>Makkah
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/1786977175_hilton-garden-inn-hotel-in-masar.jpg" alt="هيلتون جاردن ان" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">التفاصيل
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
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="قطاع المشروع" loading="lazy">
                                            </div>
                                            <h3>فندق One</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">العميل</span>Diriyah Company
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الاستشاري</span>EGIS
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الموقع</span>Riyadh
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/1785766483_one-hotel-diriyah.png" alt="فندق One" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">التفاصيل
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
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="قطاع المشروع" loading="lazy">
                                            </div>
                                            <h3>مستشفى الموسى التخصصى</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">العميل</span>Al Moosa Health
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الاستشاري</span>EHAF Consulting
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الموقع</span>Al Khobar
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/2026/01/bec-arabia-al-moosa-specialist-hospital.jpg" alt="مستشفى الموسى التخصصى" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">التفاصيل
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
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="قطاع المشروع" loading="lazy">
                                            </div>
                                            <h3>ماريوت لي ميرديان</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">العميل</span>Horizon Orbit Group
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الاستشاري</span>Saudi Architects
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الموقع</span>Riyadh, KSA
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/1785405317_le-meridien.jpg" alt="ماريوت لي ميرديان" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">التفاصيل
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
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="قطاع المشروع" loading="lazy">
                                            </div>
                                            <h3>مستشفى النرجس</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">العميل</span>Care Medical
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الاستشاري</span>Zuhair Fayez Partnership
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الموقع</span>Riyadh, KSA
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/2025/11/bec-arabia-al-narjis-hospital.jpg" alt="مستشفى النرجس" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">التفاصيل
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
                                                <img src="{{ asset('assets/images/icons/pr-i1.svg') }}" alt="قطاع المشروع" loading="lazy">
                                            </div>
                                            <h3>حي الإعلام والابتكار بالدرعية</h3>
                                        </div>
                                        <div class="prj-card__body">
                                            <ul class="prj-card__list">
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">العميل</span>Diriyah Company
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الاستشاري</span>Egis
                                                    </h4>
                                                </li>
                                                <li>
                                                    <h4>
                                                        <span class="text-mutted">الموقع</span>RIYADH, KSA
                                                    </h4>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="prj-card__footer">
                                            <img src="https://www.becarabia.com/source/uploads/2025/11/bec-arabia-diriyah-media-innovation-district.png" alt="حي الإعلام والابتكار بالدرعية" loading="lazy" width="300" height="300">
                                            <div class="prj-card__link">
                                                <a class="btn rounded-pill btnbec btnbrd-white"
                                                    href="javascript:void(0)" onclick="return false;" style="cursor: default;">التفاصيل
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
                        <a class="btn rounded-pill btnbec btnbrd-white bg-white" href="{{ url('/ar/awards') }}">عرض المشاريع الجارية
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
                <h6 class="tplns">الاستدامة</h6>
                <h2 class="sbttl">نحو مستقبل مستدام</h2>
                <div class="ovrhdn istnbbxs my-md-0 my-5 d-block d-md-none" data-cues="slideInDown" data-duration="2000">
                    <figure class="my-0">
                        <img src="{{ asset('assets/images/home/sustainable-tower.jpg') }}"
                            loading="lazy" alt="ممارسات البناء المستدام">
                    </figure>
                </div>
                <p>ابتكار الحلول الإنشائية لخلق عالم أكثر خضرة ونقاء</p>
                <div class="d-block d-md-none">
                    <div class="row ">
                                                <div class="col-md-12 col-6 d-flex align-items-center sstnb" data-cue="slideInLeft" data-interval="-100">
                            <img class="me-4" src="{{ asset('assets/images/icons/gold/sustainable-materials_20230522_5ddf4.svg') }}" alt="المواد المستدامة" width="50" height="50" loading="lazy">
                            <p>المواد المستدامة</p>
                        </div>
                                                <div class="col-md-12 col-6 d-flex align-items-center sstnb" data-cue="slideInLeft" data-interval="-100">
                            <img class="me-4" src="{{ asset('assets/images/icons/gold/smart_20230522_628ba.svg') }}" alt="الحلول الذكية والرقمية" width="50" height="50" loading="lazy">
                            <p>الحلول الذكية والرقمية</p>
                        </div>
                                                <div class="col-md-12 col-6 d-flex align-items-center sstnb" data-cue="slideInLeft" data-interval="-100">
                            <img class="me-4" src="{{ asset('assets/images/icons/gold/reusing_20230522_06071.svg') }}" alt="تعظيم الاستفادة من الموارد" width="50" height="50" loading="lazy">
                            <p>تعظيم الاستفادة من الموارد</p>
                        </div>
                                                <div class="col-md-12 col-6 d-flex align-items-center sstnb" data-cue="slideInLeft" data-interval="-100">
                            <img class="me-4" src="{{ asset('assets/images/icons/gold/carbon_20230522_c0f93.svg') }}" alt="تقليل الانبعاثات الكربونية" width="50" height="50" loading="lazy">
                            <p>تقليل الانبعاثات الكربونية</p>
                        </div>
                                                <div class="col-md-12 col-6 d-flex align-items-center sstnb" data-cue="slideInLeft" data-interval="-100">
                            <img class="me-4" src="{{ asset('assets/images/icons/gold/solar-panel_20230522_621f6.svg') }}" alt="الألواح الشمسية" width="50" height="50" loading="lazy">
                            <p>الألواح الشمسية</p>
                        </div>
                                            </div>
                </div>
                <a class="btn rounded-pill btnbec btnbrd-white mb-md-0 mt-md-0 mt-3 mb-5"
                    href="ar/sustainability">لمزيد من القراءة
                    <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                </a>
                <hr class="grdntlns my-3 my-md-5 d-none d-md-block">
                <div class="d-flex align-items-center justify-content-between sstnbl" data-cues="slideInLeft">
                    <img src="{{ asset('assets/images/icons/eco-commitment.svg') }}"
                        loading="lazy" width="100" height="100" alt="شهادة المباني الخضراء">
                </div>
            </div>
            <!--col-->
            <div class="col-md-4 d-none d-md-block">
                <div class="ovrhdn istnbbxs my-md-0 my-3" data-cues="slideInDown" data-duration="2000">
                    <figure class="my-0">
                        <img src="{{ asset('assets/images/home/sustainable-tower.jpg') }}"
                            loading="lazy" alt="ممارسات البناء المستدام">
                    </figure>
                </div>
            </div>
            <!--col-->
            <div class="col-md-4 mt-md-0 mt-5 d-none d-md-block">
                <div class="row">
                                        <div class="col-md-12 col-6 d-flex align-items-center sstnb" data-cue="slideInLeft" data-interval="-100">
                        <img class="me-4" src="{{ asset('assets/images/icons/gold/sustainable-materials_20230522_5ddf4.svg') }}" alt="المواد المستدامة" width="50" height="50" loading="lazy">
                        <p>المواد المستدامة</p>
                    </div>
                                        <div class="col-md-12 col-6 d-flex align-items-center sstnb" data-cue="slideInLeft" data-interval="-100">
                        <img class="me-4" src="{{ asset('assets/images/icons/gold/smart_20230522_628ba.svg') }}" alt="الحلول الذكية والرقمية" width="50" height="50" loading="lazy">
                        <p>الحلول الذكية والرقمية</p>
                    </div>
                                        <div class="col-md-12 col-6 d-flex align-items-center sstnb" data-cue="slideInLeft" data-interval="-100">
                        <img class="me-4" src="{{ asset('assets/images/icons/gold/reusing_20230522_06071.svg') }}" alt="تعظيم الاستفادة من الموارد" width="50" height="50" loading="lazy">
                        <p>تعظيم الاستفادة من الموارد</p>
                    </div>
                                        <div class="col-md-12 col-6 d-flex align-items-center sstnb" data-cue="slideInLeft" data-interval="-100">
                        <img class="me-4" src="{{ asset('assets/images/icons/gold/carbon_20230522_c0f93.svg') }}" alt="تقليل الانبعاثات الكربونية" width="50" height="50" loading="lazy">
                        <p>تقليل الانبعاثات الكربونية</p>
                    </div>
                                        <div class="col-md-12 col-6 d-flex align-items-center sstnb" data-cue="slideInLeft" data-interval="-100">
                        <img class="me-4" src="{{ asset('assets/images/icons/gold/solar-panel_20230522_621f6.svg') }}" alt="الألواح الشمسية" width="50" height="50" loading="lazy">
                        <p>الألواح الشمسية</p>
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
            <h2 class="sbttl">الأخبار والبيانات الصحفية</h2>
            <p class="sbttl-p">أخبار، فعاليات، مقالات</p>
        </div>

        <div class="nw-blg__div">
            <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                    <button class="nav-link active" id="nav-news-tab" data-bs-toggle="tab"
                        data-bs-target="#nav-news" type="button" role="tab" aria-controls="nav-news"
                        aria-selected="true">أخبار</button>
                    <span class="hr-line">|</span>
                    <button class="nav-link" id="nav-blog-tab" data-bs-toggle="tab" data-bs-target="#nav-blog"
                        type="button" role="tab" aria-controls="nav-blog" aria-selected="false">مقالات</button>
                </div>
            </nav>
            <div class="tab-content" id="nav-tabContent">
                
                <div class="tab-pane fade show active" id="nav-news" role="tabpanel" aria-labelledby="nav-news-tab">
                    <div class="splide media-slider" id="main-slider" dir="ltr">
                        <div class="splide__track">
                            <ul class="splide__list">
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="https://www.becarabia.com/source/uploads/1785419230_sindalah-golf-club-wins-luxury-property-of-the-year-at-the-2025-construction-week-awards.jfif" loading="lazy" width="300" height="154" alt="نادي سندالة للجولف يفوز بجائزة أفضل عقار فاخر في Construction Week Awards 2025">
                                        <div class="media-slider__content">
                                            <h3>نادي سندالة للجولف يفوز بجائزة أفضل عقار فاخر في Construction Week Awards 2025</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/ar/award/sindalah-golf-club-luxury-property-of-the-year-2025') }}">اقرأ المزيد
                                                <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="{{ asset('assets/images/home/media-school.jpg') }}" loading="lazy" width="300" height="154" alt="مشروع مدارس Wave II يفوز بجائزة أفضل مشروع تعليمي في Saudi Building &amp; Infrastructure Awards 2025">
                                        <div class="media-slider__content">
                                            <h3>مشروع مدارس Wave II يفوز بجائزة أفضل مشروع تعليمي في Saudi Building &amp; Infrastructure Awards 2025</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/ar/award/wave-ii-schools-best-educational-project-2025') }}">اقرأ المزيد
                                                <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="{{ asset('assets/images/home/media-hospital.jpg') }}" loading="lazy" width="300" height="154" alt="مركز ثربة الطبي يفوز بجائزة أفضل مشروع مستشفى في Saudi Building &amp; Infrastructure Awards 2025">
                                        <div class="media-slider__content">
                                            <h3>مركز ثربة الطبي يفوز بجائزة أفضل مشروع مستشفى في Saudi Building &amp; Infrastructure Awards 2025</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/ar/award/tharba-medical-center-best-hospital-project-2025') }}">اقرأ المزيد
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
                                    <img src="https://www.becarabia.com/source/uploads/1785419230_sindalah-golf-club-wins-luxury-property-of-the-year-at-the-2025-construction-week-awards.jfif" loading="lazy" alt="نادي سندالة للجولف يفوز بجائزة أفضل عقار فاخر في Construction Week Awards 2025">
                                    <div class="thumb-title">
                                        <h3>نادي سندالة للجولف يفوز بجائزة أفضل عقار فاخر في Construction Week Awards 2025</h3>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <img src="{{ asset('assets/images/home/media-school.jpg') }}" loading="lazy" alt="مشروع مدارس Wave II يفوز بجائزة أفضل مشروع تعليمي في Saudi Building &amp; Infrastructure Awards 2025">
                                    <div class="thumb-title">
                                        <h3>مشروع مدارس Wave II يفوز بجائزة أفضل مشروع تعليمي في Saudi Building &amp; Infrastructure Awards 2025</h3>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <img src="{{ asset('assets/images/home/media-hospital.jpg') }}" loading="lazy" alt="مركز ثربة الطبي يفوز بجائزة أفضل مشروع مستشفى في Saudi Building &amp; Infrastructure Awards 2025">
                                    <div class="thumb-title">
                                        <h3>مركز ثربة الطبي يفوز بجائزة أفضل مشروع مستشفى في Saudi Building &amp; Infrastructure Awards 2025</h3>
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
                        <a class="btn rounded-pill btnbec btnbrd-white bg-white" href="{{ url('/ar/awards') }}">عرض جميع الأخبار
                            <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                        </a>
                    </div>
                </div>

                
                <div class="tab-pane fade" id="nav-blog" role="tabpanel" aria-labelledby="nav-blog-tab">
                    <div class="splide media-slider" id="main-slider2" dir="ltr">
                        <div class="splide__track">
                            <ul class="splide__list">
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="{{ asset('assets/images/home/media-award.jpg') }}" loading="lazy" alt="الجودة في قطاع البناء: من الفحص إلى الأداء">
                                        <div class="media-slider__content">
                                            <h3>الجودة في قطاع البناء: من الفحص إلى الأداء</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/ar/blog/construction-quality-inspection-to-performance') }}">اقرأ المزيد
                                                <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="{{ asset('assets/images/home/media-sustainability.jpg') }}" loading="lazy" alt="دور الاستدامة في قطاع البناء الحديث">
                                        <div class="media-slider__content">
                                            <h3>دور الاستدامة في قطاع البناء الحديث</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/ar/blog/sustainable-construction-saudi-arabia') }}">اقرأ المزيد
                                                <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="{{ asset('assets/images/home/media-hospital.jpg') }}" loading="lazy" alt="بارتاسجن للمقاولات العامة تحوّل التوعية بسرطان الثدي إلى خطوة عملية">
                                        <div class="media-slider__content">
                                            <h3>بارتاسجن للمقاولات العامة تحوّل التوعية بسرطان الثدي إلى خطوة عملية</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/ar/blog/bec-arabia-breast-cancer-screening-day') }}">اقرأ المزيد
                                                <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="{{ asset('assets/images/home/media-women-eng.jpg') }}" loading="lazy" alt="اليوم العالمي للمرأة في الهندسة">
                                        <div class="media-slider__content">
                                            <h3>اليوم العالمي للمرأة في الهندسة</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/ar/blog/international-women-in-engineering-day') }}">اقرأ المزيد
                                                <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="{{ asset('assets/images/home/media-safety.jpg') }}" loading="lazy" alt="ما وراء الخوذ والقواعد: الانضباط الحقيقي وراء إنقاذ الأرواح في مواقع البناء">
                                        <div class="media-slider__content">
                                            <h3>ما وراء الخوذ والقواعد: الانضباط الحقيقي وراء إنقاذ الأرواح في مواقع البناء</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/ar/blog/beyond-helmets-rules-the-real-discipline-behind-saving-lives-on-construction-sites') }}">اقرأ المزيد
                                                <div class="icnms"><i class="ti ti-arrow-right"></i></div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <div class="media-slider__bnr">
                                        <img src="{{ asset('assets/images/home/media-safety.jpg') }}" loading="lazy" alt="بارتاسجن للمقاولات العامة تعزز بيئة عمل آمنة في اليوم العالمي للسلامة والصحة في مكان العمل 2025">
                                        <div class="media-slider__content">
                                            <h3>بارتاسجن للمقاولات العامة تعزز بيئة عمل آمنة في اليوم العالمي للسلامة والصحة في مكان العمل 2025</h3>
                                            <a class="btn rounded-pill btnbec btnbrd-white"
                                                href="{{ url('/ar/blog/bec-arabia-honors-world-health-and-safety-day-2025') }}">اقرأ المزيد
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
                                    <img src="{{ asset('assets/images/home/media-award.jpg') }}" loading="lazy" alt="الجودة في قطاع البناء: من الفحص إلى الأداء">
                                    <div class="thumb-title">
                                        <h3>الجودة في قطاع البناء: من الفحص إلى الأداء</h3>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <img src="{{ asset('assets/images/home/media-sustainability.jpg') }}" loading="lazy" alt="دور الاستدامة في قطاع البناء الحديث">
                                    <div class="thumb-title">
                                        <h3>دور الاستدامة في قطاع البناء الحديث</h3>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <img src="{{ asset('assets/images/home/media-hospital.jpg') }}" loading="lazy" alt="بارتاسجن للمقاولات العامة تحوّل التوعية بسرطان الثدي إلى خطوة عملية">
                                    <div class="thumb-title">
                                        <h3>بارتاسجن للمقاولات العامة تحوّل التوعية بسرطان الثدي إلى خطوة عملية</h3>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <img src="{{ asset('assets/images/home/media-women-eng.jpg') }}" loading="lazy" alt="اليوم العالمي للمرأة في الهندسة">
                                    <div class="thumb-title">
                                        <h3>اليوم العالمي للمرأة في الهندسة</h3>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <img src="{{ asset('assets/images/home/media-safety.jpg') }}" loading="lazy" alt="ما وراء الخوذ والقواعد: الانضباط الحقيقي وراء إنقاذ الأرواح في مواقع البناء">
                                    <div class="thumb-title">
                                        <h3>ما وراء الخوذ والقواعد: الانضباط الحقيقي وراء إنقاذ الأرواح في مواقع البناء</h3>
                                    </div>
                                </li>
                                                                <li class="splide__slide">
                                    <img src="{{ asset('assets/images/home/media-safety.jpg') }}" loading="lazy" alt="بارتاسجن للمقاولات العامة تعزز بيئة عمل آمنة في اليوم العالمي للسلامة والصحة في مكان العمل 2025">
                                    <div class="thumb-title">
                                        <h3>بارتاسجن للمقاولات العامة تعزز بيئة عمل آمنة في اليوم العالمي للسلامة والصحة في مكان العمل 2025</h3>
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
                        <a class="btn rounded-pill btnbec btnbrd-white bg-white" href="{{ url('/ar/blogs') }}">عرض جميع المقالات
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
                <h2 class="sbttl text-center" data-cue="slideInLeft" data-interval="-200">شهادات العملاء</h2>
                <p class="mb-0 font-ds text-center sbttl-p">ماذا يقول عملاؤنا السعداء</p>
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
            <h2 class="sbttl">عملاؤنا</h2>
            <p class="sbttl-p">كيف أصبحنا رواد الصناعة</p>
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


// News and Blog Thumbnail slider start

// news slide
var main = new Splide('#main-slider', {
    type: 'fade',
    direction: 'ltr',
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
    direction: 'rtl',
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
    direction: 'ltr',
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
    direction: 'rtl',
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

main2.sync(thumbnails2);
main2.mount();
thumbnails2.mount();

// blog slide end
// News and Blog Thumbnail slider end
</script>
@endsection
