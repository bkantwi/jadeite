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
            <a class="nav-link" href="#about">About</a>
            <a class="nav-link" href="#services">Services</a>
            <a class="nav-link" href="#why-us">Why Jadeite</a>
            <a class="nav-link" href="#contact">Contact</a>
            <a class="mobile-contact" href="#contact">Request a consultation</a>
        </nav>

        <a class="nav-cta" href="#contact">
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

<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>

