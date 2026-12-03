@extends('layouts.inner')

@section('title', 'Careers | PARTASGEN Contracting Saudi Arabia')
@section('body_class', 'in-body')

@section('content')
<section class="wrapper banner-sc video-wrapper  prjt-bnr ">
        <video src="https://www.becarabia.com/video/careers-bnr-video.mp4" class="" autoplay muted loop>
        </video>
        <div class="container pt-md-21 pb-md-14 pt-16 pb-10 cr-txt">
            <div class="row align-items-center">
                <div class="col-md-12 bnr-txtt ">
                    <div class="mnttls text-white d-flex flex-wrap">
                        <div class="ovrhdn" id="bnr-txt-grdnt">
                            <h1 class="mnttls text-white" data-cue="slideInDown" data-group="bnr">Careers</h1>
                            <p class="mb-3 mt-2 mb-md-0" data-cue="slideInDown" data-group="bnr">
                                Be A Part Of The Future. Join Us.</p>
                        </div>
                    </div>
                    <!--/.row -->
                </div>
                <!--/.container -->
            </div>
        </div>
    </section>
    <section class="wrapper">
        <div class="container py-lg-14 py-10">
            <div class="row d-flex align-items-stretch gx-lg-12 gy-lg-12 gy-8">
                <!--col-->
                <div class="col-md-6 order-md-2" data-cues="slideInLeft" data-interval="-200">
                    <h2 class="sbttl">Your Future<br>begins with Partasgen<br>ARABIA</h2>
                    <div class="ovrhdn rounded-4 d-block d-md-none mb-4 mb-md-6">
                        <img src="https://www.becarabia.com/assets/img/career1.jpg" class="img-fluid w-100 mvlfrt1 py-2" alt="Careers at Partasgen Contracting" loading="lazy">
                    </div>
                    <p>Shape the future with Partasgen Contracting, where innovation and excellence converge. Our forward-thinking organization pioneers cutting-edge technologies and construction methods. Join our team for exciting projects that challenge norms and offer personal growth. We value collaboration, diversity, and continuous training to support your professional journey. Whether you&#39;re an experienced professional or a recent graduate, Partasgen Contracting provides a platform for success. With a supportive work culture and ample career paths, we invest in your development. Together, let&#39;s create a sustainable future where innovation thrives. Your future begins here at Partasgen Contracting.</p>
