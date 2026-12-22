<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Jadeite Africa delivers reliable facility management, building maintenance and operational solutions for businesses across Africa.">
    <meta name="theme-color" content="#0d5633">
    <title>Jadeite Africa | Facility Management, Delivered Better</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="{{ url('/') }}" aria-label="Jadeite Africa home">
            <img src="{{ asset('images/logo.png') }}" alt="Jadeite Africa">
        </a>

        <nav class="desktop-nav" id="primary-navigation" aria-label="Main navigation">
            <a class="nav-link" href="{{ url('/') }}">Home</a>
            <a class="nav-link" href="{{ route('about') }}">About</a>
            <a class="nav-link" href="#services">Services</a>
            <a class="nav-link" href="#why-us">Why Jadeite</a>
            <a class="nav-link" href="{{ route('contact') }}">Contact</a>
            <a class="mobile-contact" href="{{ route('contact') }}">Request a consultation</a>
        </nav>

        <a class="nav-cta" href="{{ route('contact') }}">
            Let's talk
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M5 12h14M13 5l7 7-7 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>

        <button class="menu-toggle" type="button" aria-label="Open navigation menu"
                aria-controls="primary-navigation" aria-expanded="false">
            <svg class="menu-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        </button>
    </div>
</header>

<main>

    @yield('content')

</main>

<!-- =========================================
         FOOTER
    ========================================= -->
<footer class="site-footer" id="contact">

    <div class="footer-main">
        <div class="footer-container">

            <!-- Brand and introduction -->
            <div class="footer-brand-column">
                <a href="{{ url('/') }}" class="footer-logo">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="Jadeite Africa Limited">
                </a>

                <p class="footer-description">
                    Your trusted partner in comprehensive and efficient
                    facility management. We help organisations create
                    safer, cleaner and better-managed spaces.
                </p>

{{--                <div class="footer-socials">--}}
{{--                    <!-- Replace # with the company's actual social links -->--}}
{{--                    <a href="#" aria-label="Facebook">f</a>--}}
{{--                    <a href="#" aria-label="Instagram">ig</a>--}}
{{--                    <a href="#" aria-label="LinkedIn">in</a>--}}
{{--                </div>--}}
            </div>

            <!-- Address -->
            <div class="footer-column">
                <h3>Our office</h3>

                <div class="footer-contact-item">
                    <span class="footer-contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"
                                  stroke="currentColor" stroke-width="1.7"/>
                            <circle cx="12" cy="10" r="2.5"
                                    stroke="currentColor" stroke-width="1.7"/>
                        </svg>
                    </span>

                    <address>
                        17 Sapele Loop,<br>
                        Kokomlemle,<br>
                        Accra, Ghana.
                    </address>
                </div>
            </div>

            <!-- Contact information -->
            <div class="footer-column">
                <h3>Contact us</h3>

                <div class="footer-contact-list">

                    <a href="tel:+233257885778" class="footer-contact-item">
                        <span class="footer-contact-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M6.5 3.5h3l1.5 4-2 1.5a15 15 0 0 0 6 6l1.5-2 4 1.5v3c0 1.1-.9 2-2 2C10 19.5 4.5 14 4.5 5.5c0-1.1.9-2 2-2Z"
                                      stroke="currentColor" stroke-width="1.6"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span>+233 25 788 5778</span>
                    </a>

                    <a href="tel:+233209328348" class="footer-contact-item">
                        <span class="footer-contact-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M6.5 3.5h3l1.5 4-2 1.5a15 15 0 0 0 6 6l1.5-2 4 1.5v3c0 1.1-.9 2-2 2C10 19.5 4.5 14 4.5 5.5c0-1.1.9-2 2-2Z"
                                      stroke="currentColor" stroke-width="1.6"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span>+233 20 932 8348</span>
                    </a>

                    <a href="mailto:jadeiteafrica@gmail.com"
                       class="footer-contact-item">
                        <span class="footer-contact-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="5" width="18" height="14"
                                      rx="2" stroke="currentColor"
                                      stroke-width="1.7"/>
                                <path d="m4 7 8 6 8-6"
                                      stroke="currentColor" stroke-width="1.7"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span>jadeiteafrica@gmail.com</span>
                    </a>

                </div>
            </div>

            <!-- Quick links -->
            <div class="footer-column footer-links-column">
                <h3>Explore</h3>

                <nav class="footer-links" aria-label="Footer navigation">
                    <a href="{{ url('/') }}">Home</a>
                    <a href="#services">Our services</a>
                    <a href="{{ route('about') }}">About us</a>
                    <a href="#why-us">Why Jadeite</a>
                    <a href="#faq">FAQs</a>
                    <a href="{{ route('contact') }}">Contact</a>
                </nav>
            </div>

            <!-- Newsletter -->
            <div class="footer-newsletter">
                <span class="newsletter-label">STAY CONNECTED</span>
                <h3>Insights for better-managed spaces.</h3>

                <p>
                    Get occasional updates, company news and useful
                    facility management insights.
                </p>

                <form class="newsletter-form" action="#" method="POST">
                    <label for="newsletter-email" class="visually-hidden">
                        Email address
                    </label>

                    <div class="newsletter-input-wrap">
                        <input
                            type="email"
                            id="newsletter-email"
                            name="email"
                            placeholder="Your email address"
                            autocomplete="email"
                            required
                        >

                        <button type="submit" aria-label="Subscribe to newsletter">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M4 12h16M13 5l7 7-7 7"
                                      stroke="currentColor" stroke-width="1.8"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>

                    <small class="newsletter-feedback" aria-live="polite"></small>
                </form>
            </div>

        </div>
    </div>

    <!-- Footer bottom -->
    <div class="footer-bottom">
        <div class="footer-bottom-container">
            <p>
                &copy; {{ date('Y') }} Jadeite Africa Limited.
                All rights reserved. Made by  <a href="https://codeinnovatica.in" target="_blank"><u><strong>Code Innovatica</strong></u></a>
            </p>

            <div class="footer-bottom-links">
                <a href="#">Privacy policy</a>
                <span></span>
                <a href="#">Terms of use</a>
            </div>

            <a href="#top" class="back-to-top">
                Back to top
                <span aria-hidden="true">↑</span>
            </a>
        </div>
    </div>

</footer>

<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>

