<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="jadeite">
    <meta name="author" content="code innovatica">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <title>Jadeite</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-space-dynamic.css">
    <link rel="stylesheet" href="assets/css/animated.css">
    <link rel="stylesheet" href="assets/css/owl.css">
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

<!-- ***** Header Area Start ***** -->
<header class="header-area header-sticky wow slideInDown" data-wow-duration="0.75s" data-wow-delay="0s">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <!-- ***** Logo Start ***** -->
                    <a href="/" class="logo">
                        <img src="/assets/images/nav-logo.png" alt="Jadeite Africa LLC" class="h-14 w-auto mb-4">
                    </a>
                    <!-- ***** Logo End ***** -->
                    <!-- ***** Menu Start ***** -->
                    <ul class="nav">
                        <li class="scroll-to-section">
                            <a href="{{ route('home') }}" class="{{ request()->routeIs('home*') ? 'active' : '' }}">Home</a>
                        </li>
                        <li class="scroll-to-section">
                            <a href="{{ route('about') }}" class="{{ request()->routeIs('about*') ? 'active' : '' }}">About Us</a>
                        </li>
                        <li class="scroll-to-section"><a href="#services">Services</a></li>
                        <li class="scroll-to-section"><a href="#blog">Blog</a></li>
                        <li class="scroll-to-section"><div class="main-red-button"><a href="#contact">Contact Now</a></div></li>
                    </ul>
                    <a class='menu-trigger'>
                        <span>Menu</span>
                    </a>
                    <!-- ***** Menu End ***** -->
                </nav>
            </div>
        </div>
    </div>
</header>
<!-- ***** Header Area End ***** -->

@yield('content')

<footer class="bg-gray-50 text-gray-800 py-10 border-t">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-8">

            <!-- Company Info -->
            <div class="md:w-1/3 text-left">
                <img src="/assets/images/nav-logo.png" alt="Jadeite Africa LLC" class="h-12 w-auto mb-4">

                <p class="text-sm leading-relaxed">
                    Jadeite Africa provides smart, sustainable facility management solutions, empowering businesses with seamless operations, maintenance, and project execution.
                </p>

                <div class="flex justify-start gap-4 mt-4 text-xl">
                    <a href="#"><i class="fab fa-x-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="md:w-1/3 flex justify-around">
                <div>
                    <h4 class="font-semibold mb-3">Company</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:underline">Home</a></li>
                        <li><a href="{{ route ('about') }}" class="hover:underline">About Us</a></li>
                        <li><a href="#services" class="hover:underline">Our Services</a></li>
                        <li><a href="#contact" class="hover:underline">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-3">Legal</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route ('privacy-policy') }}" class="hover:underline">Privacy Policy</a></li>
                        <li><a href="{{ route ('terms-of-service') }}" class="hover:underline">Terms of Service</a></li>
                    </ul>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="md:w-1/3 text-left">
                <h4 class="font-semibold mb-3">Contact</h4>
                <ul class="space-y-2 text-sm">
                    <li><a class="hover:underline"><i class="fas fa-envelope mr-2"></i> jadeiteafricaofficial@gmail.com</a></li>
                    <li><a class="hover:underline"><i class="fas fa-phone mr-2"></i> +233 20 932 8348</a></li>
                </ul>
            </div>


        </div>

        <!-- Footer Bottom -->
        <div class="row mt-4">
            <div class="col-md-12 text-center">
                <p class="mb-0">
                    &copy; <script>document.write(new Date().getFullYear());</script> <strong>Jadeite Africa</strong>. All Rights Reserved.<br>
                    Powered by <a href="https://codeinnovatica.in" class="text-decoration-none">Code Innovatica</a>
                </p>
            </div>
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

</body>
</html>