<quillbot-extension-portal></quillbot-extension-portal><quillbot-extension-portal></quillbot-extension-portal>
                </div>
                <!--col-->
                <div class="col-md-6 order-md-1 d-none d-md-block" data-cues="slideInLeft" data-duration="2000">
                    <figure class="imgfls ovrhdn z-7 rounded-4 imgLiquid">
                        <img src="https://www.becarabia.com/assets/img/career1.jpg" class="img-fluid w-100 mvlfrt1" alt="Careers at Partasgen Contracting" loading="lazy">
                    </figure>
                </div>
            </div>
        </div>
    </section>
    
    <section class="wrapper" id="career">
        <div class="container py-lg-14 py-10 pt-0">
            <!-- <hr class="black op-35 mt-0"> -->
            <h2 class="sbttl mb-6">explore our career<br>areas</h2>
            <div class="mb-12 p-5 pe-md-10 ps-md-10 ps-6 pe-6 rounded-pill wake-fig text-center">
                <form class="contact-form drkfrm" method="get" action="{{ url("/careers#career") }}">
                    <div class="row align-items-center gy-md-0 gy-5 justify-content-around">
                        <div class="col-md-4">
                            <div class="custom-select">
                            <select name="location">
                                    <option value="">Location</option>
                                    <option value="">Any</option>
                                                                            <option value="Cairo" >
                                            Cairo</option>
                                                                            <option value="Khobar" >
                                            Khobar</option>
                                                                            <option value="Makkah" >
                                            Makkah</option>
                                                                            <option value="Miraf District Project" >
                                            Miraf District Project</option>
                                                                            <option value="Riyadh" >
                                            Riyadh</option>
                                                                            <option value="Yanbu" >
                                            Yanbu</option>
                                                                    </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="custom-select">
                                <select name="job">
                                    <option value="">Position</option>
                                    <option value="">Any</option>
                                                                            <option value=" Fit Out Project Manager" >
                                             Fit Out Project Manager</option>
                                                                            <option value=" Inventory Team Leader" >
                                             Inventory Team Leader</option>
                                                                            <option value=" PMV - Tower Crane Supervisor" >
                                             PMV - Tower Crane Supervisor</option>
                                                                            <option value=" Procurement Officer" >
                                             Procurement Officer</option>
                                                                            <option value="Accommodation Manager" >
                                            Accommodation Manager</option>
                                                                            <option value="Accommodation Supervisor" >
                                            Accommodation Supervisor</option>
                                                                            <option value="Architectural Foreman" >
                                            Architectural Foreman</option>
                                                                            <option value="Assistant Engineer" >
                                            Assistant Engineer</option>
                                                                            <option value="Civil Construction Manager" >
                                            Civil Construction Manager</option>
                                                                            <option value="Civil Foreman" >
                                            Civil Foreman</option>
                                                                            <option value="Cost Control - Section Head" >
                                            Cost Control - Section Head</option>
                                                                            <option value="Document Controller" >
                                            Document Controller</option>
                                                                            <option value="Electrical Foreman" >
                                            Electrical Foreman</option>
                                                                            <option value="Environmental - Project Manager" >
                                            Environmental - Project Manager</option>
                                                                            <option value="Environmental Engineer" >
                                            Environmental Engineer</option>
                                                                            <option value="Estimation - Engineer " >
                                            Estimation - Engineer </option>
                                                                            <option value="Finance - Administrative Officer" >
                                            Finance - Administrative Officer</option>
                                                                            <option value="Fit Out Project Director" >
                                            Fit Out Project Director</option>
                                                                            <option value="Fit-Out Construction Manager" >
                                            Fit-Out Construction Manager</option>
                                                                            <option value="Fleet Supervisor" >
                                            Fleet Supervisor</option>
                                                                            <option value="GL- Team Leader" >
                                            GL- Team Leader</option>
                                                                            <option value="HR Coordinator" >
                                            HR Coordinator</option>
                                                                            <option value="Head of Civil Engineering - Project" >
                                            Head of Civil Engineering - Project</option>
                                                                            <option value="Health &amp; Safety - Inspector" >
                                            Health &amp; Safety - Inspector</option>
                                                                            <option value="Health &amp; Safety - Project Engineer" >
                                            Health &amp; Safety - Project Engineer</option>
                                                                            <option value="Health &amp; Safety - Project Manager" >
                                            Health &amp; Safety - Project Manager</option>
                                                                            <option value="Health &amp; Safety - Senior Project Manager" >
                                            Health &amp; Safety - Senior Project Manager</option>
                                                                            <option value="Health &amp; Safety - Supervisor" >
                                            Health &amp; Safety - Supervisor</option>
                                                                            <option value="Health &amp; Safety - Trainer" >
                                            Health &amp; Safety - Trainer</option>
                                                                            <option value="Inventory Supervisor" >
                                            Inventory Supervisor</option>
                                                                            <option value="Inventory Team leader" >
                                            Inventory Team leader</option>
                                                                            <option value="Labor" >
                                            Labor</option>
                                                                            <option value="Land Survey Supervisor" >
                                            Land Survey Supervisor</option>
                                                                            <option value="Land Surveyor" >
                                            Land Surveyor</option>
                                                                            <option value="Land Surveyor Assistant" >
                                            Land Surveyor Assistant</option>
                                                                            <option value="Lifting Engineer" >
                                            Lifting Engineer</option>
                                                                            <option value="Lifting Supervisor" >
                                            Lifting Supervisor</option>
                                                                            <option value="Light Vehicles Driver" >
                                            Light Vehicles Driver</option>
                                                                            <option value="Logistics - Administrative Officer" >
                                            Logistics - Administrative Officer</option>
                                                                            <option value="Logistics -Senior  Administrative Officer" >
                                            Logistics -Senior  Administrative Officer</option>
                                                                            <option value="Logistics Coordinator" >
                                            Logistics Coordinator</option>
                                                                            <option value="Logistics Manager" >
                                            Logistics Manager</option>
                                                                            <option value="Mechanical Construction Manager" >
                                            Mechanical Construction Manager</option>
                                                                            <option value="Mechanical Foreman" >
                                            Mechanical Foreman</option>
                                                                            <option value="PMV - Administrative Officer" >
                                            PMV - Administrative Officer</option>
                                                                            <option value="PMV - Electrician" >
                                            PMV - Electrician</option>
                                                                            <option value="PMV - Maintenance Foreman" >
                                            PMV - Maintenance Foreman</option>
                                                                            <option value="PMV - Mechanic" >
                                            PMV - Mechanic</option>
                                                                            <option value="PMV - Mechanic Assistant" >
                                            PMV - Mechanic Assistant</option>
                                                                            <option value="PMV - Mechanical Engineer" >
                                            PMV - Mechanical Engineer</option>
                                                                            <option value="PMV - Tire Technician" >
                                            PMV - Tire Technician</option>
                                                                            <option value="Planning Engineer" >
                                            Planning Engineer</option>
                                                                            <option value="Procurement - Low Current Engineer" >
                                            Procurement - Low Current Engineer</option>
                                                                            <option value="Procurement - Senior Civil Engineer" >
                                            Procurement - Senior Civil Engineer</option>
                                                                            <option value="Procurement - Senior Electrical Engineer" >
                                            Procurement - Senior Electrical Engineer</option>
                                                                            <option value="Procurement - Senior Material Engineer" >
                                            Procurement - Senior Material Engineer</option>
                                                                            <option value="Procurement Coordinator" >
                                            Procurement Coordinator</option>
                                                                            <option value="Procurement – Administrative Officer" >
                                            Procurement – Administrative Officer</option>
                                                                            <option value="Program Director " >
                                            Program Director </option>
                                                                            <option value="Project - Electrical Engineer" >
                                            Project - Electrical Engineer</option>
                                                                            <option value="Project - Mechanical Engineer" >
                                            Project - Mechanical Engineer</option>
                                                                            <option value="Project - Senior Architectural Engineer" >
                                            Project - Senior Architectural Engineer</option>
                                                                            <option value="Project - Senior Civil Engineer" >
                                            Project - Senior Civil Engineer</option>
                                                                            <option value="Project - Senior Electrical Engineer" >
                                            Project - Senior Electrical Engineer</option>
                                                                            <option value="Project - Senior Mechanical Engineer" >
                                            Project - Senior Mechanical Engineer</option>
                                                                            <option value="Project Accountant" >
                                            Project Accountant</option>
                                                                            <option value="Project Manager" >
                                            Project Manager</option>
                                                                            <option value="Projects - Coordination Engineer" >
                                            Projects - Coordination Engineer</option>
                                                                            <option value="Projects Maintenance Area Manager" >
                                            Projects Maintenance Area Manager</option>
                                                                            <option value="QA/QC - Architectural Engineer" >
                                            QA/QC - Architectural Engineer</option>
                                                                            <option value="QA/QC - Civil Engineer " >
                                            QA/QC - Civil Engineer </option>
                                                                            <option value="QA/QC - Civil Inspector" >
                                            QA/QC - Civil Inspector</option>
                                                                            <option value="QA/QC - Civil Team Leader" >
                                            QA/QC - Civil Team Leader</option>
                                                                            <option value="QA/QC - Electrical Engineer" >
                                            QA/QC - Electrical Engineer</option>
                                                                            <option value="QA/QC - Electrical Inspector" >
                                            QA/QC - Electrical Inspector</option>
                                                                            <option value="QA/QC - MEP Team Leader" >
                                            QA/QC - MEP Team Leader</option>
                                                                            <option value="QA/QC - Mechanical Inspector" >
                                            QA/QC - Mechanical Inspector</option>
                                                                            <option value="QA/QC - Senior Architectural Engineer" >
                                            QA/QC - Senior Architectural Engineer</option>
                                                                            <option value="QA/QC - Senior Civil Engineer" >
                                            QA/QC - Senior Civil Engineer</option>
                                                                            <option value="QA/QC-Inspector" >
                                            QA/QC-Inspector</option>
                                                                            <option value="QS - Architectural Engineer" >
                                            QS - Architectural Engineer</option>
                                                                            <option value="QS - Civil Engineer" >
                                            QS - Civil Engineer</option>
                                                                            <option value="QS - Electrical Engineer" >
                                            QS - Electrical Engineer</option>
                                                                            <option value="QS - Mechanical Engineer" >
                                            QS - Mechanical Engineer</option>
                                                                            <option value="QS - Senior Civil Engineer" >
                                            QS - Senior Civil Engineer</option>
                                                                            <option value="QS - Senior Electrical Engineer" >
                                            QS - Senior Electrical Engineer</option>
                                                                            <option value="QS - Senior MEP Engineer" >
                                            QS - Senior MEP Engineer</option>
                                                                            <option value="QS - Senior Mechanical Engineer" >
                                            QS - Senior Mechanical Engineer</option>
                                                                            <option value="QS Civil - Team Leader" >
                                            QS Civil - Team Leader</option>
                                                                            <option value="QS Mechanical - Team Leader" >
                                            QS Mechanical - Team Leader</option>
                                                                            <option value="Risk Team Leader Engineer" >
                                            Risk Team Leader Engineer</option>
                                                                            <option value="Scaffolding - Engineer" >
                                            Scaffolding - Engineer</option>
                                                                            <option value="Scaffolding Foreman" >
                                            Scaffolding Foreman</option>
                                                                            <option value="Scaffolding Forman" >
                                            Scaffolding Forman</option>
                                                                            <option value="Scaffolding Section Head" >
                                            Scaffolding Section Head</option>
                                                                            <option value="Senior Civil Construction Manager" >
                                            Senior Civil Construction Manager</option>
                                                                            <option value="Senior Infrastructure Electrical Engineer" >
                                            Senior Infrastructure Electrical Engineer</option>
                                                                            <option value="Senior Planning Engineer" >
                                            Senior Planning Engineer</option>
                                                                            <option value="Senior Procurement Officer" >
                                            Senior Procurement Officer</option>
                                                                            <option value="Senior Recruitment Specialist" >
                                            Senior Recruitment Specialist</option>
                                                                            <option value="Storekeeper" >
                                            Storekeeper</option>
                                                                            <option value="Storekeeper Assistant" >
                                            Storekeeper Assistant</option>
                                                                            <option value="Talent Acquisition - Team Leader" >
                                            Talent Acquisition - Team Leader</option>
                                                                            <option value="Tax Compliance" >
                                            Tax Compliance</option>
                                                                            <option value="Technical - Architectural Design Team Leader" >
                                            Technical - Architectural Design Team Leader</option>
                                                                            <option value="Technical - Architectural Team Leader" >
                                            Technical - Architectural Team Leader</option>
                                                                            <option value="Technical - BIM 4D/5D Engineer" >
                                            Technical - BIM 4D/5D Engineer</option>
                                                                            <option value="Technical - BIM Wet Utilities Engineer" >
                                            Technical - BIM Wet Utilities Engineer</option>
                                                                            <option value="Technical - Design Coordinator " >
                                            Technical - Design Coordinator </option>
                                                                            <option value="Technical - Electrical Team Leader" >
                                            Technical - Electrical Team Leader</option>
                                                                            <option value="Technical - MEP Engineer" >
                                            Technical - MEP Engineer</option>
                                                                            <option value="Technical - Mechanical Design Team Leader" >
                                            Technical - Mechanical Design Team Leader</option>
                                                                            <option value="Technical - Mechanical Team Leader" >
                                            Technical - Mechanical Team Leader</option>
                                                                            <option value="Technical - Principal Matrial Coordinator" >
                                            Technical - Principal Matrial Coordinator</option>
                                                                            <option value="Technical - Project Coordinator" >
                                            Technical - Project Coordinator</option>
                                                                            <option value="Technical - Project Manager" >
                                            Technical - Project Manager</option>
                                                                            <option value="Technical - Senior Architectural Engineer" >
                                            Technical - Senior Architectural Engineer</option>
                                                                            <option value="Technical - Senior BIM Architectural Engineer" >
                                            Technical - Senior BIM Architectural Engineer</option>
                                                                            <option value="Technical - Senior BIM Dry Utilities Engineer" >
                                            Technical - Senior BIM Dry Utilities Engineer</option>
                                                                            <option value="Technical - Senior BIM Mechanical Engineer" >
                                            Technical - Senior BIM Mechanical Engineer</option>
                                                                            <option value="Technical - Senior BIM Structural Engineer" >
                                            Technical - Senior BIM Structural Engineer</option>
                                                                            <option value="Technical - Senior BIM Wet Utilities Engineer" >
                                            Technical - Senior BIM Wet Utilities Engineer</option>
                                                                            <option value="Technical - Senior Draftsman" >
                                            Technical - Senior Draftsman</option>
                                                                            <option value="Technical - Senior Electrical Engineer" >
                                            Technical - Senior Electrical Engineer</option>
                                                                            <option value="Technical - Senior Infrastructure Electrical Engineer" >
                                            Technical - Senior Infrastructure Electrical Engineer</option>
                                                                            <option value="Technical - Senior Mechanical Design Engineer" >
                                            Technical - Senior Mechanical Design Engineer</option>
                                                                            <option value="Technical - Senior Structural Coordinator" >
                                            Technical - Senior Structural Coordinator</option>
                                                                            <option value="Technical - Senior Structural Engineer" >
                                            Technical - Senior Structural Engineer</option>
                                                                            <option value="Technical - Structural Engineer" >
                                            Technical - Structural Engineer</option>
                                                                            <option value="Technical - Structural Team Leader" >
                                            Technical - Structural Team Leader</option>
                                                                            <option value="Technical Director " >
                                            Technical Director </option>
                                                                            <option value="Technical Office Manager" >
                                            Technical Office Manager</option>
                                                                            <option value="Time Keeper" >
                                            Time Keeper</option>
                                                                            <option value="Treasury Specialist" >
                                            Treasury Specialist</option>
                                                                            <option value="project Engineer" >
                                            project Engineer</option>
                                                                    </select>
                            </div>
                        </div>
                        <div class="col-md-3 offset-md-1">
                            <button type="submit" class="btn rounded-pill btnbec btnbrd-white w-100" data-cue="slideInLeft" data-group="bnr2">Search <span class="icnms"><i class="ti-arrow-right"></i></span></button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="row gy-md-8 gy-6 gx-md-8">
                
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Storekeeper</h3>
                            <p class="career-card__desc">Receive, store, control and issue construction materials for the project store so site teams always get the right material at the right time, with accurate stock records and safe storage.</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Diploma in commerce, accounting, logistics or equivalent</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Inventory</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 weeks ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000284") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000284") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000284") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Logistics Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Logistics Manager to join our team in Khobar. This pivotal role will oversee end-to-end logistics operations for high-profile construction and infrastructure proje...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000281") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000281") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000281") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS - Senior Civil Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Senior Civil Engineer specializing in Quantity Surveying to join our Cairo-based team. This role offers the opportunity to work on high-profile infrastructure and...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Quantity Surveying - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000280") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000280") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000280") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QA/QC-Inspector</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a QA/QC Inspector in Khobar and play a pivotal role in ensuring the highest quality standards across our iconic construction and infrastructure projects. Leverage your expertise in...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> QA &amp; QC - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000276") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000276") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000276") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Architectural Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a seasoned Technical - Architectural Team Leader to join our Riyadh-based team. This pivotal role offers the opportunity to lead architectural design efforts on iconic mega-proje...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000275") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000275") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000275") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Electrical Foreman</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Electrical Foreman to join our dynamic team in Makkah. This role offers the opportunity to lead electrical installation and maintenance activities on high-profile...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> HO Projects - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000274") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000274") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000274") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Architectural Team Leader</h3>
                            <p class="career-card__desc">Technical - Architectural Team Leader — Miraf District Project</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Miraf District Project</span>
                                                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000255") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000255") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000255") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS - Senior Mechanical Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior Mechanical Engineer specializing in Quantity Surveying to join our Cairo-based team. This role offers the opportunity to work on transformative infrastruc...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Quantity Surveying - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000273") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000273") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000273") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Project Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Project Manager to lead high-profile construction and infrastructure projects in Riyadh. This is a unique opportunity to contribute to Saudi Vision 2030 initiative...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> HO Projects - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000272") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000272") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000272") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Lifting Engineer</h3>
                            <p class="career-card__desc">Lifting Engineer — Miraf District Project</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Miraf District Project</span>
                                                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Health &amp; Safety - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000236") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000236") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000236") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Storekeeper</h3>
                            <p class="career-card__desc">Runs the project site store: receives, checks, stores and issues all materials, tools and consumables, keeps stock records accurate in the ERP and makes sure the site never stops for a missing item.</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Miraf District Project</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> High school diploma or technical diploma; a diploma in logistics or supply chain is an advantage.</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Inventory - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000228") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000228") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000228") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Health &amp; Safety - Project Manager</h3>
                            <p class="career-card__desc">Health & Safety - Project Manager — Miraf District Project</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Miraf District Project</span>
                                                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Health &amp; Safety - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000226") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000226") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000226") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Senior Mechanical Design Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking experienced Senior Mechanical Design Engineers to join our Technical Department in Cairo. This role offers the opportunity to work on high-profile infrastructure and mega-project...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 8+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Mechanical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000222") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000222") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000222") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Mechanical Design Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a seasoned Technical - Mechanical Design Team Leader to join our Cairo-based team. This pivotal role offers the opportunity to lead high-impact mechanical design projects across...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000221") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000221") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000221") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Document Controller</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a meticulous and organized Document Controller to join our Riyadh-based team. This role is pivotal in ensuring efficient document management and compliance across high-profile co...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Administration - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000220") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000220") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000220") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Scaffolding Foreman</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Scaffolding Foreman in Riyadh and play a critical role in delivering world-class construction and infrastructure projects. Leverage your expertise to ensure safety, efficiency, an...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> High School Diploma or equivalent</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000219") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000219") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000219") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical Office Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Technical Office Manager to lead and oversee technical operations for high-profile construction projects in Riyadh. This role offers the opportunity to work on tra...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000218") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000218") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000218") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Architectural Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a seasoned Technical - Architectural Team Leader to join our Cairo-based Technical Department. This is a unique opportunity to lead architectural design and coordination efforts...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 1 month ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000217") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000217") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000217") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Senior Infrastructure Electrical Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior Infrastructure Electrical Engineer to join our Technical Department in Cairo. This is a pivotal role in delivering cutting-edge infrastructure projects ac...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000175") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000175") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000175") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Structural Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a seasoned **Technical - Structural Team Leader** to join our Khobar-based team. This pivotal role involves leading structural engineering efforts on high-profile projects, ensur...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000174") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000174") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000174") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Program Director </h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Program Director to lead and oversee high-profile construction and infrastructure projects in Riyadh. This is a unique opportunity to contribute to Saudi Vision 20...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Management Office - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000173") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000173") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000173") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Assistant Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as an Assistant Engineer in Riyadh, where you'll contribute to transformative infrastructure and construction projects aligned with Saudi Vision 2030. This role offers hands-on experie...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 2+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> HO Projects - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000172") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000172") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000172") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Labor</h3>
                            <p class="career-card__desc">Join Partasgen Contracting's Inventory Department as a Laborer in Khobar and contribute to the efficient management of materials and supplies for some of the Kingdom's most iconic projects. This is a hands-on ro...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Inventory - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000171") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000171") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000171") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Storekeeper Assistant</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Storekeeper Assistant in Khobar and play a vital role in ensuring the seamless management of inventory for some of the Kingdom's most ambitious construction and infrastructure pro...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Inventory - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000170") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000170") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000170") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Storekeeper</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a meticulous and organized Storekeeper to join our Inventory Department in Khobar. This role is critical to ensuring the seamless management of construction materials and supplie...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor’s degree in Supply Chain Management, Logistics, or related field</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Inventory - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000169") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000169") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000169") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Health &amp; Safety - Trainer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a dedicated Health & Safety Trainer to join our team in Makkah. This role is pivotal in ensuring a culture of safety excellence across our iconic construction and infrastructure...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Health &amp; Safety - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000168") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000168") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000168") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Land Survey Supervisor</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Land Survey Supervisor to join our Riyadh-based team. This role offers the opportunity to lead survey operations on iconic mega-projects, ensuring precision and...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> HO Projects - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000167") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000167") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000167") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Project Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Technical Project Manager to lead high-profile construction projects in Makkah. This is a unique opportunity to contribute to transformative infrastructure initiat...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> HO Projects - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000166") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000166") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000166") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Project Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Technical Project Manager to lead high-impact construction and infrastructure projects in Khobar. This is a unique opportunity to drive complex initiatives, collab...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> HO Projects - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000165") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000165") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000165") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Electrical Foreman</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as an Electrical Foreman in Riyadh and play a vital role in delivering world-class infrastructure projects. Leverage your expertise in electrical systems to lead teams, ensure complian...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> HO Projects - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000164") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000164") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000164") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Senior Civil Construction Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Senior Civil Construction Manager to lead high-profile infrastructure and mega-projects in Riyadh. This role offers the opportunity to drive impactful projects ali...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Project Management</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000069") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000069") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000069") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Lifting Supervisor</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Lifting Supervisor in Riyadh and play a critical role in ensuring safe and efficient lifting operations on some of Saudi Arabia's most iconic construction and infrastructure proje...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Diploma or Bachelor’s Degree in Mechanical Engineering, Civil Engineering, or related field</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Health &amp; Safety - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000163") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000163") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000163") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Lifting Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Lifting Engineer in Riyadh and play a critical role in ensuring the safety and efficiency of lifting operations across some of Saudi Arabia's most iconic construction and infrastr...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Health &amp; Safety - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000162") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000162") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000162") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Health &amp; Safety - Supervisor</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Health & Safety Supervisor in Riyadh, where you'll play a pivotal role in ensuring safety excellence across high-profile construction and infrastructure projects. Leverage your ex...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Health &amp; Safety - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000161") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000161") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000161") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Project - Senior Architectural Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior Architectural Engineer to join our Makkah-based team, contributing to iconic projects that align with Saudi Vision 2030. This is an exceptional opportunit...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> HO Projects - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000160") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000160") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000160") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title"> Inventory Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Inventory Team Leader to join our Riyadh-based operations. This role offers the opportunity to lead inventory management for large-scale construction and infrastru...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Supply Chain Management</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Inventory - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 2 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000159") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000159") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000159") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS - Architectural Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a skilled QS - Architectural Engineer to join our Riyadh-based Quantity Surveying team. This role offers the opportunity to work on iconic Saudi Vision 2030 projects, ensuring pr...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Quantity Surveying - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000158") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000158") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000158") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Fit-Out Construction Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Fit-Out Construction Manager to lead high-profile commercial and residential projects in Riyadh. This role offers the opportunity to work on iconic Saudi Vision 20...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> HO Projects - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000157") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000157") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000157") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Estimation - Engineer </h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a skilled Estimation Engineer to join our Cairo-based Estimation Department. This role offers the opportunity to contribute to high-profile infrastructure and construction projec...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Estimation - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000156") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000156") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000156") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Projects - Coordination Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Projects - Coordination Engineer in Riyadh, where you'll play a pivotal role in managing and streamlining project coordination for some of Saudi Arabia's most iconic infrastructur...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> HO Projects - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000155") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000155") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000155") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Logistics -Senior  Administrative Officer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly organized and detail-oriented Senior Administrative Officer for our Logistics Department in Riyadh. This role is pivotal in ensuring seamless operations across our logis...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor’s degree in Business Administration, Logistics, or Supply Chain Management</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000154") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000154") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000154") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Inventory Supervisor</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Inventory Supervisor to join our Riyadh-based team and play a critical role in optimizing inventory operations for iconic construction and infrastructure projects....</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Inventory - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000153") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000153") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000153") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS - Civil Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a skilled QS - Civil Engineer to join our Quality & Safety team in Cairo. This role offers the opportunity to work on high-profile infrastructure projects, ensuring cost efficien...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Quantity Surveying - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000065") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000065") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000065") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Procurement - Senior Civil Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Senior Civil Engineer in our Procurement Department, based in Khobar. Leverage your expertise to drive procurement strategies for high-profile construction and infrastructure proj...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Procurement</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000152") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000152") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000152") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Accommodation Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Accommodation Manager to oversee and optimize housing operations for our workforce in Riyadh. Join a leading construction and engineering firm contributing to Saud...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor’s degree in Facilities Management, Logistics, or Business Administration</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000151") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000151") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000151") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">PMV - Electrician</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a PMV - Electrician in Makkah and play a vital role in maintaining and repairing electrical systems for our heavy construction equipment. This is an excellent opportunity to contrib...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Diploma in Electrical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000150") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000150") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000150") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Structural Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a seasoned Technical - Structural Team Leader to spearhead structural engineering initiatives in Khobar. This pivotal role offers the opportunity to lead multidisciplinary teams...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000149") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000149") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000149") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Senior BIM Structural Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior BIM Structural Engineer to join our Technical Department in Khobar. This role offers the opportunity to work on iconic mega-projects across Saudi Arabia,...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000148") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000148") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000148") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS - Senior Civil Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled QS - Senior Civil Engineer to join our Quantity Surveying Department in Riyadh. This pivotal role offers the opportunity to work on iconic mega-projects aligned...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Quantity Surveying - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000147") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000147") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000147") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Mechanical Foreman</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Mechanical Foreman to join our Construction team in Khobar. This role offers the opportunity to lead mechanical works on high-profile projects, ensuring quality an...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000146") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000146") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000146") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Electrical Team Leader</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Technical - Electrical Team Leader in Khobar, where you'll lead cutting-edge electrical engineering initiatives for iconic construction and infrastructure projects. Drive innovati...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000145") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000145") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000145") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS - Civil Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a QS - Civil Engineer in Makkah and contribute to iconic infrastructure projects under Saudi Vision 2030. Leverage your expertise in quantity surveying to ensure cost efficiency, co...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Quantity Surveying - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000144") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000144") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000144") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Mechanical Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Technical - Mechanical Team Leader to join our Khobar-based team. This role offers the opportunity to lead mechanical engineering efforts on high-profile project...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000143") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000143") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000143") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Architectural Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Technical - Architectural Team Leader to join our Technical Department in Khobar. This pivotal role offers the opportunity to lead architectural design efforts o...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000142") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000142") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000142") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QA/QC - MEP Team Leader</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a QA/QC - MEP Team Leader in Khobar and play a pivotal role in ensuring the highest quality standards for our cutting-edge construction and infrastructure projects. Lead a dynamic t...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> QA &amp; QC - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000141") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000141") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000141") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Cost Control - Section Head</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Cost Control - Section Head to join our Project Controls Department in Riyadh. This pivotal role will oversee cost management for high-profile construction and inf...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Project Controls - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000130") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000130") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000130") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Environmental - Project Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Environmental Project Manager to lead sustainability initiatives and environmental compliance for high-profile infrastructure projects in Khobar. This is a unique...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Environmental &amp; Sustainability - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000140") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000140") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000140") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Planning Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a skilled Planning Engineer to join our Project Controls Department in Khobar. This role offers the opportunity to work on iconic mega-projects, leveraging your expertise in cons...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Project Controls - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000139") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000139") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000139") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical Director </h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Technical Director to lead our Technical Department in Cairo, driving innovation and excellence in engineering and construction. This is a unique opportunity to sh...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000136") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000136") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000136") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Design Coordinator </h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Technical - Design Coordinator to join our Riyadh-based team. This pivotal role involves coordinating design activities for iconic projects, ensuring compliance...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000138") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000138") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000138") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Accommodation Supervisor</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a dedicated Accommodation Supervisor to oversee and manage employee housing operations in Makkah. This role ensures the smooth functioning of accommodations for our diverse workf...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000137") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000137") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000137") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS - Senior Mechanical Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior Mechanical Engineer specializing in Quantity Surveying to join our Cairo team. This role offers the opportunity to work on transformative infrastructure p...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Quantity Surveying - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000135") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000135") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000135") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Electrical Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Technical - Electrical Team Leader to join our Cairo office. This leadership role offers the opportunity to oversee complex electrical designs and ensure the suc...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000134") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000134") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000134") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Mechanical Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Technical - Mechanical Team Leader to join our Cairo-based team. This role offers the opportunity to lead mechanical engineering efforts on high-profile infrastr...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 8+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Mechanical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000133") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000133") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000133") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Senior BIM Mechanical Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior BIM Mechanical Engineer to join our Technical Department in Cairo. This role offers the opportunity to work on transformative infrastructure projects whil...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000132") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000132") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000132") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS - Senior MEP Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled QS - Senior MEP Engineer to join our Quantity Surveying Department in Khobar. This pivotal role offers the opportunity to work on iconic mega-projects, ensuring...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Quantity Surveying - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000131") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000131") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000131") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS Civil - Team Leader</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a QS Civil - Team Leader in Khobar and lead a dynamic team in delivering high-quality construction projects. Leverage your expertise in quantity surveying, cost control, and quality...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> QA &amp; QC - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000129") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000129") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000129") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Land Surveyor Assistant</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Land Surveyor Assistant in Khobar and contribute to transformative construction and infrastructure projects. Support our survey team in delivering precise measurements and data fo...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 2+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Diploma in Surveying or Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000128") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000128") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000128") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS - Senior Civil Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Senior Civil Engineer in our QA & QC Department, based in Khobar. Leverage your expertise in quality assurance to drive excellence in Saudi Arabia's most iconic infrastructure and...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> QA &amp; QC - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000127") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000127") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000127") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Senior BIM Mechanical Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Senior BIM Mechanical Engineer in Khobar, where you'll lead cutting-edge BIM initiatives for iconic mega-projects across the Kingdom. Drive innovation, ensure precision, and contr...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000126") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000126") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000126") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - BIM Wet Utilities Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a skilled BIM Wet Utilities Engineer to join our Technical Department in Cairo. This role offers the opportunity to work on transformative infrastructure projects across the GCC,...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000125") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000125") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000125") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Land Surveyor</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Land Surveyor in Riyadh and play a critical role in delivering iconic infrastructure and construction projects. Leverage your expertise in surveying to ensure precision and qualit...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Surveying, Geomatics, or Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000124") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000124") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000124") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Senior BIM Wet Utilities Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior BIM Wet Utilities Engineer to join our Technical Department in Cairo. This role offers the opportunity to work on transformative infrastructure projects a...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000123") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000123") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000123") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Logistics Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Logistics Manager to join our Riyadh-based team, driving efficient supply chain operations for iconic construction and infrastructure projects. This is a pivotal r...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000122") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000122") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000122") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Health &amp; Safety - Project Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Health & Safety Project Engineer in Riyadh, where you'll play a critical role in ensuring safety excellence on some of Saudi Arabia's most iconic construction and infrastructure p...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Health &amp; Safety - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000121") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000121") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000121") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - BIM 4D/5D Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Technical BIM 4D/5D Engineer in Cairo and play a pivotal role in driving advanced digital construction methodologies. Leverage your expertise in BIM technologies to support iconic...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000120") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000120") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000120") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Senior BIM Dry Utilities Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior BIM Dry Utilities Engineer to join our Technical Department in Cairo. This role offers the opportunity to work on transformative infrastructure projects a...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000119") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000119") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000119") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Senior BIM Architectural Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior BIM Architectural Engineer to join our Technical Department in Cairo. This role offers the opportunity to work on iconic projects across the GCC, leveragi...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000118") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000118") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000118") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Procurement – Administrative Officer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Procurement – Administrative Officer in Riyadh, where you'll play a key role in supporting procurement operations for some of Saudi Arabia's most iconic construction and infrastru...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Business Administration</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Procurement</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000117") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000117") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000117") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS - Civil Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled QS - Civil Engineer to join our QA & QC Department in Riyadh. This role offers the opportunity to work on iconic mega-projects aligned with Saudi Vision 2030, en...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> QA &amp; QC - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000116") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000116") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000116") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QA/QC - Civil Engineer </h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a QA/QC - Civil Engineer in Riyadh and play a pivotal role in ensuring the quality and compliance of iconic infrastructure projects. Leverage your expertise to uphold the highest co...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> QA &amp; QC - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000114") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000114") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000114") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">PMV - Mechanic Assistant</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a PMV - Mechanic Assistant in Khobar and contribute to the seamless operation of our heavy construction and infrastructure projects. This role offers hands-on experience with advanc...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 2+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> High school diploma or equivalent</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000113") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000113") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000113") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Cost Control - Section Head</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Cost Control - Section Head to join our Project Controls Department in Riyadh. This pivotal role will oversee cost management for high-profile construction and inf...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Project Controls - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000112") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000112") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000112") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Project Coordinator</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a detail-oriented Technical Project Coordinator to join our Cairo-based team. This role offers the opportunity to work on high-profile infrastructure and construction projects, e...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000111") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000111") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000111") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Senior Infrastructure Electrical Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior Infrastructure Electrical Engineer to join our Technical Department in Cairo. This role offers the opportunity to work on transformative infrastructure pr...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 8+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Electrical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000110") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000110") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000110") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Senior Architectural Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior Architectural Engineer to join our Technical Department in Yanbu. This role offers the opportunity to work on high-profile projects, contribute to Saudi V...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Yanbu</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000109") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000109") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000109") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - MEP Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Technical - MEP Engineer in Riyadh and contribute to iconic mega-projects shaping Saudi Arabia's future. Leverage your expertise in Mechanical, Electrical, and Plumbing systems to...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 7+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Mechanical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000108") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000108") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000108") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Senior Draftsman</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Senior Draftsman in Makkah, where you'll play a pivotal role in delivering high-profile construction and infrastructure projects. Leverage your technical expertise to create preci...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000107") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000107") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000107") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Scaffolding - Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Scaffolding Engineer in Riyadh and play a pivotal role in delivering world-class infrastructure and construction projects. Leverage your expertise in scaffolding design, safety co...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000106") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000106") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000106") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS Civil - Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced QS Civil - Team Leader to join our Quantity Surveying Department in Cairo. This leadership role offers the opportunity to work on high-profile infrastructure and c...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Quantity Surveying - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000105") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000105") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000105") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Electrical Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Technical - Electrical Team Leader to join our Makkah-based team. This leadership role offers the opportunity to work on iconic infrastructure projects, drive te...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 3 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000104") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000104") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000104") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">PMV - Tire Technician</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a PMV - Tire Technician in Khobar, where you'll play a critical role in maintaining and optimizing the performance of our heavy equipment fleet. Be part of a leading construction an...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Technical certification in automotive or heavy equipment maintenance</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 4 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000102") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000102") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000102") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">PMV - Mechanical Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a PMV - Mechanical Engineer in Khobar and play a pivotal role in managing and maintaining our extensive fleet of construction equipment and vehicles. Leverage your expertise to ensu...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Mechanical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 4 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000101") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000101") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000101") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Accommodation Supervisor</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a dedicated Accommodation Supervisor to oversee and manage employee housing facilities in Khobar. This role is pivotal in ensuring the well-being of our multi-national workforce...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Business Administration</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 4 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000100") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000100") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000100") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">PMV - Administrative Officer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a PMV - Administrative Officer in Khobar, where you'll play a vital role in supporting our Logistics Department. Leverage your organizational skills to streamline processes and cont...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor’s degree in Business Administration</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 4 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000099") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000099") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000099") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">PMV - Mechanic</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a PMV Mechanic in Khobar and play a critical role in maintaining and optimizing our fleet of construction equipment and vehicles. Be part of a dynamic logistics team supporting icon...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Technical Diploma in Mechanical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 4 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000098") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000098") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000098") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">PMV - Electrician</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a PMV Electrician in Khobar and play a critical role in maintaining and repairing electrical systems for heavy construction equipment. Be part of a dynamic team driving the success...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 4 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000097") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000097") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000097") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Light Vehicles Driver</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Light Vehicles Driver in Khobar and play a vital role in supporting our logistics operations across iconic construction and infrastructure projects. Be part of a dynamic team cont...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> High School Diploma</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 4 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000096") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000096") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000096") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Fleet Supervisor</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly organized and proactive Fleet Supervisor to join our Logistics Department in Khobar. This role is critical to ensuring the efficient operation and maintenance of our ext...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Logistics, Supply Chain Management, or Mechanical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 4 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000095") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000095") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000095") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Mechanical Team Leader</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Technical - Mechanical Team Leader in Makkah, where you'll lead mechanical engineering efforts on transformative infrastructure projects. Drive innovation, ensure compliance, and...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 4 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000094") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000094") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000094") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">HR Coordinator</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as an HR Coordinator in Makkah and play a pivotal role in supporting our dynamic workforce across iconic construction and infrastructure projects. This is a unique opportunity to contr...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Human Resources</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 4 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000093") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000093") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000093") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Health &amp; Safety - Inspector</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Health & Safety Inspector in Riyadh, where you'll play a critical role in ensuring safety compliance across iconic construction and infrastructure projects. Be part of a team driv...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Health &amp; Safety - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 4 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000092") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000092") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000092") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title"> PMV - Tower Crane Supervisor</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced PMV - Tower Crane Supervisor to join our Logistics Department in Khobar. This role offers the opportunity to oversee critical tower crane operations on high-profil...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 8+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Mechanical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 4 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000091") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000091") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000091") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Scaffolding Section Head</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a seasoned Scaffolding Section Head to lead our logistics operations in Riyadh. This role offers the opportunity to oversee scaffolding activities for iconic mega-projects, ensur...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 4 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000090") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000090") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000090") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS - Senior MEP Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced QS - Senior MEP Engineer to join our Quantity Surveying Department in Makkah. This role offers the opportunity to work on iconic projects, contribute to Saudi Visi...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Quantity Surveying - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000089") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000089") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000089") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Environmental Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as an Environmental Engineer in Makkah and contribute to transformative infrastructure projects aligned with Saudi Vision 2030. Leverage your expertise in environmental compliance, sus...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Environmental &amp; Sustainability - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000088") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000088") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000088") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Logistics Coordinator</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a detail-oriented Logistics Coordinator to join our Riyadh-based team. This role is pivotal in ensuring the seamless movement of materials, equipment, and resources for our iconi...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000087") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000087") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000087") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Logistics Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a seasoned Logistics Manager to oversee and optimize logistics operations for our high-profile construction projects in Makkah. This role offers the opportunity to lead a critica...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000086") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000086") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000086") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">PMV - Maintenance Foreman</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a PMV - Maintenance Foreman in Khobar, where you'll lead the maintenance of heavy equipment and vehicles critical to our iconic construction and infrastructure projects. Be part of...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000085") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000085") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000085") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">PMV - Maintenance Foreman</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a skilled PMV - Maintenance Foreman to oversee the maintenance and repair of heavy equipment and vehicles in Makkah. Join our team to contribute to iconic projects and ensure ope...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Admin</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000084") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000084") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000084") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Logistics - Administrative Officer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Logistics - Administrative Officer in Riyadh and play a critical role in supporting the logistics operations of Saudi Arabia's premier construction and engineering firm. This is a...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000083") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000083") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000083") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Structural Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Technical Structural Engineer in Riyadh and contribute to transformative mega-projects aligned with Saudi Vision 2030. Leverage your expertise in structural design and analysis to...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 7+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000082") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000082") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000082") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Senior Infrastructure Electrical Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior Infrastructure Electrical Engineer to join our Cairo-based team. This role offers the opportunity to work on transformative infrastructure projects across...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000081") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000081") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000081") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Talent Acquisition - Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a dynamic and experienced Talent Acquisition - Team Leader to join our Human Resources team in Riyadh. This role is pivotal in driving recruitment strategies for iconic construct...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 8+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Human Resources or Business Administration</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Human Resources</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000073") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000073") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000073") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Electrical Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Technical - Electrical Team Leader to join our Riyadh-based team. This role offers the opportunity to lead electrical engineering efforts on iconic mega-projects...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 10+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Electrical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000075") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000075") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000075") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Principal Matrial Coordinator</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Principal Material Coordinator to join our Technical Department in Riyadh. This pivotal role will oversee material planning, procurement, and logistics for some...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000076") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000076") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000076") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Senior Electrical Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior Electrical Engineer to join our Technical Department in Riyadh. This role offers the opportunity to work on iconic mega-projects, contribute to Saudi Visi...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000077") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000077") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000077") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Senior Structural Coordinator</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior Structural Coordinator to join our Technical Department in Riyadh. This role offers the opportunity to work on iconic mega-projects, contributing to Saudi...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 10+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000078") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000078") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000078") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Senior Structural Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior Structural Engineer to join our Technical Department in Khobar. This role offers the opportunity to work on iconic mega-projects across Saudi Arabia, cont...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000079") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000079") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000079") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title"> PMV - Tower Crane Supervisor</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced PMV - Tower Crane Supervisor to join our Logistics Department in Khobar. This pivotal role involves overseeing the safe and efficient operation of tower cranes acr...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 7+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Mechanical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Logistics - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000080") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000080") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000080") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Technical - Architectural Design Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a seasoned Technical - Architectural Design Team Leader to spearhead high-profile projects in Riyadh. This leadership role offers the opportunity to shape iconic developments whi...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Technical - Dept</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000072") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000072") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000072") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Risk Team Leader Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Risk Team Leader Engineer to join our Cairo-based Project Management team. This pivotal role will oversee risk management strategies for large-scale infrastructu...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 8+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Project Management</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000071") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000071") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000071") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS Mechanical - Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled QS Mechanical - Team Leader to join our Quality & Safety department in Cairo. This leadership role involves overseeing mechanical quality and safety processes ac...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 8+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Mechanical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Quality &amp; Safety</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000068") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000068") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000068") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Senior Civil Construction Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a seasoned Senior Civil Construction Manager to lead high-profile infrastructure and mega-projects in Riyadh. This is a career-defining opportunity to contribute to Saudi Vision...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000070") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000070") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000070") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Document Controller</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a meticulous and organized Document Controller to join our Cairo-based team. This role is pivotal in ensuring the seamless management of project documentation for some of the mos...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Admin</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000064") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000064") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000064") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Project - Senior Electrical Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly experienced Senior Electrical Engineer to join our Project Management team in Riyadh. This role offers the opportunity to lead critical electrical engineering efforts on...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Project Management</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000061") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000061") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000061") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Project - Electrical Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a skilled Project - Electrical Engineer to join our Riyadh-based team, contributing to high-profile infrastructure and construction projects aligned with Saudi Vision 2030. This...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Project Management</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000060") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000060") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000060") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Time Keeper</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Time Keeper in Riyadh and play a vital role in ensuring accurate time management and workforce coordination for some of Saudi Arabia's most iconic construction and infrastructure...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Human Resources</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000059") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000059") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000059") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title"> Procurement Officer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Procurement Officer in Riyadh and play a pivotal role in sourcing and managing critical materials for Saudi Arabia's most iconic construction and infrastructure projects. This is...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Procurement</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000058") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000058") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000058") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Senior Procurement Officer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior Procurement Officer to join our Riyadh-based team. This critical role will oversee procurement strategies for high-profile construction and infrastructure...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Procurement</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000057") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000057") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000057") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Senior Planning Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior Planning Engineer to join our Project Management team in Cairo. This role offers the opportunity to work on transformative infrastructure projects, levera...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Cairo</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 8+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Project Management</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000056") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000056") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000056") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Senior Planning Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Senior Planning Engineer to join our Project Management team in Riyadh. This role offers the opportunity to work on iconic mega-projects aligned with Saudi Visio...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Project Management</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000055") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000055") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000055") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Tax Compliance</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Tax Compliance Specialist in Riyadh and play a pivotal role in ensuring adherence to Saudi tax regulations while contributing to the financial integrity of one of the Kingdom's le...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Finance</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000054") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000054") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000054") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Project - Mechanical Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Project - Mechanical Engineer in Riyadh and play a pivotal role in delivering iconic infrastructure and construction projects. Leverage your expertise to ensure mechanical systems...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Project Management</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000053") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000053") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000053") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Procurement Coordinator</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a detail-oriented Procurement Coordinator to join our Riyadh-based team. This role is pivotal in ensuring the seamless acquisition of materials and services for our iconic constr...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Procurement</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000052") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000052") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000052") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Procurement - Low Current Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Procurement - Low Current Engineer in Riyadh and play a critical role in sourcing and managing cutting-edge low current systems for iconic mega-projects. Be part of a dynamic team...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Procurement</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000051") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000051") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000051") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Mechanical Construction Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Mechanical Construction Manager to lead high-profile projects in Riyadh. Join our team to drive Saudi Vision 2030 initiatives, manage complex mechanical systems, a...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 10+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Mechanical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Project Management</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000050") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000050") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000050") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Health &amp; Safety - Senior Project Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Health & Safety - Senior Project Manager to lead safety initiatives on iconic construction and infrastructure projects in Riyadh. This role is pivotal in ensurin...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Quality &amp; Safety</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000049") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000049") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000049") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Health &amp; Safety - Project Manager</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Health & Safety - Project Manager in Makkah, where you'll lead safety initiatives on iconic construction projects. Drive compliance, foster a safety-first culture, and contribute...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Quality &amp; Safety</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000048") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000048") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000048") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Head of Civil Engineering - Project</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a seasoned Head of Civil Engineering - Project to lead high-impact infrastructure initiatives from our Khobar office. This senior leadership role offers the opportunity to shape...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Khobar</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Project Management</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000047") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000047") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000047") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">GL- Team Leader</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a GL-Team Leader in Riyadh and play a pivotal role in shaping the financial backbone of one of Saudi Arabia's leading construction and engineering firms. Drive excellence in general...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Finance</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000046") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000046") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000046") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Fit Out Project Director</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Fit Out Project Director to lead high-profile commercial and residential fit-out projects in Riyadh. This is a unique opportunity to contribute to Saudi Vision 203...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Project Management</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000045") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000045") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000045") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Civil Foreman</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Civil Foreman to join our dynamic construction team in Riyadh. This is a pivotal role in ensuring the successful execution of large-scale infrastructure and buildi...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000044") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000044") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000044") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Architectural Foreman</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Architectural Foreman to join our dynamic Project Management team in Makkah. This role offers the opportunity to lead on-site architectural execution for high-prof...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 8+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Architecture</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Project Management</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000043") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000043") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000043") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title"> Fit Out Project Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Fit Out Project Manager to lead high-profile interior construction projects in Riyadh. This is a unique opportunity to contribute to iconic developments aligned wi...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Project Management</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000042") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000042") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000042") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">project Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Project Engineer in our Quality & Safety Department in Riyadh. Play a pivotal role in ensuring the highest standards of quality and safety across iconic Saudi Vision 2030 projects...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 1+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Quality &amp; Safety</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000041") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000041") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000041") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Project Accountant</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking experienced Project Accountants to join our Finance team in Riyadh. This role offers the opportunity to work on iconic mega-projects, ensuring financial excellence and compliance...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Accounting</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Finance</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 5 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000040") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000040") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000040") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Treasury Specialist</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a skilled Treasury Specialist to join our Riyadh-based team. This role is pivotal in managing financial operations, ensuring liquidity, and supporting our large-scale constructio...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Finance</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000039") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000039") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000039") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Treasury Specialist</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a skilled Treasury Specialist to join our Finance team in Riyadh. This role offers the opportunity to manage critical treasury operations, optimize cash flow, and contribute to t...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor&#039;s degree in Finance, Accounting, or a related field</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Finance</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000038") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000038") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000038") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Senior Recruitment Specialist</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a dynamic and experienced Senior Recruitment Specialist to join our Human Resources team in Riyadh. This pivotal role will drive talent acquisition strategies, ensuring we attrac...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 7+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor&#039;s degree in Human Resources, Business Administration, or related field</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Human Resources</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000037") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000037") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000037") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Civil Foreman</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Civil Foreman in Makkah and play a pivotal role in delivering world-class construction projects. Leverage your leadership and technical expertise to manage on-site operations, ens...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 8+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Diploma in Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000036") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000036") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000036") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Scaffolding Forman</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Scaffolding Foreman and play a critical role in delivering world-class construction projects in Riyadh. Leverage your expertise in scaffolding operations to ensure safety, complia...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000035") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000035") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000035") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS - Mechanical Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a QS - Mechanical Engineer and play a pivotal role in delivering world-class infrastructure and construction projects in Riyadh. Leverage your expertise in quantity surveying and me...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Mechanical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000034") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000034") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000034") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS - Electrical Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a QS - Electrical Engineer and contribute to high-profile construction and infrastructure projects in Riyadh. Leverage your expertise in electrical systems and quantity surveying to...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000033") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000033") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000033") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QA/QC - Senior Civil Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled QA/QC - Senior Civil Engineer to join our Riyadh-based team. This pivotal role ensures the highest quality standards across our iconic construction and infrastru...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 8+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000032") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000032") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000032") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QA/QC - Senior Architectural Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a QA/QC - Senior Architectural Engineer and play a pivotal role in delivering world-class construction projects in Riyadh. Leverage your expertise in quality assurance and control t...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 10+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Architecture</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000031") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000031") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000031") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QA/QC - Mechanical Inspector</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a QA/QC - Mechanical Inspector in Riyadh and play a pivotal role in ensuring the highest standards of quality and compliance on iconic construction and infrastructure projects. Be p...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Mechanical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000030") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000030") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000030") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS - Senior Mechanical Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Senior Mechanical Engineer (QS) in Makkah, contributing to iconic construction projects across the Kingdom. Leverage your expertise in mechanical systems and quantity surveying to...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 8+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Mechanical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000029") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000029") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000029") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QA/QC - Electrical Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a QA/QC - Electrical Engineer in Makkah and play a pivotal role in ensuring the highest standards of quality and compliance on iconic construction projects. Leverage your expertise...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Electrical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000028") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000028") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000028") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QA/QC - Civil Team Leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled QA/QC - Civil Team Leader to join our Riyadh-based construction team. This pivotal role ensures quality excellence across our iconic projects, aligning with Saud...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000027") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000027") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000027") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QA/QC - Civil Inspector</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a QA/QC - Civil Inspector in Riyadh and play a pivotal role in ensuring the highest quality standards across our iconic construction projects. Leverage your expertise in civil engin...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000026") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000026") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000026") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Projects Maintenance Area Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking experienced Projects Maintenance Area Managers to lead and oversee maintenance operations for high-profile construction and infrastructure projects in Riyadh. Join a dynamic team...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 10+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Mechanical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000024") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000024") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000024") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QA/QC - Architectural Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a QA/QC - Architectural Engineer and play a pivotal role in ensuring the highest standards of quality and compliance across our iconic construction projects in Riyadh. This is your...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000025") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000025") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000025") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QA/QC - Electrical Inspector</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a QA/QC - Electrical Inspector in Riyadh and play a pivotal role in ensuring the highest quality standards on iconic construction and infrastructure projects. Leverage your expertis...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000023") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000023") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000023") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Project - Senior Mechanical Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Senior Mechanical Engineer and play a pivotal role in delivering world-class construction projects in Riyadh. Leverage your expertise to contribute to Saudi Vision 2030 while adva...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000021") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000021") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000021") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Project - Senior Civil Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled and experienced Senior Civil Engineer to lead and manage critical construction projects in Riyadh. This role offers the opportunity to work on iconic mega-projec...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 8+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000020") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000020") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000020") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS - Senior Electrical Engineer</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Senior Electrical Engineer in Riyadh and play a pivotal role in delivering world-class construction projects. Leverage your expertise in electrical systems to contribute to Saudi...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 10+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Electrical Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000019") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000019") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000019") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Land Surveyor Assistant</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Land Surveyor Assistant in Riyadh and play a vital role in supporting our construction projects across the Kingdom. This is an excellent opportunity to contribute to Saudi Vision...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 2+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Diploma in Land Surveying</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000016") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000016") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000016") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">QS - Senior Civil Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking experienced Senior Civil Engineers specializing in Quantity Surveying (QS) to join our dynamic Construction team in Makkah. This is a unique opportunity to contribute to high-pro...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 8+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000015") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000015") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000015") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Procurement - Senior Material Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a highly skilled Procurement - Senior Material Engineer to join our Riyadh team. This pivotal role will oversee material selection, procurement strategies, and compliance for som...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 8+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Procurement</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000014") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000014") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000014") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Procurement - Senior Electrical Engineer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Senior Electrical Engineer to join our Procurement team in Riyadh. This pivotal role involves managing electrical procurement for high-profile construction and inf...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Procurement</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000013") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000013") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000013") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Finance - Administrative Officer</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking a meticulous and organized Finance - Administrative Officer to join our Riyadh-based Finance team. This role is pivotal in ensuring smooth financial operations, compliance with S...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 3+ years experience</span>
                                                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Finance</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000012") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000012") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000012") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Civil Construction Manager</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Civil Construction Manager to lead high-profile projects in Riyadh. This role offers the opportunity to contribute to Saudi Vision 2030 initiatives while managing...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 10+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000011") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000011") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000011") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Land Surveyor</h3>
                            <p class="career-card__desc">Join Partasgen Contracting as a Land Surveyor in Makkah and contribute to transformative construction projects across the Kingdom. Utilize your expertise in surveying to ensure precision and quality in some of S...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Makkah</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Land Surveying or Civil Engineering</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Construction</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000010") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000010") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000010") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                                    <div class="col-lg-6 col-md-6">
                        <div class="career-card">
                            <h3 class="career-card__title">Inventory Team leader</h3>
                            <p class="career-card__desc">Partasgen Contracting is seeking an experienced Inventory Team Leader to join our Procurement Department in Riyadh. This role is pivotal in ensuring efficient inventory management across our diverse construction...</p>
                            <div class="career-card__meta">
                                                                    <span class="career-card__meta-item"><i class="ti-location-pin"></i> Riyadh</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-briefcase"></i> 5+ years experience</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-book"></i> Bachelor of Science in Supply Chain Management</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-layers"></i> Procurement</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-time"></i> Full-Time</span>
                                                                                                    <span class="career-card__meta-item"><i class="ti-calendar"></i> Posted 8 months ago</span>
                                                            </div>
                            <div class="career-card__footer">
                                <a href="{{ url("/career/job-000009") }}" class="career-card__btn career-card__btn--primary">
                                    <i class="ti-eye"></i> View Details
                                </a>
                                <a href="{{ url("/application/job-000009") }}" class="career-card__btn">
                                    <i class="ti-arrow-right"></i> Apply Now
                                </a>
                                <a href="{{ url("/refer-now/job-000009") }}" class="career-card__btn">
                                    <i class="ti-user"></i> Refer Now
                                </a>
                            </div>
                        </div>
                    </div>
                            </div>
            <!--row-->
        </div>
    </section>
@endsection

@section('scripts')
<script>
    var swiper = new Swiper(".groupSwiper", {
        slidesPerView: 3,
        speed: 1500,
        spaceBetween: 0,
        effect: 'slide',
        pagination: {
            el: ".group-pagination",
            clickable: true,
        },
        autoplay: {
            delay: 2500,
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
<script>
    var swiper1 = new Swiper(".meetSwiper", {
        slidesPerView: 3,
        speed: 1500,
        spaceBetween: 0,
        effect: 'slide',
        pagination: {
            el: ".meet-pagination",
            clickable: true,
        },
        autoplay: {
            delay: 2500,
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
<script>
    var lightbox = GLightbox();
    var lightboxVideo = GLightbox({
        selector: '.glightbox3'
    });
</script>
@endsection
