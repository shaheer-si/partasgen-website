@php
    $isAr = $isAr ?? (request()->is('ar') || request()->is('ar/*'));
    $prefix = $isAr ? '/ar' : '';
    $pageTitle = $isAr ? 'الأقسام والشركات التابعة | بارتاسجن للمقاولات العامة' : 'Our Divisions | PARTASGEN Contracting Saudi Arabia';
@endphp
@extends('layouts.inner')

@section('title', $pageTitle)
@section('body_class', 'in-body')

@section('content')
<section class="wrapper banner-sc">
    <figure class="imgLiquid d-none d-md-block">
        <img src="{{ asset('assets/images/divisions/divisions-hero.jpg') }}" alt="{{ $isAr ? 'خدمات المقاولات والنقل' : 'Our Contracting and Transportation Services' }}">
    </figure>
    <figure class="imgLiquid d-block d-md-none">
        <img src="{{ asset('assets/images/divisions/divisions-hero.jpg') }}" alt="{{ $isAr ? 'خدمات المقاولات والنقل' : 'Our Contracting and Transportation Services' }}">
    </figure>

    <div class="container pt-md-21 pb-md-14 pt-16 pb-10">
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="mnttls text-white d-flex flex-wrap">
                    <div class="ovrhdn">
                        <h1 class="mnttls text-white" data-cue="slideInDown" data-group="bnr">
                            {{ $isAr ? 'خدمات المقاولات والنقل المتكاملة' : 'Our Contracting and Transportation Services' }}
                        </h1>
                    </div>
                </div>
                <div class="ovrhdn">
                    <p class="mb-3 mb-md-0" data-cue="slideInDown" data-group="bnr">
                        {{ $isAr ? 'نهدف إلى تحقيق التميز في كل خطوة' : 'Aiming For Excellence At Every Step' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="wrapper">
    <div class="container py-lg-14 py-10">
        <div class="row d-flex align-items-center gx-lg-12 gy-lg-12">
            <div class="col-md-6 order-md-2" data-cues="slideInLeft" data-interval="-200">
                <h2 class="sbttl dshelm">{!! $isAr ? 'الشركات<br>التابعة لنا' : 'Our<br>Subsidiaries' !!}</h2>
                <div class="ovrhdn rounded-4 d-block d-md-none mb-2">
                    <img src="{{ asset('assets/images/divisions/divisions-overview.jpg') }}" class="img-fluid w-100" alt="{{ $isAr ? 'خدمات المقاولات والنقل' : 'Contracting and Transportation Divisions' }}" loading="lazy">
                </div>
                @if($isAr)
                    <p>تعمل <a href="{{ url('/ar') }}" style="color:#9a7b32;">شركة بارتاسجن للمقاولات العامة</a> عبر قطاعين رئيسيين متكاملين لخدمة المشاريع الكبرى في المملكة العربية السعودية: قطاع المقاولات والقوى العاملة، وقطاع النقل الثقيل والنقل الفاخر، لتوفير تنفيذ إنشائي منضبط ولوجستيات ميدانية وتنقلات تنفيذية بمستوى موثوق.</p>
                @else
                    <p>As an integrated contracting organization, <a href="{{ url('/') }}" style="color:#9a7b32;">Partasgen Contracting</a> operates through two specialized core divisions across Saudi Arabia: Contracting &amp; Manpower Solutions and Heavy &amp; Luxury Transportation Services, supporting commercial developments, infrastructure works, and executive mobility.</p>
                @endif
            </div>
            <div class="col-md-6 order-md-1 d-none d-md-block" data-cues="slideInLeft" data-duration="2000">
                <figure class="imgfls ovrhdn rounded-4 imgLiquid">
                    <img src="{{ asset('assets/images/divisions/divisions-overview.jpg') }}" class="img-fluid w-100" alt="{{ $isAr ? 'الشركات التابعة' : 'Our Contracting and Transportation Services' }}" loading="lazy">
                </figure>
            </div>
        </div>
    </div>
</section>

<section class="wrapper bg-gray-grad">
    <div class="container py-lg-14 py-10">
        <div class="row gx-lg-8 gy-lg-8">
            <div class="col-lg-6 col-md-6 mb-4 mb-lg-0" data-cues="slideInLeft">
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
                        <h2 class="text-uppercase logo-text dgb mb-md-0">
                            {{ $isAr ? 'المقاولات العامة' : 'Contracting' }}
                        </h2>
                        <span class="more-btn"><i class="ti {{ $isAr ? 'ti-arrow-left' : 'ti-arrow-right' }}"></i></span>
                    </div>
                    <hr class="mt-5 mb-0 black op-35 d-none d-lg-block">
                </a>
            </div>

            <div class="col-lg-6 col-md-6 mb-4 mb-lg-0" data-cues="slideInLeft">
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
                        <h2 class="text-uppercase logo-text dgb mb-md-0">
                            {{ $isAr ? 'خدمات النقل الثقيل والفاخر' : 'Heavy & Luxury Transportation' }}
                        </h2>
                        <span class="more-btn"><i class="ti {{ $isAr ? 'ti-arrow-left' : 'ti-arrow-right' }}"></i></span>
                    </div>
                    <hr class="mt-5 mb-0 black op-35 d-none d-lg-block">
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
