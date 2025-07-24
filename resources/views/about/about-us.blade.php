@extends('layouts.app')

<!-- In your layout's head -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

<style>
    /*First Section*/
    .about-section {
        padding: 100px 0;
        background-color: #0c4128;
        padding-left: 15px;
    }

    .about-content {
        max-width: 850px;
        margin: 0 auto;
        text-align: left;
    }

    .about-label {
        text-transform: uppercase;
        font-size: 14px;
        color: #cde3d4;
        font-weight: 600;
        display: block;
        margin-bottom: 15px;
    }

    .about-heading {
        font-size: 42px;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.3;
        margin-bottom: 25px;
    }

    .about-description {
        font-size: 17px;
        color: #ffffff;
        line-height: 1.8;
    }

    @media (max-width: 768px) {
        .about-heading {
            font-size: 30px;
        }

        .about-description {
            font-size: 15px;
        }
    }
    /*End of first section*/

    /*start of second section*/
    .mission-section {
        padding: 100px 0;
        background-color: #fff;
    }

    .mission-image-container {
        max-height: 500px;
        overflow: hidden;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .mission-image-container img {
        width: 100%;
        height: auto;
        display: block;
    }

    .rounded-borders-md {
        border-radius: 12px;
    }

    .mission-text {
        padding-left: 30px;
    }

    .mission-title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 20px;
        color: #111;
    }

    .mission-text p {
        font-size: 16px;
        line-height: 1.7;
        color: #555;
        margin-bottom: 15px;
    }

    @media (max-width: 767px) {
        .mission-text {
            padding-left: 0;
            padding-top: 30px;
        }
    }
    /*End of second section*/

    /* Start of enhanced values section */
    /* Polished Values Section – visually consistent with testimonial block */
    .values-section {
        padding: 100px 0;
        background-color: #f7f3ed; /* same beige tone as testimonial section */
        position: relative;
    }

    .values-section::after {
        content: '';
        position: absolute;
        bottom: -40px;
        left: 0;
        width: 100%;
        height: 80px;
        background: url('/assets/images/wave-divider.svg') no-repeat bottom center;
        background-size: cover;
    }

    .values-title {
        font-size: 36px;
        font-weight: 800;
        color: #6a4d1f; /* soft brown-gold, consistent with testimonial heading */
        text-align: center;
        margin-bottom: 10px;
    }

    .values-subtitle {
        font-size: 17px;
        color: #7a6c5f; /* subtle, neutral subtitle tone */
        max-width: 720px;
        margin: 0 auto 50px;
        text-align: center;
    }

    .value-card {
        background-color: #ffffff;
        border-radius: 16px;
        padding: 30px 24px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        height: 100%;
        text-align: left;
        transition: all 0.3s ease;
        border: none;
    }

    .value-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
    }

    .value-card i {
        font-size: 26px;
        color: #105e2d;
        margin-bottom: 14px;
        display: inline-block;
    }

    .value-card h5 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 10px;
        color: #3b3b3b;
    }

    .value-card p {
        font-size: 15.5px;
        color: #5c5c5c;
        line-height: 1.6;
        margin-bottom: 0;
    }

    @media (min-width: 1200px) {
        .values-title {
            font-size: 40px;
        }

        .values-subtitle {
            font-size: 18px;
        }

        .value-card p {
            font-size: 16px;
        }
    }
    /* End of enhanced values section */
</style>

@section('content')

    <section id="about" class="about-section">
        <div class="about-wrapper">
            <div class="about-content animate__animated animate__fadeInUp">
                <small class="about-label">WHO WE ARE</small>
                <h1 class="about-heading">
                    We’re redefining facility management in Africa with smart, sustainable solutions.
                </h1>
                <p class="about-description">
                    Jadeite Africa empowers businesses with efficient maintenance, operations, and project delivery services across commercial, industrial, healthcare, and educational sectors.
                </p>
            </div>
        </div>
    </section>

    <section id="mission" class="mission-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6 mb-4 mb-lg-0">
                    <div class="mission-image-container">
                        <img src="{{ asset('assets/images/about1.jpg') }}" alt="Jadeite Africa Technician" class="img-fluid rounded-borders-md">
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="mission-text animate__animated animate__fadeInRight">
                        <h2 class="mission-title">Our Mission.</h2>
                        <p>
                            At Jadeite Africa, our mission is to deliver smart, sustainable facility management solutions that help businesses thrive.
                        </p>
                        <p>
                            We specialize in maintaining, operating, and upgrading buildings to ensure efficiency, safety, and long-term value. Whether it's a corporate office, industrial plant, hospital, or school, our tailored services are designed to meet the unique needs of each sector.
                        </p>
                        <p>
                            Backed by an experienced team and a proactive mindset, we strive to redefine how spaces are managed, making operations seamless, sustainable, and cost-effective.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="values" class="values-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="values-title">Our Values.</h2>
                <p class="values-subtitle">
                    Our core values shape every service we deliver guiding how we operate, serve, and grow at Jadeite Africa.
                </p>
            </div>

            <div class="row gy-4">
                <!-- Value 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="value-card">
                        <i class="fas fa-star"></i>
                        <h5>Excellence in Service</h5>
                        <p>We commit to consistent, high-quality service delivery with professionalism and precision.</p>
                    </div>
                </div>

                <!-- Value 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="value-card">
                        <i class="fas fa-leaf"></i>
                        <h5>Sustainability</h5>
                        <p>We prioritize environmentally conscious practices in every project we manage.</p>
                    </div>
                </div>

                <!-- Value 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="value-card">
                        <i class="fas fa-shield-alt"></i>
                        <h5>Integrity</h5>
                        <p>We build trust through transparency, honesty, and a strong ethical foundation.</p>
                    </div>
                </div>

                <!-- Value 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="value-card">
                        <i class="fas fa-lightbulb"></i>
                        <h5>Innovation</h5>
                        <p>We use smart tools and evolving technology to improve how facilities are managed.</p>
                    </div>
                </div>

                <!-- Value 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="value-card">
                        <i class="fas fa-clipboard-check"></i>
                        <h5>Proactive Leadership</h5>
                        <p>We anticipate needs, prevent problems, and act swiftly to support our clients’ goals.</p>
                    </div>
                </div>

                <!-- Value 6 -->
                <div class="col-md-6 col-lg-4">
                    <div class="value-card">
                        <i class="fas fa-users"></i>
                        <h5>Client-Centered Approach</h5>
                        <p>We tailor every solution to your specific needs and strive to exceed expectations.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

{{--    <section id="team" class="team section">--}}
{{--        <div class="container">--}}
{{--            <br><br><br>--}}
{{--            <div class="section-header text-center mb-5">--}}
{{--                <h2 class="section-title">Meet the Jadeite Africa Family</h2>--}}
{{--                <p class="section-subtitle">We have an entire team dedicated to your success and satisfaction</p>--}}
{{--            </div>--}}

{{--            <div class="row gy-4">--}}
{{--                @foreach ($teams as $team)--}}
{{--                    <div class="col-6 col-md-3 d-flex align-items-stretch">--}}
{{--                        <div class="team-member">--}}
{{--                            <div class="member-img">--}}
{{--                                <img src="{{ asset('storage/' . $team->image) }}" alt="{{ $team->title }}" class="img-fluid">--}}
{{--                            </div>--}}
{{--                            <div class="member-info">--}}
{{--                                <h4>{{ $team->name }}</h4>--}}
{{--                                <span>{{ $team->title }}</span>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                @endforeach--}}
{{--            </div>--}}

{{--        </div>--}}
{{--    </section>--}}

@endsection
