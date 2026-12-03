@extends('layouts.inner')

@php
    $isAr = request()->is('ar') || request()->is('ar/*');
    $prefix = $isAr ? '/ar' : '';

    $profiles = [
        [
            'key' => 'manpower',
            'tab' => $isAr ? 'ملف القوى العاملة' : 'MANPOWER PROFILE',
            'title' => $isAr ? 'ملف القوى العاملة' : 'Manpower Profile',
            'pages' => 6,
            'imgBase' => asset('assets/images/profiles/manpower'),
            'pdf' => asset('assets/documents/profiles/partasgen-manpower-profile.pdf'),
            'download' => 'Partasgen-Manpower-Profile.pdf',
        ],
        [
            'key' => 'transportation',
            'tab' => $isAr ? 'ملف النقل' : 'TRANSPORTATION PROFILE',
            'title' => $isAr ? 'ملف النقل والخدمات اللوجستية' : 'Transportation Profile',
            'pages' => 9,
            'imgBase' => asset('assets/images/profiles/transportation'),
            'pdf' => asset('assets/documents/profiles/partasgen-transportation-profile.pdf'),
            'download' => 'Partasgen-Transportation-Profile.pdf',
        ],
        [
            'key' => 'luxury',
            'tab' => $isAr ? 'ملف النقل الفاخر' : 'LUXURY TRANSPORT PROFILE',
            'title' => $isAr ? 'ملف النقل الفاخر' : 'Luxury Transport Profile',
            'pages' => 8,
            'imgBase' => asset('assets/images/profiles/luxury'),
            'pdf' => asset('assets/documents/profiles/partasgen-luxury-transport-profile.pdf'),
            'download' => 'Partasgen-Luxury-Transport-Profile.pdf',
        ],
    ];
@endphp

@section('title', $isAr ? 'ملف الشركة | شركة بارتاسجن للمقاولات العامة' : 'Company Profile | PARTASGEN Contracting Saudi Arabia')
@section('body_class', 'in-body')

