
@extends('layouts.frontend')

@section('title', 'Our Services – VaxCare')

@section('content')

<main id="main">


<!-- ========== SERVICES HERO ========== -->
<section class="section services-section">
    <div class="container">
        <div class="services-hero-content">

            <div class="services-hero-text">
                <span class="eyebrow">OUR SERVICES</span>

                <h1>Healthcare Management, Made Simpler.</h1>

                <p>
                    From managing children's vaccination information to
                    coordinating appointment requests, VaxCare brings
                    parents, administrators, and healthcare providers
                    together through one connected platform.
                </p>

                <p>
                    Discover how each part of our system works together
                    to make vaccination management more organized,
                    accessible, and convenient.
                </p>

                <a href="#who-we-serve" class="btn btn-primary">
                    Explore Our Services
                </a>
            </div>

            <div class="services-hero-image">
                <img
                    src="{{ asset('assets/images/services/vaxcare-headquarters.png') }}"
                    alt="VaxCare headquarters"
                >
            </div>

        </div>
    </div>
</section>

    


    <!-- ========== SERVICES FOR EACH USER ROLE ========== -->
    <section class="section services-section">
        <div class="container">

            <div class="section-head">
                <span class="eyebrow">WHO WE SERVE</span>
                <h2>One Platform, Three Important Roles</h2>
                <p>
                    Each part of VaxCare has a role in making vaccination
                    management more organized and accessible.
                </p>
            </div>

            <div class="cards">

                <article class="card">
                    <img
                        src="{{ asset('assets/images/services/parents-service.png') }}"
                        alt="Parent managing child's healthcare information"
                        style="width: 100%; height: 210px; object-fit: cover; border-radius: 10px; margin-bottom: 18px;"
                    >

                    <h3>For Parents</h3>
                    <p>
                        Parents can manage their children's information and
                        request vaccination appointments without relying
                        entirely on manual processes.
                    </p>
                    <ul>
                        <li>Create and manage a parent account</li>
                        <li>Add and maintain children's information</li>
                        <li>Submit vaccination appointment requests</li>
                        <li>Check appointment request statuses</li>
                    </ul>
                </article>

                <article class="card">
                    <img
                        src="{{ asset('assets/images/services/admin-service.png') }}"
                        alt="VaxCare administrative staff managing appointments"
                        style="width: 100%; height: 210px; object-fit: cover; border-radius: 10px; margin-bottom: 18px;"
                    >

                    <h3>For Administrators</h3>
                    <p>
                        Administrators help keep the platform organized by
                        managing information and reviewing appointment
                        requests submitted by parents.
                    </p>
                    <ul>
                        <li>Manage parent and hospital information</li>
                        <li>Review incoming appointment requests</li>
                        <li>Approve or reject appointment requests</li>
                        <li>Monitor appointment activity</li>
                    </ul>
                </article>

                <article class="card">
                    <img
                        src="{{ asset('assets/images/services/hospital-service.png') }}"
                        alt="Healthcare professionals at a modern hospital"
                        style="width: 100%; height: 210px; object-fit: cover; border-radius: 10px; margin-bottom: 18px;"
                    >

                    <h3>For Hospitals</h3>
                    <p>
                        Hospitals are included as healthcare providers within
                        the VaxCare system, helping connect appointment
                        requests with healthcare facilities.
                    </p>
                    <ul>
                        <li>Register hospital information</li>
                        <li>Maintain hospital profile details</li>
                        <li>Be associated with vaccination appointments</li>
                        <li>Support a more organized appointment process</li>
                    </ul>
                </article>

            </div>
        </div>
    </section>


   <!-- ========== HOW IT WORKS ========== -->
<section class="section services-section">
    <div class="container">

        <div class="section-head">
            <span class="eyebrow">THE PROCESS</span>
            <h2>How VaxCare Works</h2>
            <p>
                From registering a child to receiving an appointment
                decision, the process is designed to be straightforward.
            </p>
        </div>

        <div class="cards process-cards">

            <article class="card process-card">
                <h3 class="process-step-title">01. Parent Registration</h3>
                <p>
                    Parents create their VaxCare account to access the
                    platform and manage their vaccination activities.
                </p>
            </article>

            <article class="card process-card">
                <h3 class="process-step-title">02. Child Information</h3>
                <p>
                    Parents add their children's details to maintain
                    organized information within their account.
                </p>
            </article>

            <article class="card process-card">
                <h3 class="process-step-title">03. Appointment Request</h3>
                <p>
                    Parents submit a vaccination appointment request
                    with the required vaccination and scheduling details.
                </p>
            </article>

            <article class="card process-card">
                <h3 class="process-step-title">04. Administrative Review</h3>
                <p>
                    The administrator reviews the submitted request
                    and checks the provided information.
                </p>
            </article>

            <article class="card process-card">
                <h3 class="process-step-title">05. Appointment Decision</h3>
                <p>
                    The administrator approves or rejects the request,
                    and the updated status becomes visible to parents.
                </p>
            </article>

            <article class="card process-card">
                <h3 class="process-step-title">06. Healthcare Coordination</h3>
                <p>
                    Approved appointments are associated with the
                    relevant hospital for the next stage of the process.
                </p>
            </article>

        </div>
    </div>
</section>

    <!-- ========== WHY VAXCARE ========== -->
    <section class="section services-section">
        <div class="container">

            <div class="section-head">
                <span class="eyebrow">WHY VAXCARE</span>
                <h2>A More Organized Approach to Vaccination</h2>
                <p>
                    We aim to make vaccination management easier for families
                    while supporting a more structured administrative process.
                </p>
            </div>

            <div class="cards">

                <article class="card">
                    <h3>Organized Information</h3>
                    <p>
                        Keep parent, child, hospital, and appointment
                        information organized within one platform.
                    </p>
                </article>

                <article class="card">
                    <h3>Convenient Requests</h3>
                    <p>
                        Allow parents to submit appointment requests through
                        their accounts instead of relying solely on manual
                        coordination.
                    </p>
                </article>

                <article class="card">
                    <h3>Clear Appointment Status</h3>
                    <p>
                        Give parents visibility into the progress and outcome
                        of their appointment requests.
                    </p>
                </article>

                <article class="card">
                    <h3>Administrative Oversight</h3>
                    <p>
                        Provide administrators with a centralized place to
                        review requests and manage platform information.
                    </p>
                </article>

            </div>
        </div>
    </section>


   <!-- ========== OUR COMMITMENT ========== -->
<section class="section services-section">
    <div class="container">
        <div class="commitment-content">

            <div class="commitment-image">
                <img
                    src="{{ asset('assets/images/services/vaxcare-commitment.png') }}"
                    alt="VaxCare healthcare team"
                >
            </div>

            <div class="commitment-text">
                <span class="eyebrow">OUR COMMITMENT</span>

                <h2>Supporting Better Vaccination Management</h2>

                <p>
                    We believe that managing vaccination information and
                    appointment requests should be clear, accessible, and
                    organized. VaxCare aims to support parents and healthcare
                    providers through a connected digital platform, while
                    helping administrators manage the process responsibly.
                </p>
            </div>

        </div>
    </div>
</section>

</main>

@endsection
