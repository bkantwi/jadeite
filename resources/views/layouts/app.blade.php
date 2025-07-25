<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Basics -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Primary Meta Tags -->
    <title>Jadeite Africa | Smart & Sustainable Facility Management Solutions</title>
    <meta name="title" content="Jadeite Africa | Smart & Sustainable Facility Management Solutions">
    <meta name="description" content="Jadeite Africa provides innovative and eco-friendly facility management, maintenance, and project execution services for businesses across Africa.">
    <meta name="keywords" content="facility management, maintenance, sustainable solutions, operations support, Jadeite Africa, project execution, business support Ghana, eco-friendly services">
    <meta name="author" content="Code Innovatica">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://jadeiteafrica.com/">
    <meta property="og:title" content="Jadeite Africa | Smart & Sustainable Facility Management Solutions">
    <meta property="og:description" content="Transform your business operations with Jadeite’s eco-conscious and tech-driven facility management services across Africa.">
    <meta property="og:image" content="https://jadeiteafrica.com/assets/images/og-image.jpg">

    <!-- Twitter Meta -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="https://jadeiteafrica.com/">
    <meta name="twitter:title" content="Jadeite Africa | Smart & Sustainable Facility Management Solutions">
    <meta name="twitter:description" content="Facility management made smart and sustainable. Partner with Jadeite Africa to future-proof your operations.">
    <meta name="twitter:image" content="https://jadeiteafrica.com/assets/images/twitter-card.jpg">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/favicon.png">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional Styles -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-space-dynamic.css">
    <link rel="stylesheet" href="assets/css/animated.css">
    <link rel="stylesheet" href="assets/css/owl.css">

    <style>
        /* Header Container */
        .site-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e5e5;
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
            font-family: 'Poppins', sans-serif;
        }

        /* Inner Wrapper */
        .header-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }

        /* Logo */
        .site-logo img {
            height: 50px;
            width: auto;
        }

        /* Desktop Navigation */
        .site-nav {
            display: none;
        }

        .nav-list {
            display: flex;
            gap: 2rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-list a {
            text-decoration: none;
            color: #222;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-list a:hover,
        .nav-list a.active {
            color: #105e2d;
        }

        /* Mobile Menu Button */
        .menu-toggle {
            font-size: 1.8rem;
            background: none;
            border: none;
            color: #222;
            display: block;
            cursor: pointer;
        }

        /* Mobile Dropdown */
        .mobile-menu {
            display: none;
            background-color: #ffffff;
            border-top: 1px solid #eee;
        }

        .mobile-menu ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .mobile-menu ul li {
            border-bottom: 1px solid #f1f1f1;
        }

        .mobile-menu ul li a {
            display: block;
            padding: 1rem;
            text-decoration: none;
            color: #222;
            transition: background 0.3s;
        }

        .mobile-menu ul li a:hover,
        .mobile-menu ul li a.active {
            background-color: #f9f9f9;
            color: #105e2d;
        }

        /* Responsive Styles */
        @media (min-width: 768px) {
            .site-nav {
                display: block;
            }

            .menu-toggle {
                display: none;
            }

            .mobile-menu {
                display: none !important;
            }
        }

        footer p {
            margin: 15px 0 25px;
            font-size: 14px;
            text-align: center;
        }

        footer p a {
            color: #2563eb;
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            footer .grid {
                text-align: left;
            }

            footer .grid > div {
                margin-bottom: 20px;
            }

            footer .grid ul {
                padding-left: 0;
            }

            footer .grid img {
                margin-bottom: 10px;
            }
        }
    </style>
</head>

<body>

<!-- ***** Preloader Start ***** -->
<div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
        <span class="dot"></span>
        <div class="dots">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</div>
<!-- ***** Preloader End ***** -->

<!-- ***** New Header Start ***** -->
<header class="site-header">
    <div class="container">
        <div class="header-wrapper">
            <!-- Logo -->
            <a href="/" class="site-logo">
                <img src="/assets/images/nav-logo.png" alt="Jadeite Africa LLC">
            </a>

            <!-- Navigation Links -->
            <nav class="site-nav">
                <ul class="nav-list">
                    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home*') ? 'active' : '' }}">Home</a></li>
                    <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about*') ? 'active' : '' }}">About Us</a></li>
                    <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact*') ? 'active' : '' }}">Contact</a></li>
                </ul>
            </nav>

            <!-- Mobile Toggle Button -->
            <button class="menu-toggle" aria-label="Toggle Menu">
                ☰
            </button>
        </div>
    </div>

    <!-- Mobile Dropdown -->
    <div class="mobile-menu" id="mobileMenu">
        <ul>
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home*') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about*') ? 'active' : '' }}">About Us</a></li>
            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact*') ? 'active' : '' }}">Contact</a></li>
        </ul>
    </div>
</header>
<!-- ***** New Header End ***** -->


@yield('content')

<footer class="bg-gray-50 text-gray-800 py-10 border-t">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 mb-10">
            <!-- Company Info -->
            <div>
                <img src="/assets/images/nav-logo.png" alt="Jadeite Africa LLC" class="h-16 w-auto mb-6">
                <p class="text-sm leading-relaxed">
                    17 Sapele Loop, Kokomlemle, <br>Accra - Ghana.
                </p>
            </div>

            <!-- Navigation Links -->
            <div class="flex justify-between md:justify-around">
                <div>
                    <h4 class="font-semibold mb-2">Company</h4>
                    <ul class="space-y-1 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:underline">Home</a></li>
                        <li><a href="{{ route ('about') }}" class="hover:underline">About Us</a></li>
                        <li><a href="#services" class="hover:underline">Our Services</a></li>
                        <li><a href="#contact" class="hover:underline">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-2">Legal</h4>
                    <ul class="space-y-1 text-sm">
                        <li><a href="{{ route ('privacy-policy') }}" class="hover:underline">Privacy Policy</a></li>
                        <li><a href="{{ route ('terms-of-service') }}" class="hover:underline">Terms of Service</a></li>
                    </ul>
                </div>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="font-semibold mb-2">Contact</h4>
                <ul class="space-y-1 text-sm">
                    <li><a class="hover:underline"><i class="fas fa-envelope mr-2"></i> jadeiteafricaofficial@gmail.com</a></li>
                    <li><a class="hover:underline"><i class="fas fa-phone mr-2"></i> +233 20 932 8348</a></li>
                    <li><a class="hover:underline"><i class="fas fa-phone mr-2"></i> +233 25 788 5778</a></li>
                </ul>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="border-t pt-4 text-center text-sm">
            <p class="mb-1">
                &copy; <script>document.write(new Date().getFullYear());</script>
                <strong>Jadeite Africa</strong>. All Rights Reserved.
            </p>
            <p>
                Powered by <a href="https://codeinnovatica.in" class="text-blue-600 underline">Code Innovatica</a>
            </p>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/owl-carousel.js"></script>
<script src="assets/js/animation.js"></script>
<script src="assets/js/imagesloaded.js"></script>
<script src="assets/js/templatemo-custom.js"></script>
<script src="https://cdn.tailwindcss.com"></script>
<script>
    const toggleBtn = document.querySelector('.menu-toggle');
    const mobileMenu = document.getElementById('mobileMenu');

    toggleBtn.addEventListener('click', () => {
        mobileMenu.style.display = mobileMenu.style.display === 'block' ? 'none' : 'block';
    });
</script>

</body>
</html>
