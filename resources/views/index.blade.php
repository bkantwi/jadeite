@extends('layouts.app')
@section('content')
    <style>
        @media (max-width: 768px) {
            .main-banner {
                padding: 100px 0px 30px 0px;
            }

            .main-banner .left-content h2 {
                font-size: 35px;
                line-height: 1.3;
            }

            .about-us {
                padding: 60px 0px 60px 0px;
            }
        }

        .main-banner {
            margin-top: 30px !important;
            padding-top: 0 !important;
        }

        /*Contact style*/
        .testimonials {
            padding: 80px 0;
            background-color: #f7f3ec; /* Soft beige based on #946e22 */
        }

        .testimonials .section-title {
            font-size: 32px;
            font-weight: 700;
            color: #222;
            margin-bottom: 10px;
        }

        .testimonials .section-subtitle {
            font-size: 16px;
            color: #666;
        }

        .testimonial-card {
            background: #ffffff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            text-align: left;
        }

        .testimonial-card p {
            font-style: italic;
            font-size: 16px;
            line-height: 1.6;
            color: #333;
        }

        .testimonial-card h5 {
            margin-top: 20px;
            font-size: 18px;
            font-weight: 600;
            color: #946e22;
        }

        .testimonial-card span {
            display: block;
            font-size: 14px;
            color: #888;
        }
    </style>

    <!-- HERO SECTION -->
    <div class="main-banner wow fadeIn" id="top" data-wow-duration="1s" data-wow-delay="0.5s">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-6 align-self-center">
                            <div class="left-content header-text wow fadeInLeft" data-wow-duration="1s" data-wow-delay="1s">
                                <h6>Welcome to Jadeite Africa</h6>
                                <h2>Your Partner in <em>Comprehensive</em> &amp; <span>Efficient</span> Facility Management</h2>
                                <p>At Jadeite Africa, we ensure your buildings run efficiently and effectively. From maintenance and operations to sustainability and project management — we’re your trusted partner in facility solutions.</p>
                                <form id="search">
                                    <fieldset>
                                        <!-- The button element is removed. -->
                                        <!-- The 'main-button' class is applied directly to the anchor tag. -->
                                        <a href="#contact" class="main-button">Get in touch</a>
                                    </fieldset>
                                </form>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="right-image wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                                <img src="assets/images/landing_page.png" alt="Facility Management" class="w-full h-auto object-cover rounded-3xl">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ABOUT SECTION -->
    <div id="about" class="about-us section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="left-image wow fadeIn" data-wow-duration="1s" data-wow-delay="0.2s">
                        <img src="assets/images/about-left-image.png" alt="Facility Expert">
                    </div>
                </div>
                <div class="col-lg-8 align-self-center">
                    <div class="services">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.3s">
                                    <div class="icon">
                                        <img src="assets/images/service-icon-01.png" alt="Maintenance Icon">
                                    </div>
                                    <div class="right-text">
                                        <h4>Building Maintenance</h4>
                                        <p>Plumbing, HVAC, electricals, welding, painting & more.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.5s">
                                    <div class="icon">
                                        <img src="assets/images/service-icon-02.png" alt="Operations Icon">
                                    </div>
                                    <div class="right-text">
                                        <h4>Operations Management</h4>
                                        <p>Security, janitorial and day-to-day facility operations.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.7s">
                                    <div class="icon">
                                        <img src="assets/images/service-icon-03.png" alt="Sustainability Icon">
                                    </div>
                                    <div class="right-text">
                                        <h4>Sustainability Solutions</h4>
                                        <p>Energy efficiency, fumigation, waste management & eco-friendly strategies.</p>
                                    </div>
                                </div>
                            </div>
{{--                            <div class="col-lg-6">--}}
{{--                                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.9s">--}}
{{--                                    <div class="icon">--}}
{{--                                        <img src="assets/images/service-icon-04.png" alt="Project Management Icon">--}}
{{--                                    </div>--}}
{{--                                    <div class="right-text">--}}
{{--                                        <h4>Project Management</h4>--}}
{{--                                        <p>We oversee construction, renovations, and capital projects from start to finish.</p>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
                            <div class="col-lg-6">
                                <div class="item wow fadeIn" data-wow-duration="1s" data-wow-delay="0.9s">
                                    <p></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- INDUSTRIES SECTION -->
    <div id="services" class="our-services section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 align-self-center wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.2s">
                    <div class="left-image">
                        <img src="assets/images/services-left-image.png" alt="Industries Served">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.2s">
                    <div class="section-heading">
                        <h2>Industries <em>We Serve</em> &amp; Why <span>Clients Trust Us</span></h2>
                        <ul>
                            <li><strong>Commercial:</strong> Offices, retail & co-working spaces</li>
                            <li><strong>Industrial:</strong> Factories, warehouses, logistics parks</li>
                            <li><strong>Healthcare:</strong> Clinics, hospitals & laboratories</li>
                            <li><strong>Education:</strong> Schools, universities, campuses</li>
                        </ul>
                        <p><strong>Why Choose Jadeite Africa?</strong></p>
                        <ul>
                            <li>✔ Certified & experienced facility professionals</li>
                            <li>✔ Customized solutions tailored to your building’s needs</li>
                            <li>✔ Proactive problem-solving to prevent disruptions</li>
                            <li>✔ Top-notch efficiency and customer satisfaction</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTACT SECTION -->
{{--    <div id="contact" class="contact-us section">--}}
{{--        <div class="container">--}}
{{--            <div class="row">--}}
{{--                <div class="col-lg-6 align-self-center wow fadeInLeft" data-wow-duration="0.5s" data-wow-delay="0.25s">--}}
{{--                    <div class="section-heading">--}}
{{--                        <h2>Get In Touch With Jadeite Africa</h2>--}}
{{--                        <p>Have a question or need our services? Reach out and let’s get started.</p>--}}
{{--                        <div class="phone-info">--}}
{{--                            <h4>Call Us: <span><i class="fa fa-phone"></i> <a href="tel:0209328348">0209328348</a> / <a href="tel:0209328348">0257885778</a></span></h4>--}}
{{--                            <h4>Email: <span><i class="fa fa-envelope"></i> <a href="mailto:jadeiteafricaofficial@gmail.com">jadeiteafricaofficial@gmail.com</a></span></h4>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="col-lg-6 wow fadeInRight" data-wow-duration="0.5s" data-wow-delay="0.25s">--}}
{{--                    <form id="contact" action="#" method="post">--}}
{{--                        <div class="row">--}}
{{--                            <div class="col-lg-12">--}}
{{--                                <fieldset>--}}
{{--                                    <input type="text" name="name" placeholder="First Name" required>--}}
{{--                                </fieldset>--}}
{{--                            </div>--}}
{{--                            <div class="col-lg-12">--}}
{{--                                <fieldset>--}}
{{--                                    <input type="text" name="surname" placeholder="Surname" required>--}}
{{--                                </fieldset>--}}
{{--                            </div>--}}
{{--                            <div class="col-lg-12">--}}
{{--                                <fieldset>--}}
{{--                                    <input type="email" name="email" placeholder="Your Email" required>--}}
{{--                                </fieldset>--}}
{{--                            </div>--}}
{{--                            <div class="col-lg-12">--}}
{{--                                <fieldset>--}}
{{--                                    <textarea name="message" class="form-control" placeholder="Message" required></textarea>--}}
{{--                                </fieldset>--}}
{{--                            </div>--}}
{{--                            <div class="col-lg-12">--}}
{{--                                <fieldset>--}}
{{--                                    <button type="submit" class="main-button">Send Message</button>--}}
{{--                                </fieldset>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="contact-dec">--}}
{{--                            <img src="assets/images/contact-decoration.png" alt="contact">--}}
{{--                        </div>--}}
{{--                    </form>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

    <!-- TESTIMONIAL SECTION -->
    <section id="testimonials" class="testimonials section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.2s">
                    <h2 class="section-title" style="color: #946e22;">What Our Clients Say</h2>
                    <p class="section-subtitle">Trusted by businesses across industries</p>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.3s">
                    <div class="testimonial-card">
                        <p>"Jadeite transformed our facility’s operations — fast, reliable, and always professional."</p>
                        <h5>— Kwame Mensah</h5>
                        <span>Operations Head, Regal Group</span>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.5s">
                    <div class="testimonial-card">
                        <p>"From maintenance to sustainability, their team is unmatched in expertise and service delivery."</p>
                        <h5>— Angela Ofori</h5>
                        <span>Facility Manager, PrimeMed Clinics</span>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.7s">
                    <div class="testimonial-card">
                        <p>"Exceptional experience! Jadeite is now our go-to for every facility project."</p>
                        <h5>— Michael Boateng</h5>
                        <span>CEO, OakBridge Logistics</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
