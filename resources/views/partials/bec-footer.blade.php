@php
    $isAr = request()->is('ar') || request()->is('ar/*');
    $prefix = $isAr ? '/ar' : '';
@endphp
<footer class="mnftr pt-10 pt-md-12">
    <div class="container pt-md-5 pb-md-3 pb-2 mb-3">
        <div class="row">
            <div class="col-lg-12 mb-3" data-cues="slideInLeft">
                <div class="pg-footer-lockup">
                    <img class="fftr-lg" src="{{ asset('assets/images/logo-original.png') }}" alt="{{ $isAr ? 'شركة بارتاس للمقاولات العامة' : 'Partas General Contracting Co.' }}" style="height: 74px; width: auto;" loading="lazy">
                    <span class="pg-brand-text pg-brand-text--footer" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
                        <span class="pg-brand-main">{{ $isAr ? 'بارتاس' : 'PARTAS' }}</span>
                        <span class="pg-brand-sub">{{ $isAr ? 'للمقاولات العامة' : 'GENERAL CONTRACTING CO.' }}</span>
                    </span>
                </div>
            </div>
        </div>
        <div class="row d-flex align-items-start">
            <div class="col-lg-4 order-lg-3 mb-md-0 mb-3">
                <ul class="list-unstyled mb-0 row row-cols-2 row-cols-md-2 ftrlnks mb-0 mt-3 mt-md-0" data-cues="slideInLeft">
                    <li class="col"><a href="{{ url($prefix . '/projects-main') }}">{{ $isAr ? 'المشاريع' : 'Projects' }}</a></li>
                    <li class="col"><a href="{{ url($prefix . '/how-we-work') }}">{{ $isAr ? 'نظام إدارة متكامل' : 'How We Work' }}</a></li>
                    <li class="col"><a href="{{ url($prefix . '/divisions') }}">{{ $isAr ? 'الأقسام' : 'Divisions' }}</a></li>
                    <li class="col"><a href="{{ url($prefix . '/awards') }}">{{ $isAr ? 'الجوائز' : 'Awards' }}</a></li>
                    <li class="col"><a href="{{ url($prefix . '/about-us') }}">{{ $isAr ? 'نبذة عن الشركة' : 'Company Overview' }}</a></li>
                    <li class="col"><a href="{{ url($prefix . '/clients') }}">{{ $isAr ? 'العملاء' : 'Clients' }}</a></li>
                    <li class="col"><a href="{{ url($prefix . '/sustainability') }}">{{ $isAr ? 'الاستدامة' : 'Sustainability' }}</a></li>
                    <li class="col"><a href="{{ url($prefix . '/careers') }}">{{ $isAr ? 'الوظائف' : 'Careers' }}</a></li>
                    <li class="col"><a href="{{ url($prefix . '/faq') }}">{{ $isAr ? 'الأسئلة الشائعة' : 'FAQ' }}</a></li>
                    <li class="col"><a href="{{ url($prefix . '/privacy-policy') }}">{{ $isAr ? 'سياسة الخصوصية' : 'Privacy Policy' }}</a></li>
                </ul>
            </div>
            <div class="col-lg-8">
                <div class="row d-flex align-items-start justify-content-between" data-cues="slideInLeft">
                    <div class="col-lg-4 order-lg-2 mb-md-0 mb-2 mt-lg-0 mt-2 text-left" id="dwnld-vendr">
                        <div class="text-lg-center">
                            <a class="btn rounded-pill dwnldsc mb-2 mb-lg-4 me-2 me-lg-0" href="{{ url($prefix . '/vendors-registration') }}">
                                <img src="/assets/images/icons/gold/portal-icon.svg" alt="Vendor Portal" width="50" height="50" loading="lazy" style="height:auto;"> {{ $isAr ? 'تسجيل الموردين' : 'Vendor Portal' }}
                            </a>
                            <a href="javascript:void(0);"
                               class="btn rounded-pill dwnldsc mb-2 mb-lg-0"
                               data-brochure-download="1"
                               onclick="openLeadModal()">
                                <img src="/assets/images/icons/gold/download.svg" alt="Download Brochure" width="50" height="50" loading="lazy" style="height:auto;">
                                {{ $isAr ? 'حمل البروشور' : 'Download Brochure' }}
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 thkjs">
                        <div class="mnflsxs">
                            <p class="fnt-ft ">{{ $isAr ? 'الرياض' : 'RIYADH' }}</p>
                            <div class="lctnsx">
                                @if($isAr)
                                    <p class="mb-2" style="color:black">مبنى رقم 3738، شارع سلطانة<br />حي سلطانة، الرياض 12772<br />الرقم الفرعي 7401 | العنوان المختصر: RBSB3738<br />المملكة العربية السعودية</p>
                                @else
                                    <p class="mb-2" style="color:black">Building No. 3738, Sultana Street<br />Sultanah Dist., Riyadh 12772<br />Secondary No. 7401 | Short Address: RBSB3738<br />Kingdom of Saudi Arabia</p>
                                @endif
                                <div><div class="d-flex align-items-center icnmxs mb-1"><p class="mb-0" dir="ltr" style="color:black">+966 53 910 8642</p></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center justify-content-between mt-4 mt-lg-10 pt-md-5 pt-4 ftrbtms flex-wrap gap-2" data-cues="slideInLeft">
            <nav class="nav social sclftrs mb-0 text-md-end d-flex gap-2">
                <a target="_blank" rel="noopener" href="https://www.linkedin.com/company/bec-arabia/"><i class="ti ti-linkedin"></i></a>
                <a target="_blank" rel="noopener" href="https://x.com/BEC_Arabia"><i class="fa-brands fa-x-twitter"></i></a>
                <a target="_blank" href="https://youtube.com/@bec_arabia"><i class="uil uil-youtube text-white"></i></a>
            </nav>
            <p class="mb-0 text-md-start text-white">
                {{ $isAr ? '© 2026 شركة بارتاسجن للمقاولات العامة. جميع الحقوق محفوظة.' : '©2026 Partasgen Contracting. All rights reserved.' }}
            </p>
        </div>
    </div>
