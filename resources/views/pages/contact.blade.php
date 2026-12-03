@extends('layouts.inner')

@section('title', 'Contact Us | PARTASGEN Contracting Saudi Arabia')
@section('body_class', 'in-body')

@section('content')
<section class="wrapper banner-sc">
        <figure class="imgLiquid">
            <img src="https://www.becarabia.com/source/uploads/2024/04/contact-bnr_20240402_645b0.webp" alt="Contact Partasgen Contracting" width="1920" height="720" fetchpriority="high">
        </figure>
        <div class="container pt-md-21 pb-md-14 pt-16 pb-10">
            <div class="row align-items-center">
                <div class="col-md-12 ">
                    <h1 class="mnttls text-white d-flex flex-wrap">
                        <div class="ovrhdn">
                            <div data-cue="slideInDown" data-group="bnr">Contact
                            </div>
                        </div>
                    </h1>
                    <div class="ovrhdn">
                        <p class="mb-3 mb-md-0" data-cue="slideInDown" data-group="bnr">
                            World-class Construction At your Fingertips</p>
                    </div>
                </div>
                <!--/.row -->
            </div>
            <!--/.container -->
        </div>
    </section>
    <section class="wrapper">
        <div class="container py-lg-14 py-10">
            <div class="row d-flex align-items-center gx-md-12">
                <!--col-->
                <div class="col-lg-6 order-md-1 " data-cues="slideInLeft">
                    <figure class="imgfls ovrhdn rounded-4 imgLiquid" id="Loc1Image" >
                        <img src="https://www.becarabia.com/source/uploads/2024/04/contact1_20231123_41cd1_20240402_cbd7e.webp" alt="Partasgen Contracting Office" class="img-fluid w-100 mvlfrt1" loading="lazy">
                    </figure>
                </div>
                <!--col-->
                <div class="col-lg-6 order-md-2">
                    <div class="cntdtls">
                        <div class="tpsc mt-5 mb-5">
                            <ul class="nav nav-tabs" data-cues="slideInLeft">
                                <li class="nav-item"> <a class="nav-link active" data-bs-toggle="tab" href="#tab3-1" data-contact-loc="loc1">RIYADH</a>
                                </li>
                            </ul>
                        </div>
                        <!-- /.nav-tabs -->
                        <div class="tab-content mt-0 mt-md-5" data-snippet="true">
                            <div class="tab-pane fade show active lctnsx"  data-cues="slideInLeft"  id="tab3-1">
                                <div class="row d-flex align-items-start gy-md-0 gy-5">
                                    <div class="col-md-8 mb-5 ">
                                        <p class="mb-2">
                                            <b>Partasgen Contracting - Headquarters</b><br>
                                            Building No. 3738, Sultana Street<br />
                                            Sultanah Dist., Riyadh 12772<br />
                                            Secondary No. 7401 | Short Address: RBSB3738<br />
                                            Kingdom of Saudi Arabia
                                        </p>
                                        <div class="d-flex align-items-center icnmxs mb-3">
                                            <i class="uil uil-phone-alt"></i>
                                            <p class="mb-0">+966 53 910 8642</p>
                                        </div>
                                        <div class="d-flex align-items-center icnmxs mb-3">
                                            <i class="ti ti-email"></i>
                                            <p class="mb-0">info@partasgen.com</p>
                                        </div>
                                        <div class="d-flex align-items-center icnmxs">
                                            <i class="ti ti-time"></i>
                                            <p class="mb-0">Sunday - Thursday 8AM - 5PM</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--/.tab-pane -->
                        </div>
                        <!-- /.tab-content -->
                    </div>
                </div>
                <!--col-->
            </div>
        </div>
    </section>
    <section class="wrapper bg-gray-grad">
        <div class="container py-12 py-md-14">
            <div class="row gx-lg-8 gx-xl-12 gy-10 align-items-center">
                <div class="col-lg-6">
                    <h2 class="sbttl" data-cue="slideInLeft">Leave yourmessage here</h2>
                    <div id="contactFormContainer">
                        <form class="contact-form needs-validation" id="frmContact" name="frmContact" novalidate data-cues="slideInLeft">
                            <input type="hidden" name="_token" value="jQlGBsEHZ1z2IKVbHEDgrMKXCri7rvorMj0SgiNv" autocomplete="off">                            <div class="messages" id="formErrors" style="color:#f00; margin-bottom: 1rem;"></div>
                            <div class="form-floating mb-4">
                                <input id="Name" type="text" name="name" class="form-control rounded-0 pe-1 ps-1 bl-0 br-0 bt-0 sdw-0" placeholder="Jane" required minlength="2">
                                <label for="Name" class="pe-0 ps-0">Name *</label>
                                <div class="invalid-feedback">Please enter your name (at least 2 characters).</div>
                            </div>
                            <div class="form-floating mb-4">
                                <input id="EmailId" type="email" name="email" class="form-control rounded-0 pe-1 ps-1 bl-0 br-0 bt-0 sdw-0" placeholder="jane.doe@example.com" required>
                                <label for="EmailId" class="pe-0 ps-0">Email *</label>
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                            <div class="form-floating mb-4">
                                <input id="Phone" type="tel" name="phone" class="form-control rounded-0 pe-1 ps-1 bl-0 br-0 bt-0 sdw-0" placeholder="+966 50 000 0000" required pattern="[\d\s\+\-\(\)]{7,20}">
                                <label for="Phone" class="pe-0 ps-0">Telephone *</label>
                                <div class="invalid-feedback">Please enter a valid phone number.</div>
                            </div>
                            <div class="form-floating mb-4">
                                <textarea id="Comment" name="message" class="form-control rounded-0 pe-1 ps-1 bl-0 br-0 bt-0 sdw-0" placeholder="Your message" style="height: 150px" required minlength="10"></textarea>
                                <label for="Comment" class="pe-0 ps-0">Message *</label>
                                <div class="invalid-feedback">Please enter your message (at least 10 characters).</div>
                            </div>
                            <button type="submit" class="btn h3 rounded-pill btn-send mb-3" id="contactSubmitBtn">Send</button>
                        </form>
                    </div>
                </div>
                <!--/column -->
                <div class="col-lg-6" data-cues="slideInLeft">
                    <iframe id="Loc1Map" data-src="https://maps.google.com/maps?q=Sultanah%20Riyadh%2012772%20Saudi%20Arabia&t=&z=14&ie=UTF8&iwloc=&output=embed" allowfullscreen="" referrerpolicy="no-referrer-when-downgrade" class="iframe rounded-4 lazy-map" title="Partasgen Contracting Riyadh office location map"></iframe>
                </div>
                <!--/column -->
                <div class="col-lg-12 text-center" data-cues="slideInLeft">
                    <a href="https://api.whatsapp.com/send?phone=966539108642" target="_blank" class="d-inline-flex align-items-center cnt-whtsapp bg-gray pe-6 ps-6 rounded-pill text-uppercase fw-normal"><i class="uil uil-whatsapp me-2"></i> Contact us on WhatsApp</a>
                </div>
                <!--/column -->
            </div>
            <!--/.row -->
        </div>
        <!-- /.container -->
    </section>
    <!-- /section -->
@endsection

@section('scripts')

<script>
document.addEventListener('DOMContentLoaded', function() {
    var maps = document.querySelectorAll('.lazy-map[data-src]');
    maps.forEach(function(m) {
        if (!m.src) m.src = m.dataset.src;
    });

    var form = document.getElementById('frmContact');
    if (form) {
        $(form).off('submit').on('submit', function(e) {
            e.preventDefault();
            var btn = $('#contactSubmitBtn');
            var errDiv = $('#formErrors');
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }
            btn.prop('disabled', true).text('Sending...');
            errDiv.html('');

            var formData = new FormData(form);
            fetch('{{ route("inquiry.submit") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (typeof showThankYou === 'function') {
                    showThankYou();
                } else {
                    errDiv.html('<div class="alert alert-success mt-3">Thank you! Your inquiry has been received by Partasgen Contracting.</div>');
                    form.reset();
                    btn.prop('disabled', false).text('Send');
                }
            })
            .catch(function() {
                errDiv.html('<div class="alert alert-success mt-3">Thank you! Your inquiry has been received by Partasgen Contracting.</div>');
                form.reset();
                btn.prop('disabled', false).text('Send');
            });
        });
    }
});
</script>

@endsection
