@extends('layouts.app')
@section('content')
    <section class="hero" aria-labelledby="hero-title">
        <div class="container hero-grid">
            <div class="hero-copy">
                <div class="eyebrow">Jadeite Africa Limited</div>

                <h1 id="hero-title">
                    Better managed spaces.
                    <span>Better ways to work.</span>
                </h1>

                <p class="hero-description">
                    From building maintenance to day-to-day operations, we help organisations
                    create safer, smarter and more efficient environments. One trusted partner
                    for every facility need.
                </p>

                <div class="hero-actions">
                    <a class="button button-primary" href="#services">
                        Explore our services
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M5 12h14M13 5l7 7-7 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                    <a class="button button-outline" href="{{ route('contact') }}">Talk to our team</a>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-image-frame">
                    <img class="hero-image"
                         src="{{ asset('images/landing.jpg') }}"
                         alt="Facility management professional overseeing a well-maintained commercial property"
                         fetchpriority="high">
                </div>

                <div class="image-note">
                    <div class="image-note-icon">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 3 4.5 6v5.2c0 4.7 3.2 8.1 7.5 9.8 4.3-1.7 7.5-5.1 7.5-9.8V6L12 3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                            <path d="m8.5 12 2.2 2.2 4.8-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div>
                        <strong>Care in every detail</strong>
                        <small>Professional facility solutions</small>
                    </div>
                </div>
                <span class="hero-index" aria-hidden="true">FACILITY MANAGEMENT · 01</span>
            </div>
        </div>
    </section>

    <section class="value-strip" aria-label="Our approach">
        <div class="container value-grid">
            <div class="value-item">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 20V9l8-5 8 5v11M8 20v-6h8v6M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <strong>Facilities that perform</strong>
                    <span>Reliable maintenance and operations</span>
                </div>
            </div>

            <div class="value-item">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 3v3m0 12v3M3 12h3m12 0h3M5.6 5.6l2.1 2.1m8.6 8.6 2.1 2.1m0-12.8-2.1 2.1m-8.6 8.6-2.1 2.1" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.7"/>
                    </svg>
                </div>
                <div>
                    <strong>Smarter solutions</strong>
                    <span>Practical, efficient facility management</span>
                </div>
            </div>

            <div class="value-item">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 21s7-3.5 7-10V5l-7-2-7 2v6c0 6.5 7 10 7 10Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <strong>People you can trust</strong>
                    <span>Professional service and accountability</span>
                </div>
            </div>
        </div>
    </section>


    <section class="services-section" id="services">
        <div class="services-container">

            <!-- Section introduction -->
            <div class="services-intro reveal">
                <div class="services-eyebrow">
                    <span></span>
                    WHAT WE DO
                </div>

                <div class="services-intro-content">
                    <h2>
                        Complete facility solutions.
                        <span>One dependable partner.</span>
                    </h2>

                    <p>
                        We bring together the people, expertise and operational
                        capabilities required to keep your facilities safe,
                        functional and performing at their best.
                    </p>
                </div>
            </div>

            <!-- Service 01: Building Maintenance -->
            <article class="service-row reveal">
                <div class="service-image-wrap">
                    <img
                        src="{{ asset('images/building-maintenance.jpg') }}"
                        alt="Professional technician carrying out building maintenance"
                        loading="lazy"
                    >

                    <span class="service-image-number">01 / 03</span>
                </div>

                <div class="service-content">
                    <div class="service-label">
                        <span class="service-dot"></span>
                        BUILDING CARE & MAINTENANCE
                    </div>

                    <h3>Building Maintenance</h3>

                    <p class="service-description">
                        A well-maintained building is the foundation of a
                        productive and comfortable environment. We provide
                        comprehensive maintenance solutions that protect your
                        property, reduce operational disruptions and keep
                        essential building systems working efficiently.
                    </p>

                    <div class="service-details">
                        <div class="service-detail">
                            <span class="detail-check">✓</span>
                            <span>Plumbing and electrical maintenance</span>
                        </div>

                        <div class="service-detail">
                            <span class="detail-check">✓</span>
                            <span>HVAC installation, servicing and repairs</span>
                        </div>

                        <div class="service-detail">
                            <span class="detail-check">✓</span>
                            <span>Painting, welding and general repairs</span>
                        </div>

                        <div class="service-detail">
                            <span class="detail-check">✓</span>
                            <span>Preventive and corrective maintenance</span>
                        </div>
                    </div>

                    <a href="{{ route('contact') }}" class="service-link">
                        Discuss your maintenance needs
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </article>

            <!-- Service 02: Operations Management -->
            <article class="service-row service-row-reverse reveal">
                <div class="service-image-wrap">
                    <img
                        src="{{ asset('images/operations-management.jpg') }}"
                        alt="Facility operations team maintaining a clean commercial environment"
                        loading="lazy"
                    >

                    <span class="service-image-number">02 / 03</span>
                </div>

                <div class="service-content">
                    <div class="service-label">
                        <span class="service-dot"></span>
                        DAILY FACILITY OPERATIONS
                    </div>

                    <h3>Operations Management</h3>

                    <p class="service-description">
                        Effective facility management goes beyond maintaining
                        buildings. We coordinate the essential services and
                        day-to-day activities that create safe, clean and
                        organised environments. Our approach focuses on
                        consistency, service quality and operational efficiency.
                    </p>

                    <div class="service-details">
                        <div class="service-detail">
                            <span class="detail-check">✓</span>
                            <span>Janitorial and commercial cleaning services</span>
                        </div>

                        <div class="service-detail">
                            <span class="detail-check">✓</span>
                            <span>Security services and coordination</span>
                        </div>

                        <div class="service-detail">
                            <span class="detail-check">✓</span>
                            <span>Grounds and landscape maintenance</span>
                        </div>

                        <div class="service-detail">
                            <span class="detail-check">✓</span>
                            <span>Facility staff and service supervision</span>
                        </div>
                    </div>

                    <a href="{{ route('contact') }}" class="service-link">
                        Improve your facility operations
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </article>

            <!-- Service 03: Sustainability Solutions -->
            <article class="service-row reveal">
                <div class="service-image-wrap">
                    <img
                        src="{{ asset('images/sustainability-solutions.jpg') }}"
                        alt="Professional environmental hygiene and pest control service"
                        loading="lazy"
                    >

                    <span class="service-image-number">03 / 03</span>
                </div>

                <div class="service-content">
                    <div class="service-label">
                        <span class="service-dot"></span>
                        RESPONSIBLE FACILITY MANAGEMENT
                    </div>

                    <h3>Sustainability Solutions</h3>

                    <p class="service-description">
                        We support cleaner, healthier and more responsible
                        facilities through practical environmental and
                        sustainability services. From hygiene management to
                        resource-conscious operations, we help organisations
                        create spaces that are better for people and the
                        environment.
                    </p>

                    <div class="service-details">
                        <div class="service-detail">
                            <span class="detail-check">✓</span>
                            <span>Fumigation and pest control services</span>
                        </div>

                        <div class="service-detail">
                            <span class="detail-check">✓</span>
                            <span>Environmental hygiene and sanitation</span>
                        </div>

                        <div class="service-detail">
                            <span class="detail-check">✓</span>
                            <span>Waste management and reduction practices</span>
                        </div>

                        <div class="service-detail">
                            <span class="detail-check">✓</span>
                            <span>Energy and resource efficiency initiatives</span>
                        </div>
                    </div>

                    <a href="{{ route('contact') }}" class="service-link">
                        Explore sustainable solutions
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </article>

        </div>
    </section>


    <!-- =========================================
         FREQUENTLY ASKED QUESTIONS
    ========================================= -->
    <section class="faq-section" id="faq">
        <div class="faq-container">

            <div class="faq-heading reveal">
                <div class="faq-eyebrow">
                    <span></span>
                    NEED SOME ANSWERS?
                </div>

                <h2>Frequently asked <span>questions.</span></h2>

                <p>
                    Find answers to common questions about our services,
                    our approach and how we can support your facility.
                </p>
            </div>

            <div class="faq-grid">

                <div class="faq-item reveal">
                    <button class="faq-question" type="button"
                            aria-expanded="false">
                        <span>What services does Jadeite Africa offer?</span>
                        <span class="faq-toggle" aria-hidden="true">+</span>
                    </button>

                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            We provide comprehensive facility management
                            solutions, including building maintenance,
                            operations management, cleaning, security
                            coordination, fumigation, environmental hygiene
                            and sustainability services. Our solutions are
                            tailored to the needs of each client and facility.
                        </div>
                    </div>
                </div>

                <div class="faq-item reveal">
                    <button class="faq-question" type="button"
                            aria-expanded="false">
                        <span>Which industries do you serve?</span>
                        <span class="faq-toggle" aria-hidden="true">+</span>
                    </button>

                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            We support a range of sectors, including commercial
                            offices, industrial facilities, healthcare
                            establishments, educational institutions,
                            residential properties and other organisations
                            that require dependable facility services.
                        </div>
                    </div>
                </div>

                <div class="faq-item reveal">
                    <button class="faq-question" type="button"
                            aria-expanded="false">
                        <span>How can I request your services?</span>
                        <span class="faq-toggle" aria-hidden="true">+</span>
                    </button>

                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            You can contact our team by telephone or email,
                            or use the contact form on our website. Share
                            some information about your facility and the
                            services you require. Our team can then discuss
                            your needs and the appropriate next steps.
                        </div>
                    </div>
                </div>

                <div class="faq-item reveal">
                    <button class="faq-question" type="button"
                            aria-expanded="false">
                        <span>Can your services be customised?</span>
                        <span class="faq-toggle" aria-hidden="true">+</span>
                    </button>

                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            Absolutely. We understand that facilities differ
                            in size, purpose and operational requirements.
                            We work with clients to develop service
                            arrangements that address their specific
                            priorities, schedules and budgets.
                        </div>
                    </div>
                </div>

                <div class="faq-item reveal">
                    <button class="faq-question" type="button"
                            aria-expanded="false">
                        <span>Do you provide ongoing maintenance?</span>
                        <span class="faq-toggle" aria-hidden="true">+</span>
                    </button>

                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            Yes. Depending on the agreed scope of work,
                            maintenance can include scheduled preventive
                            maintenance, routine inspections and corrective
                            repairs. Our objective is to help clients
                            maintain reliable building systems and reduce
                            avoidable disruptions.
                        </div>
                    </div>
                </div>

                <div class="faq-item reveal">
                    <button class="faq-question" type="button"
                            aria-expanded="false">
                        <span>How do you maintain service quality?</span>
                        <span class="faq-toggle" aria-hidden="true">+</span>
                    </button>

                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            We emphasise professional service delivery,
                            clear communication, supervision and regular
                            performance reviews. The specific quality
                            measures and reporting arrangements can be
                            agreed with each client based on the services
                            being provided.
                        </div>
                    </div>
                </div>

                <div class="faq-item reveal">
                    <button class="faq-question" type="button"
                            aria-expanded="false">
                        <span>Does Jadeite Africa offer sustainability services?</span>
                        <span class="faq-toggle" aria-hidden="true">+</span>
                    </button>

                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            Yes. Our sustainability-related solutions include
                            environmental hygiene, responsible waste
                            management, fumigation and practical measures
                            that support more efficient facility operations.
                            The available services depend on each client's
                            requirements.
                        </div>
                    </div>
                </div>

                <div class="faq-item reveal">
                    <button class="faq-question" type="button"
                            aria-expanded="false">
                        <span>How can I get a quotation?</span>
                        <span class="faq-toggle" aria-hidden="true">+</span>
                    </button>

                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            Contact us with details about your property,
                            location and the services you need. Our team
                            will discuss your requirements and advise on
                            the information needed to prepare a suitable
                            proposal or quotation.
                        </div>
                    </div>
                </div>

            </div>

            <div class="faq-contact reveal">
                <div>
                    <span class="faq-contact-label">STILL HAVE QUESTIONS?</span>
                    <h3>Let's talk about your facility.</h3>
                    <p>Our team is ready to discuss your facility management needs.</p>
                </div>

                <a href="{{ route('contact') }}" class="faq-contact-button">
                    Get in touch
                    <span aria-hidden="true">↗</span>
                </a>
            </div>

        </div>
    </section>

@endsection