</footer>
<div class="progress-wrap">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <circle cx="50" cy="50" r="49" fill="white" />
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
    </svg>
</div>
<div class="whatspos">
    <div class="whatsapp-links">
        <a href="https://api.whatsapp.com/send?phone=966556377231" target="_blank">{{ $isAr ? 'المقاولات' : 'Contracting' }}</a>
        <br />
        <a href="https://api.whatsapp.com/send?phone=966539108642" target="_blank">{{ $isAr ? 'النقل والمواصلات' : 'Transportation' }}</a>
    </div>
    <a class="" data-whatsapp-toggle>
        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 1219.547 1225.016" id="whatsapp">
            <path fill="#E0E0E0" d="M1041.858 178.02C927.206 63.289 774.753.07 612.325 0 277.617 0 5.232 272.298 5.098 606.991c-.039 106.986 27.915 211.42 81.048 303.476L0 1225.016l321.898-84.406c88.689 48.368 188.547 73.855 290.166 73.896h.258.003c334.654 0 607.08-272.346 607.222-607.023.056-162.208-63.052-314.724-177.689-429.463z"></path>
            <linearGradient id="a" x1="609.77" x2="609.77" y1="1190.114" y2="21.084" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#20b038"></stop><stop offset="1" stop-color="#60d66a"></stop></linearGradient>
            <path fill="url(#a)" d="M27.875 1190.114l82.211-300.18c-50.719-87.852-77.391-187.523-77.359-289.602.133-319.398 260.078-579.25 579.469-579.25 155.016.07 300.508 60.398 409.898 169.891 109.414 109.492 169.633 255.031 169.57 409.812-.133 319.406-260.094 579.281-579.445 579.281h-.258c-96.977-.031-192.266-24.375-276.898-70.5l-307.188 80.548z"></path>
            <path fill="#FFF" fill-rule="evenodd" d="M462.273 349.294c-11.234-24.977-23.062-25.477-33.75-25.914-8.742-.375-18.75-.352-28.742-.352-10 0-26.25 3.758-39.992 18.766-13.75 15.008-52.5 51.289-52.5 125.078 0 73.797 53.75 145.102 61.242 155.117 7.5 10 103.758 166.266 256.203 226.383 126.695 49.961 152.477 40.023 179.977 37.523s88.734-36.273 101.234-71.297c12.5-35.016 12.5-65.031 8.75-71.305-3.75-6.25-13.75-10-28.75-17.5s-88.734-43.789-102.484-48.789-23.75-7.5-33.75 7.516c-10 15-38.727 48.773-47.477 58.773-8.75 10.023-17.5 11.273-32.5 3.773-15-7.523-63.305-23.344-120.609-74.438-44.586-39.75-74.688-88.844-83.438-103.859-8.75-15-.938-23.125 6.586-30.602 6.734-6.719 15-17.508 22.5-26.266 7.484-8.758 9.984-15.008 14.984-25.008 5-10.016 2.5-18.773-1.25-26.273s-32.898-81.67-46.234-111.326z" clip-rule="evenodd"></path>
        </svg>
    </a>
