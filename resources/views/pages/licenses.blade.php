@extends('layouts.inner')

@php
    $isAr = request()->is('ar') || request()->is('ar/*');
    $licenses = [
        [
            'title' => $isAr ? 'شهادة السجل التجاري' : 'Commercial Registration Certificate',
            'image' => asset('assets/images/licenses/cr-certificate.png'),
            'pdf' => asset('assets/documents/cr-certificate.pdf'),
            'download_name' => 'Partasgen-CR-Certificate.pdf',
        ],
        [
            'title' => $isAr ? 'شهادة اشتراك غرفة الرياض' : 'Chamber of Commerce Membership Certificate',
            'image' => asset('assets/images/licenses/membership-certificate.png'),
            'pdf' => asset('assets/documents/membership-certificate.pdf'),
            'download_name' => 'Partasgen-Membership-Certificate.pdf',
        ],
        [
            'title' => $isAr ? 'إثبات العنوان الوطني' : 'National Address Proof',
            'image' => asset('assets/images/licenses/national-address.jpg'),
            'pdf' => asset('assets/documents/national-address.pdf'),
            'download_name' => 'Partasgen-National-Address.pdf',
        ],
        [
            'title' => $isAr ? 'ترخيص النقل الثقيل للبضائع (نقل)' : 'Heavy Freight Transport License (TGA)',
            'image' => asset('assets/images/licenses/company-license.png'),
            'pdf' => asset('assets/documents/partasgen-company-document.pdf'),
            'download_name' => 'Partasgen-TGA-Transport-License.pdf',
        ],
    ];
@endphp

@section('title', $isAr ? 'التراخيص والشهادات الرسمية | شركة بارتاسجن للمقاولات العامة' : 'Licenses & Registrations | PARTASGEN Contracting Saudi Arabia')
@section('body_class', 'in-body')

@section('styles')
<style>
    .pg-lic-figure {
        margin: 0;
        cursor: zoom-in;
    }
    .pg-lic-figure img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 4px;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.08);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .pg-lic-figure:hover img {
        transform: translateY(-2px);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
    }
    .pg-lic-caption {
        margin-top: 10px;
        font-size: 0.88rem;
        font-weight: 600;
        color: #4a5260;
        text-align: center;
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
        max-width: 1120px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        color: #ffffff;
        padding: 6px 4px 12px;
    }
    .pg-lightbox-title {
        font-size: 0.98rem;
        font-weight: 600;
        margin: 0;
    }
    .pg-lightbox-actions {
        display: flex;
        align-items: center;
        gap: 8px;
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
        transition: background 0.2s ease;
    }
    .pg-lightbox-btn:hover {
        background: #9a7b32;
        border-color: #9a7b32;
        color: #ffffff;
    }
    .pg-lightbox-stage {
        max-width: 1120px;
        max-height: calc(100vh - 96px);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .pg-lightbox-stage img {
        max-width: 100%;
        max-height: calc(100vh - 100px);
        width: auto;
        height: auto;
        background: #ffffff;
    }

    @media (max-width: 767.98px) {
        .pg-lic-caption {
            font-size: 0.82rem;
            margin-top: 8px;
        }
    }
</style>
@endsection

@section('content')
<section class="wrapper banner-sc">
    <figure class="imgLiquid">
        <img src="{{ asset('assets/images/banner-certifications.jpg') }}" alt="Partasgen Official Licenses and Certificates" width="1920" height="720" fetchpriority="high">
    </figure>
    <div class="container pt-md-21 pb-md-14 pt-16 pb-10">
        <div class="row align-items-center">
            <div class="col-md-12">
                <h1 class="mnttls text-white d-flex flex-wrap">
                    <div class="ovrhdn">
                        <div data-cue="slideInDown" data-group="bnr">
                            {{ $isAr ? 'التراخيص والشهادات الرسمية' : 'Licenses & Registrations' }}
                        </div>
                    </div>
                </h1>
                <div class="ovrhdn">
                    <p class="mb-3 mb-md-0" data-cue="slideInDown" data-group="bnr">
                        {{ $isAr ? 'التسجيلات النظامية والشهادات الرسمية في المملكة العربية السعودية' : 'Official Kingdom of Saudi Arabia registrations and compliance certificates' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="wrapper">
    <div class="container py-lg-14 py-10">
        <h2 class="sbttl dshelm mb-8" style="color: #9a7b32;">
            {{ $isAr ? 'الشهادات والتراخيص المعتمدة' : 'Official Company Licenses' }}
        </h2>

        <div class="row gx-lg-8 gy-8 align-items-start">
            @foreach($licenses as $lic)
                <div class="col-12 col-lg-6" data-cues="slideInUp">
                    <figure class="pg-lic-figure js-open-lightbox"
                            data-img="{{ $lic['image'] }}"
                            data-pdf="{{ $lic['pdf'] }}"
                            data-download="{{ $lic['download_name'] }}"
                            data-title="{{ $lic['title'] }}">
                        <img src="{{ $lic['image'] }}"
                             alt="{{ $lic['title'] }}"
                             loading="lazy">
                        <figcaption class="pg-lic-caption">{{ $lic['title'] }}</figcaption>
                    </figure>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Fullscreen Lightbox (with Download button) -->
<div id="pgLicenseLightbox" class="pg-lightbox" role="dialog" aria-modal="true" aria-labelledby="pgLightboxTitle">
    <div class="pg-lightbox-bar">
        <h4 id="pgLightboxTitle" class="pg-lightbox-title">License</h4>
        <div class="pg-lightbox-actions">
            <a id="pgLightboxDownload" href="#" download class="pg-lightbox-btn" title="{{ $isAr ? 'تحميل' : 'Download' }}" aria-label="{{ $isAr ? 'تحميل' : 'Download' }}">
                <i class="fa-solid fa-download"></i>
            </a>
            <button type="button" id="pgLightboxClose" class="pg-lightbox-btn" title="{{ $isAr ? 'إغلاق' : 'Close' }}" aria-label="{{ $isAr ? 'إغلاق' : 'Close' }}">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>
    <div class="pg-lightbox-stage">
        <img id="pgLightboxImg" src="" alt="License Preview">
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const lightbox = document.getElementById('pgLicenseLightbox');
    const imgEl = document.getElementById('pgLightboxImg');
    const titleEl = document.getElementById('pgLightboxTitle');
    const dlEl = document.getElementById('pgLightboxDownload');
    const closeBtn = document.getElementById('pgLightboxClose');

    function openLightbox(imgSrc, pdfSrc, dlName, title) {
        imgEl.src = imgSrc;
        imgEl.alt = title;
        titleEl.textContent = title;
        dlEl.href = pdfSrc;
        dlEl.setAttribute('download', dlName || 'license.pdf');
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.js-open-lightbox').forEach(function (el) {
        el.addEventListener('click', function () {
            openLightbox(
                this.getAttribute('data-img'),
                this.getAttribute('data-pdf'),
                this.getAttribute('data-download'),
                this.getAttribute('data-title')
            );
        });
    });

    closeBtn.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) closeLightbox();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && lightbox.classList.contains('active')) closeLightbox();
    });
});
</script>
@endsection
