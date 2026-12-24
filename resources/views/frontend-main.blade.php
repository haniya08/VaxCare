@extends('layouts.frontend')

@section('title', 'About Us | VaxCare')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>VaxCare – Vaccination Management System</title>
  <meta name="description" content="VaxCare brings parents and healthcare providers together through a simpler, more organized vaccination management experience.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600&display=swap" rel="stylesheet">

  {{-- Isolated landing-page stylesheet: does not touch dashboard styles --}}
  <link rel="stylesheet" href="{{ asset('assets/css/frontend-main.css') }}">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

 



  <main id="main">
    <!-- ========== HERO ========== -->
    <section class="hero" id="home">
      <div class="container hero-grid">
        <div class="hero-copy">
          <p class="eyebrow">SMARTER VACCINATION MANAGEMENT</p>
          <h1>Better Care Starts With Every Vaccination.</h1>
          <p class="lead">VaxCare brings parents and healthcare providers together through a simpler, more organized vaccination management experience.</p>
          <div class="hero-cta">
           <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Get Started</a>
            <a href="#about" class="btn btn-secondary btn-lg">Learn More</a>
          </div>
        </div>

        <!-- Illustrative visual: a simplified vaccination record, built in HTML/CSS -->
        <div class="hero-visual" aria-hidden="true">
          <div class="record-card">
            <div class="record-head">
              <div class="avatar">
                <svg viewBox="0 0 40 40"><circle cx="20" cy="15" r="7" fill="#fff"/><path d="M6 36c0-8 6-12 14-12s14 4 14 12" fill="#fff"/></svg>
              </div>
              <div>
                <strong>Child profile</strong>
                <span>Vaccination record</span>
              </div>
              <span class="chip chip-ok">Organized</span>
            </div>
            <ul class="record-list">
              <li><span class="dot dot-ok"></span><div><strong>Vaccination completed</strong><span>Recorded</span></div></li>
              <li><span class="dot dot-warn"></span><div><strong>Appointment requested</strong><span>Awaiting hospital response</span></div></li>
              <li><span class="dot dot-blue"></span><div><strong>Appointment tracking</strong><span>Parent and hospital view</span></div></li>
            </ul>
          </div>
          <div class="float-card">
            <svg viewBox="0 0 24 24"><path d="M12 3 5 5.8v5.4c0 4.2 2.9 7.4 7 9.3 4.1-1.9 7-5.1 7-9.3V5.8L12 3Z" fill="#0f766e"/><path d="m8.8 12 2.2 2.2 4.2-4.4" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>Hospital-ready</span>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== ABOUT ========== -->
    <section class="section section-soft" id="about">
      <div class="container">
        <div class="section-head">
          <h2>Making Vaccination Management Simpler.</h2>
          <p>VaxCare is designed to simplify how vaccination information and appointments are managed. By connecting parents with healthcare providers, the platform helps make vaccination coordination more accessible, organized, and convenient.</p>
        </div>

        <div class="cards">
          <article class="card">
            <div class="icon-wrap">
              <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2"/><path d="M3.5 19c0-3.2 2.4-5.2 5.5-5.2s5.5 2 5.5 5.2"/><circle cx="17.5" cy="9.5" r="2.4"/><path d="M16.5 14.2c2.4 0 4 1.5 4 4"/></svg>
            </div>
            <h3>For Parents</h3>
            <ul>
              <li>Manage children's profiles.</li>
              <li>Request vaccination appointments.</li>
              <li>Keep vaccination information organized.</li>
            </ul>
          </article>

          <article class="card">
            <div class="icon-wrap">
              <svg viewBox="0 0 24 24"><rect x="4" y="3.5" width="16" height="17" rx="2.5"/><path d="M12 8v6M9 11h6"/><path d="M9 20.5v-3h6v3"/></svg>
            </div>
            <h3>For Hospitals</h3>
            <ul>
              <li>Manage appointment requests.</li>
              <li>Access relevant patient and appointment information.</li>
              <li>Improve vaccination coordination.</li>
            </ul>
          </article>

          <article class="card">
            <div class="icon-wrap">
              <svg viewBox="0 0 24 24"><rect x="4" y="4" width="7" height="7" rx="1.8"/><rect x="13" y="4" width="7" height="7" rx="1.8"/><rect x="4" y="13" width="7" height="7" rx="1.8"/><rect x="13" y="13" width="7" height="7" rx="1.8"/></svg>
            </div>
            <h3>Organized Management</h3>
            <ul>
              <li>Centralized information.</li>
              <li>Easier appointment tracking.</li>
              <li>A more structured vaccination management process.</li>
            </ul>
          </article>
        </div>
      </div>
    </section>