@section('styles')
<style>
    /* Native Site Tabs Alignment */
    .pg-prof-navwrap .nav-tabs {
        border-bottom: 1px solid #e4dfd2;
        margin-bottom: 1.5rem;
        gap: 6px;
        align-items: center;
    }
    .pg-prof-navwrap .nav-tabs .nav-link {
        border: none;
        background: transparent;
        color: #555e6d;
        font-weight: 700;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
        padding: 10px 14px;
        border-bottom: 2px solid transparent;
    }
    .pg-prof-navwrap .nav-tabs .nav-link.active,
    .pg-prof-navwrap .nav-tabs .nav-link:hover {
        color: #9a7b32;
        border-bottom-color: #9a7b32;
        background: transparent;
    }
    .pg-prof-navwrap .hr-line {
        color: #cfc8b8;
        user-select: none;
    }

    /* Native Image Frame */
    .pg-prof-box {
        background: #ffffff;
        border: 1px solid #e6e2d8;
        border-radius: 6px;
        overflow: hidden;
    }
    .pg-prof-topbar {
        padding: 12px 18px;
        background: #ffffff;
        border-bottom: 1px solid #eeeae0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .pg-prof-title {
        font-size: 1rem;
        font-weight: 700;
        color: #1f242c;
        margin: 0;
    }
    .pg-prof-tools {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .pg-prof-icon-btn {
        width: 30px;
        height: 30px;
        border-radius: 4px;
        border: 1px solid #e0dacb;
        background: #faf8f3;
        color: #9a7b32;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .pg-prof-icon-btn:hover {
        background: #9a7b32;
        color: #ffffff;
        border-color: #9a7b32;
    }
    .pg-prof-stage {
        position: relative;
        background: #f8f7f3;
        padding: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .pg-prof-stage img {
        max-width: 100%;
        max-height: 680px;
        width: auto;
        height: auto;
        background: #ffffff;
        cursor: zoom-in;
        display: block;
    }
    .pg-prof-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 36px;
        height: 36px;
        border-radius: 4px;
        border: 1px solid #e0dacb;
        background: rgba(255, 255, 255, 0.94);
        color: #1f242c;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        z-index: 2;
    }
    .pg-prof-nav:hover {
        background: #9a7b32;
        color: #ffffff;
        border-color: #9a7b32;
    }
    .pg-prof-nav.prev { left: 12px; }
    .pg-prof-nav.next { right: 12px; }

    .pg-prof-bottom {
        padding: 10px 18px;
        background: #ffffff;
        border-top: 1px solid #eeeae0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }
    .pg-prof-thumbs {
        display: flex;
        align-items: center;
        gap: 6px;
        overflow-x: auto;
        padding: 2px 0;
        max-width: 100%;
    }
    .pg-prof-thumb {
        width: 52px;
        height: 36px;
        border-radius: 3px;
        border: 2px solid transparent;
        overflow: hidden;
        padding: 0;
        background: #f4f1ea;
        cursor: pointer;
        flex-shrink: 0;
        opacity: 0.65;
    }
    .pg-prof-thumb.active,
    .pg-prof-thumb:hover {
        opacity: 1;
        border-color: #9a7b32;
    }
    .pg-prof-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .pg-prof-counter {
        font-size: 0.82rem;
        font-weight: 700;
        color: #9a7b32;
        white-space: nowrap;
    }

    /* Fullscreen Lightbox */
    .pg-lightbox {
        position: fixed;
        inset: 0;
        z-index: 99999;
        background: rgba(15, 18, 24, 0.92);
        display: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .pg-lightbox.active {
        display: flex;
    }
    .pg-lightbox-bar {
        width: 100%;
        max-width: 1160px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        color: #ffffff;
        padding: 6px 4px 12px;
    }
    .pg-lightbox-btn {
        width: 34px;
        height: 34px;
        border-radius: 4px;
        border: 1px solid rgba(255, 255, 255, 0.24);
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        text-decoration: none;
        font-size: 0.85rem;
    }
    .pg-lightbox-btn:hover {
        background: #9a7b32;
        border-color: #9a7b32;
        color: #ffffff;
    }
    .pg-lightbox-stage {
        max-width: 1160px;
        max-height: calc(100vh - 96px);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .pg-lightbox-stage img {
        max-width: 100%;
        max-height: calc(100vh - 100px);
        background: #ffffff;
    }

    @media (max-width: 767.98px) {
        .pg-prof-navwrap .nav-tabs .nav-link {
            font-size: 0.78rem;
            padding: 8px 8px;
        }
        .pg-prof-navwrap .hr-line {
            display: none;
        }
        .pg-prof-stage {
            padding: 8px;
        }
        .pg-prof-stage img {
            max-height: none;
        }
        .pg-prof-nav {
            width: 30px;
            height: 30px;
            font-size: 0.75rem;
        }
        .pg-prof-nav.prev { left: 6px; }
        .pg-prof-nav.next { right: 6px; }
    }
</style>
@endsection

@section('content')
<section class="wrapper banner-sc">
    <figure class="imgLiquid">
        <img src="{{ asset('assets/images/company-profile-hero.jpg') }}" alt="Partasgen Contracting Company Profile" width="1920" height="720" fetchpriority="high">
    </figure>
    <div class="container pt-md-21 pb-md-14 pt-16 pb-10">
        <div class="row align-items-center">
            <div class="col-md-12">
                <h1 class="mnttls text-white d-flex flex-wrap">
                    <div class="ovrhdn">
                        <div data-cue="slideInDown" data-group="bnr">
                            {{ $isAr ? 'ملف الشركة' : 'Company Profile' }}
                        </div>
                    </div>
                </h1>
                <div class="ovrhdn">
                    <p class="mb-3 mb-md-0" data-cue="slideInDown" data-group="bnr">
                        {{ $isAr ? 'شركة بارتاس جين للمقاولات العامة ,  حي سلطانة، الرياض' : 'Partas Gen Contracting Company ,  Sultanah Dist., Riyadh, KSA' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="wrapper">
    <div class="container py-lg-14 py-10">
        <div class="row gx-lg-12 gy-8 align-items-center">
            <div class="col-lg-7" data-cues="slideInLeft">
                <h2 class="sbttl dshelm mb-4" style="color: #9a7b32;">
                    {{ $isAr ? 'نبذة عن الشركة' : 'Corporate Overview' }}
                </h2>
                <p>
                    @if($isAr)
                        <strong>شركة بارتاس جين للمقاولات العامة</strong> هي شركة سعودية متخصصة في المقاولات العامة، وتوريد القوى العاملة الفنية، والنقل الثقيل والفاخر، ومقرها الرئيسي في الرياض (حي سلطانة، مبنى رقم 3738، الرمز البريدي 12772).
                    @else
                        <strong>Partas Gen Contracting Company</strong> (CR No. 7054384305) is a Saudi-based multidisciplinary contracting, certified manpower, and integrated transportation company headquartered in Sultanah District, Riyadh. We partner with public and private sector clients across the Kingdom to deliver turnkey civil construction, MEP systems, skilled workforce solutions, heavy freight logistics, and executive luxury transport.
                    @endif
                </p>
                <p class="mb-5">
                    @if($isAr)
                        انطلاقاً من رؤية السعودية 2030، نجمع بين الدقة الهندسية، والكوادر المؤهلة، وأسطول النقل الحديث والمرخص من الهيئة العامة للنقل (نقل) لتنفيذ المشاريع بأعلى معايير الجودة والسلامة.
                    @else
                        Guided by Saudi Vision 2030, our organization combines engineering precision, a vetted technical workforce, and a TGA-licensed heavy & executive transport fleet to execute complex operations safely, sustainably, and on schedule.
                    @endif
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#profile-viewer" class="btn rounded-pill text-white" style="background: #9a7b32; padding: 12px 28px; font-weight: 600;">
                        {{ $isAr ? 'استعراض الملفات التعريفية' : 'View Company Profiles' }}
                    </a>
                    <a href="{{ url($prefix . '/licenses') }}" class="btn rounded-pill" style="border: 1.5px solid #9a7b32; color: #9a7b32; padding: 12px 28px; font-weight: 600;">
                        {{ $isAr ? 'التراخيص والشهادات الرسمية' : 'Official Licenses' }}
                    </a>
                </div>
            </div>
            <div class="col-lg-5" data-cues="slideInRight">
                <figure class="imgfls ovrhdn rounded-4">
                    <img src="{{ asset('assets/images/company-profile-overview.jpg') }}"
                         alt="Partas Gen Contracting Company Operations in Saudi Arabia"
                         width="900"
                         height="650"
                         class="img-fluid w-100"
                         style="object-fit: cover; border-radius: 12px;"
                         loading="lazy">
                </figure>
            </div>
        </div>
    </div>
</section>

<!-- Company Profiles Section (Main-Page Style Tabs + Native Image Pages) -->
<section class="wrapper bg-light" id="profile-viewer">
    <div class="container py-lg-14 py-10 pg-prof-navwrap">
        <h2 class="sbttl dshelm mb-5" style="color: #9a7b32;">
            {{ $isAr ? 'الملفات التعريفية للشركة' : 'Company Profiles' }}
        </h2>

        <ul class="nav nav-tabs" role="tablist">
            @foreach($profiles as $idx => $prof)
                @if($idx > 0)
                    <li class="hr-line">|</li>
                @endif
                <li class="nav-item" role="presentation">
                    <button type="button"
                            class="nav-link {{ $idx === 0 ? 'active' : '' }}"
                            data-prof-index="{{ $idx }}"
                            role="tab">
                        {{ $prof['tab'] }}
                    </button>
                </li>
            @endforeach
        </ul>

        <div class="pg-prof-box">
            <div class="pg-prof-stage">
                <button type="button" id="pgProfPrev" class="pg-prof-nav prev" aria-label="Previous page">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <img id="pgProfImg"
                     src="{{ $profiles[0]['imgBase'] }}/page-1.jpg"
                     alt="{{ $profiles[0]['title'] }} - Page 1">
                <button type="button" id="pgProfNext" class="pg-prof-nav next" aria-label="Next page">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>

            <div class="pg-prof-bottom">
                <div id="pgProfThumbs" class="pg-prof-thumbs"></div>
                <div id="pgProfCounter" class="pg-prof-counter">1 / {{ $profiles[0]['pages'] }}</div>
            </div>
        </div>
    </div>
</section>

<!-- Fullscreen Lightbox -->
<div id="pgProfLightbox" class="pg-lightbox" role="dialog" aria-modal="true">
    <div class="pg-lightbox-bar">
        <span id="pgProfLbTitle" class="fw-semibold">Company Profile</span>
        <div class="d-flex align-items-center gap-2">
            <a id="pgProfLbDl" href="#" download class="pg-lightbox-btn" title="Download PDF">
                <i class="fa-solid fa-download"></i>
            </a>
            <button type="button" id="pgProfLbClose" class="pg-lightbox-btn" title="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>
    <div class="pg-lightbox-stage">
        <img id="pgProfLbImg" src="" alt="Profile Page Preview">
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const profiles = @json($profiles);
    let activeProf = 0;
    let activePage = 1;

    const tabs = document.querySelectorAll('.pg-prof-navwrap .nav-link');
    const imgEl = document.getElementById('pgProfImg');
    const thumbsEl = document.getElementById('pgProfThumbs');
    const counterEl = document.getElementById('pgProfCounter');
    const prevBtn = document.getElementById('pgProfPrev');
    const nextBtn = document.getElementById('pgProfNext');

    const lb = document.getElementById('pgProfLightbox');
    const lbImg = document.getElementById('pgProfLbImg');
    const lbTitle = document.getElementById('pgProfLbTitle');
    const lbDl = document.getElementById('pgProfLbDl');
    const lbClose = document.getElementById('pgProfLbClose');

    function renderProfile() {
        const prof = profiles[activeProf];

        thumbsEl.innerHTML = '';
        for (let i = 1; i <= prof.pages; i++) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'pg-prof-thumb' + (i === activePage ? ' active' : '');
            btn.setAttribute('aria-label', 'Page ' + i);
            const tImg = document.createElement('img');
            tImg.src = prof.imgBase + '/page-' + i + '.jpg';
            tImg.alt = prof.title + ' ' + i;
            tImg.loading = 'lazy';
            btn.appendChild(tImg);
            btn.addEventListener('click', function () {
                activePage = i;
                updatePageImage();
            });
            thumbsEl.appendChild(btn);
        }
        updatePageImage();
    }

    function updatePageImage() {
        const prof = profiles[activeProf];
        const src = prof.imgBase + '/page-' + activePage + '.jpg';
        imgEl.src = src;
        imgEl.alt = prof.title + ' - ' + activePage;
        counterEl.textContent = activePage + ' / ' + prof.pages;
        thumbsEl.querySelectorAll('.pg-prof-thumb').forEach(function (t, idx) {
            t.classList.toggle('active', idx + 1 === activePage);
        });
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            activeProf = parseInt(this.getAttribute('data-prof-index'), 10);
            activePage = 1;
            renderProfile();
        });
    });

    prevBtn.addEventListener('click', function () {
        const prof = profiles[activeProf];
        activePage = activePage > 1 ? activePage - 1 : prof.pages;
        updatePageImage();
    });

    nextBtn.addEventListener('click', function () {
        const prof = profiles[activeProf];
        activePage = activePage < prof.pages ? activePage + 1 : 1;
        updatePageImage();
    });

    function openLightbox() {
        const prof = profiles[activeProf];
        lbImg.src = imgEl.src;
        lbTitle.textContent = prof.title + ' (' + activePage + ' / ' + prof.pages + ')';
        lbDl.href = prof.pdf;
        lbDl.setAttribute('download', prof.download);
        lb.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        lb.classList.remove('active');
        document.body.style.overflow = '';
    }

    imgEl.addEventListener('click', openLightbox);
    lbClose.addEventListener('click', closeLightbox);
    lb.addEventListener('click', function (e) {
        if (e.target === lb) closeLightbox();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && lb.classList.contains('active')) closeLightbox();
    });

    renderProfile();
});
</script>
@endsection
