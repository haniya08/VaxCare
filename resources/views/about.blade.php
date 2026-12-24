@extends('layouts.frontend')

@section('title', 'About Us | VaxCare')

@section('content')

<main id="main" class="about-page">
    
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>About Us | VaxCare</title>
    <meta name="description" content="Learn about VaxCare, our vision, and how we aim to make vaccination management simpler and more accessible.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600&display=swap" rel="stylesheet">

 <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/frontend-main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/about.css') }}">
</head>

<body>
    <a class="skip-link" href="#main">Skip to content</a>

   

    <main id="main" class="about-page">

        <!-- ABOUT HERO -->
        <section class="about-hero">
            <div class="container">
                <p class="eyebrow">GET TO KNOW VAXCARE</p>
                <h1>Making Every Vaccination Opportunity Count.</h1>
                <p>
                    We believe that accessing and managing vaccination services
                    should be simpler, more organized, and more convenient for
                    every parent and healthcare provider.
                </p>
            </div>
        </section>

        <!-- ABOUT VAXCARE -->
        <section class="section">
            <div class="container about-intro">
                <div>
                    <p class="eyebrow">WHO WE ARE</p>
                    <h2>About VaxCare</h2>
                </div>

                <p>
                    VaxCare is a digital vaccination management platform
                    designed to make vaccination services more accessible
                    and organized. It provides a central place where parents
                    can register their children's information and request
                    vaccination appointments, while healthcare providers
                    can manage appointment requests more efficiently.
                </p>
            </div>
        </section>

        <!-- THE PROBLEM -->
        <section class="section section-soft">
            <div class="container about-content-grid">
                <div class="about-text">
                    <p class="eyebrow">THE CHALLENGE</p>
                    <h2>The Problem</h2>
                    <p>
                        Traditional vaccination services often depend on
                        manual processes, physical visits, and coordination
                        between different locations. This can take time and
                        make it difficult for parents to keep track of their
                        children's vaccination needs.
                    </p>
                    <p>
                        Due to personal circumstances, accessibility issues,
                        or delays in coordination, some children may miss
                        their scheduled vaccinations. Missing these
                        opportunities can leave children vulnerable to
                        preventable diseases.
                    </p>
                </div>

                <div class="about-highlight">
                    <span class="about-number">01</span>
                    <h3>A gap in coordination</h3>
                    <p>
                        Manual processes can make vaccination information
                        harder to organize and appointment coordination
                        more time-consuming.
                    </p>
                </div>
            </div>
        </section>

        <!-- THE SOLUTION -->
        <section class="section">
            <div class="container about-content-grid">
                <div class="about-highlight">
                    <span class="about-number">02</span>
                    <h3>A simpler digital approach</h3>
                    <p>
                        One central platform for child information,
                        appointment requests, and better coordination
                        between parents and healthcare providers.
                    </p>
                </div>

                <div class="about-text">
                    <p class="eyebrow">OUR APPROACH</p>
                    <h2>The Solution</h2>
                    <p>
                        VaxCare aims to transform the traditional manual
                        process into a more organized e-vaccination
                        management system. Parents can register their
                        children's information through the website and
                        request appointments online.
                    </p>
                    <p>
                        This gives children who may have missed previous
                        vaccination opportunities another way to access
                        vaccination services. It also helps reduce manual
                        coordination, save time, and improve the overall
                        management of vaccination appointments.
                    </p>
                </div>
            </div>
        </section>

        <!-- VISION AND MISSION -->
        <section class="section section-soft">
            <div class="container">
                <div class="section-head">
                    <p class="eyebrow">WHAT DRIVES US</p>
                    <h2>Our Vision & Mission</h2>
                    <p>
                        Building a more accessible and organized
                        vaccination management experience.
                    </p>
                </div>

                <div class="cards">
                    <article class="card">
                        <div class="about-card-icon">✦</div>
                        <h3>Our Vision</h3>
                        <p>
                            To make vaccination services easier to access
                            by creating a digital platform that helps
                            children receive essential vaccinations
                            without unnecessary delays.
                        </p>
                    </article>

                    <article class="card">
                        <div class="about-card-icon">✓</div>
                        <h3>Our Mission</h3>
                        <p>
                            To simplify vaccination management by
                            connecting parents and healthcare providers
                            through an organized, convenient, and
                            accessible digital system.
                        </p>
                    </article>
                </div>
            </div>
        </section>

    </main>

   

    <script>
        const navToggle = document.getElementById('navToggle');
        const navMenu = document.getElementById('navMenu');

        if (navToggle && navMenu) {
            navToggle.addEventListener('click', () => {
                const isOpen = navToggle.getAttribute('aria-expanded') === 'true';
                navToggle.setAttribute('aria-expanded', String(!isOpen));
                navMenu.classList.toggle('open');
            });
        }

        document.getElementById('year').textContent = new Date().getFullYear();
    </script>
</body>
</html>
</main>

@endsection