<!-- ========== FAQ SECTION ========== -->
<section class="section faq-section" id="faq">
    <div class="container">

        <div class="section-head">
            <span class="eyebrow">FAQs</span>
            <h2>Frequently Asked Questions</h2>
            <p>Find answers to common questions about using VaxCare.</p>
        </div>

        <div class="faq-list">

            <details class="faq-item">
                <summary>What is VaxCare?</summary>
                <p>
                    VaxCare is an online vaccination management system designed
                    to help parents manage their children's vaccination
                    information and request vaccination appointments.
                </p>
            </details>

            <details class="faq-item">
                <summary>Who can use VaxCare?</summary>
                <p>
                    VaxCare is designed for parents who want to manage their
                    children's vaccination records and registered healthcare
                    providers who manage vaccination appointments.
                </p>
            </details>

            <details class="faq-item">
                <summary>How can I register my child?</summary>
                <p>
                    Create a parent account, log in to your dashboard, and add
                    your child's information through the child management
                    section.
                </p>
            </details>

            <details class="faq-item">
                <summary>Can I book vaccination appointments online?</summary>
                <p>
                    Yes. Parents can submit vaccination appointment requests
                    through their dashboard by selecting the required
                    information.
                </p>
            </details>

            <details class="faq-item">
                <summary>Are appointments automatically approved?</summary>
                <p>
                    No. Appointment requests are reviewed before approval.
                    Their status is updated once the review process is complete.
                </p>
            </details>

            <details class="faq-item">
                <summary>Can I track my appointment status?</summary>
                <p>
                    Yes. You can check your appointment status from your
                    dashboard, including whether a request is pending,
                    approved, or rejected.
                </p>
            </details>

        </div>
    </div>
</section>
    
<!-- ========== CONTACT ========== -->
<section class="section" id="contact">
    <div class="container contact-grid">

        <!-- Contact Information -->
        <div class="contact-info">

            <h2>Let's Stay Connected.</h2>

            <p>
                Have questions about VaxCare?
                We'd be happy to hear from you.
            </p>

            <dl class="info-list">

                <div class="info-item">
                    <dt>Email</dt>
                    <dd>
                        <a href="mailto:VaxCare.pk@gmail.com">
                            VaxCare.pk@gmail.com
                        </a>
                    </dd>
                </div>
                <div class="info-item">
              <dt>Phone</dt>
              <dd>[ +92 335 5887799 ]</dd>
            </div>
            <div class="info-item">
              <dt>Location</dt>
              <dd>[ Karachi, Pakistan ]</dd>
            </div>

            </dl>

        </div>


        <!-- Contact Form -->
        
<form action="https://api.web3forms.com/submit" method="POST">
    <!-- Web3Forms Settings -->
    <input type="hidden" name="access_key" value="af458ef0-f3a2-40b0-93f2-78877e5abe77">
    <input type="hidden" name="subject" value="New VaxCare Website Enquiry">

    <!-- Spam Protection -->
    <input type="checkbox" name="botcheck" style="display:none">

            <!-- Form Feedback -->
            <p class="form-note"
               id="formNote"
               role="status"
               aria-live="polite"></p>


            <!-- Full Name -->
            <div class="field">

                <label for="name">Full Name</label>

                <input type="text"
                       id="name"
                       name="name"
                       autocomplete="name"
                       required>

                <small class="error"
                       id="name-error"
                       role="alert"></small>

            </div>


            <!-- Email Address -->
            <div class="field">

                <label for="email">Email Address</label>

                <input type="email"
                       id="email"
                       name="email"
                       autocomplete="email"
                       required>

                <small class="error"
                       id="email-error"
                       role="alert"></small>

            </div>


            <!-- Subject -->
            <div class="field">

                <label for="subject">Subject</label>

                <input type="text"
                       id="subject"
                       name="subject"
                       required>

                <small class="error"
                       id="subject-error"
                       role="alert"></small>

            </div>


            <!-- Message -->
            <div class="field">

                <label for="message">Message</label>

                <textarea id="message"
                          name="message"
                          rows="5"
                          required></textarea>

                <small class="error"
                       id="message-error"
                       role="alert"></small>

            </div>


            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary btn-lg">
                Send Message
            </button>

        </form>

    </div>
</section>

  </main>

  

  <script src="{{ asset('assets/js/frontend-main.js') }}"></script>
</body>
</html>

@endsection