</div>
<script>
(function() {
    var links = document.querySelector('.whatsapp-links');
    var toggle = document.querySelector('[data-whatsapp-toggle]');
    if (toggle && links) {
        toggle.addEventListener('click', function() {
            if (links.classList.contains('active')) {
                links.classList.remove('active');
                links.style.height = '0';
            } else {
                links.classList.add('active');
                links.style.height = links.scrollHeight + 'px';
            }
        });
    }
})();
</script>
<div id="leadModal">
    <div class="lead-modal-card">
        <button type="button" class="lead-modal-close" data-close-lead-modal>&times;</button>
        <div id="leadFormContainer">
            <div class="lead-modal-icon"><i class="uil uil-file-download-alt"></i></div>
            <h3>{{ $isAr ? 'حمل البروشور' : 'Download Brochure' }}</h3>
            <p class="lead-modal-subtitle">{{ $isAr ? 'يرجى إدخال بياناتك للوصول إلى ملف الشركة.' : 'Please enter your details to access the download.' }}</p>
            <form id="leadForm">
                <div class="lead-input-group">
                    <input type="text" name="name" id="leadName" placeholder="{{ $isAr ? 'الاسم الكامل' : 'Full Name' }}" required minlength="2" class="lead-input">
                    <div class="lead-field-error" id="leadNameError"></div>
                </div>
                <div class="lead-input-group">
                    <input type="email" name="email" id="leadEmail" placeholder="{{ $isAr ? 'البريد الإلكتروني للعمل' : 'Work Email' }}" required class="lead-input">
                    <div class="lead-field-error" id="leadEmailError"></div>
                </div>
                <p id="leadMsg"></p>
                <div class="lead-btn-row">
                    <button type="submit" class="lead-btn-submit" id="leadSubmitBtn">{{ $isAr ? 'تحميل' : 'Download' }}</button>
                    <button type="button" class="lead-btn-cancel" data-close-lead-modal>{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
function openLeadModal() { document.getElementById('leadModal').classList.add('active'); document.getElementById('leadName').focus(); }
function closeLeadModal() { document.getElementById('leadModal').classList.remove('active'); document.getElementById('leadForm').reset(); document.getElementById('leadMsg').style.display = 'none'; }
document.querySelectorAll('[data-close-lead-modal]').forEach(btn => btn.addEventListener('click', closeLeadModal));
document.getElementById('leadModal').addEventListener('click', function(e) { if (e.target === this) closeLeadModal(); });
document.getElementById('leadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this, btn = document.getElementById('leadSubmitBtn'), msgEl = document.getElementById('leadMsg');
    btn.disabled = true; btn.textContent = '...';
    setTimeout(() => {
        document.getElementById('leadFormContainer').innerHTML = `<div style="text-align:center; padding: 1.5rem 0;"><i class="ti-check" style="font-size: 2rem; background: linear-gradient(135deg, #c7a659, #967830); color: white; width: 60px; height: 60px; line-height: 60px; border-radius: 50%; display: inline-block; margin-bottom: 1rem;"></i><h3 style="font-size: 1.3rem; margin-bottom: .5rem; color: #1a1a1a;">{{ $isAr ? 'شكراً لك!' : 'Thank You!' }}</h3><p style="color: #555; font-size: .9rem;">{{ $isAr ? 'تم استلام طلبك بنجاح.' : 'Your request has been recorded.' }}</p></div>`;
        setTimeout(() => location.reload(), 2200);
    }, 400);
});
</script>
<style>
#leadModal { display: none; position: fixed; inset: 0; z-index: 99999; background: rgba(0, 0, 0, .55); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 1rem; }
#leadModal.active { display: flex; }
.lead-modal-card { background: #fff; border-radius: 16px; max-width: 440px; width: 100%; padding: 2.2rem 2rem 1.8rem; position: relative; box-shadow: 0 24px 64px rgba(0, 0, 0, .25); text-align: center; }
.lead-modal-close { position: absolute; top: 14px; right: 16px; background: none; border: none; font-size: 1.6rem; color: #aaa; cursor: pointer; line-height: 1; }
.lead-modal-icon { width: 56px; height: 56px; border-radius: 50%; background: linear-gradient(135deg, #9a7b32, #c7a659); color: #fff; font-size: 1.5rem; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem; }
.lead-modal-card h3 { font-size: 1.25rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0.35rem; }
.lead-modal-subtitle { color: #666; font-size: 0.88rem; margin-bottom: 1.4rem; }
.lead-input-group { margin-bottom: 1rem; text-align: inherit; }
.lead-input { width: 100%; padding: 10px 4px; border: none; border-bottom: 1.5px solid #ddd; font-size: 0.95rem; outline: none; background: transparent; color: #1a1a1a; }
.lead-input:focus { border-bottom-color: #9a7b32; }
.lead-btn-row { display: flex; gap: 0.75rem; justify-content: center; margin-top: 1.4rem; }
.lead-btn-submit { background: linear-gradient(135deg, #9a7b32, #c7a659); color: #fff; border: none; border-radius: 50px; padding: 10px 32px; font-size: 0.95rem; font-weight: 600; cursor: pointer; }
.lead-btn-cancel { background: #f1f3f6; color: #555; border: none; border-radius: 50px; padding: 10px 28px; font-size: 0.95rem; cursor: pointer; }
</style>
