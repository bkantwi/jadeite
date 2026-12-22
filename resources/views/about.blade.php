
@extends('layouts.app')

@section('content')

    <!-- =========================================
     ABOUT INTRODUCTION
========================================= -->
    <section class="about-intro" aria-labelledby="about-title">
        <div class="about-intro-pattern" aria-hidden="true"></div>

        <div class="about-intro-container">
            <div class="about-intro-content reveal">
            <span class="section-eyebrow about-intro-eyebrow">
                <span></span>
                WHO WE ARE
            </span>

                <h1 id="about-title">
                    Get to know <span>Jadeite Africa.</span>
                </h1>

                <p class="about-intro-lead">
                    We're redefining facility management in Africa with
                    smart, sustainable and people-centred solutions.
                </p>

                <p class="about-intro-description">
                    Jadeite Africa empowers organisations with dependable
                    building maintenance, facilities operations and project
                    delivery services. We bring together professional
                    expertise, practical thinking and a commitment to
                    excellence to help businesses create spaces where
                    people and operations can thrive.
                </p>

                <a href="#our-mission" class="about-intro-link">
                    Discover what drives us
                    <span aria-hidden="true">↓</span>
                </a>
            </div>

            <div class="about-intro-side reveal">
                <div class="about-intro-decoration" aria-hidden="true">
                    JADEITE AFRICA
                </div>

                <div class="about-intro-card">
                    <span class="about-intro-card-number">01</span>
                    <div class="about-intro-card-line"></div>
                    <p>
                        Better spaces.
                        <strong>Better experiences.</strong>
                        <strong>Better outcomes.</strong>
                    </p>
                    <span class="about-intro-card-caption">
                    OUR COMMITMENT
                </span>
                </div>
            </div>
        </div>

        <div class="about-intro-bottom" aria-hidden="true">
            <span>FACILITY MANAGEMENT</span>
            <span class="about-intro-bottom-line"></span>
            <span>BUILT AROUND PEOPLE</span>
        </div>
    </section>


    <!-- =========================================
         MEET THE TEAM
    ========================================= -->
    <section class="team-section" id="our-team">
        <div class="team-container">

            <div class="team-heading reveal">
            <span class="section-eyebrow">
                <span></span>
                THE PEOPLE BEHIND THE WORK
            </span>

                <h2>Meet the <span>team.</span></h2>

                <p>
                    Our people bring the experience, dedication and
                    collaborative spirit that make our work possible.
                    Get to know the team helping us deliver better
                    facility management solutions.
                </p>
            </div>

            <div class="team-grid">

                <!-- Team member 1 -->
                <article class="team-card reveal">
                    <div class="team-image-wrap">
                        <img
                            src="{{ asset('images/team/nhyira-dinsey.jpg') }}"
                            alt="Nhyira Dinsey"
                            loading="lazy"
                        >
                        <div class="team-image-overlay"></div>
                        <span class="team-number">01</span>
                    </div>

                    <div class="team-info">
                        <div>
                            <h3>Nhyira Dinsey</h3>
                            <p>Operations &amp; Facilities Management</p>
                        </div>
                        <span class="team-arrow" aria-hidden="true">↗</span>
                    </div>
                </article>

                <!-- Team member 2 -->
                <article class="team-card reveal">
                    <div class="team-image-wrap">
                        <img
                            src="{{ asset('images/team/richmond-obeng-kwarteng.jpg') }}"
                            alt="Richmond Obeng Kwarteng"
                            loading="lazy"
                        >
                        <div class="team-image-overlay"></div>
                        <span class="team-number">02</span>
                    </div>

                    <div class="team-info">
                        <div>
                            <h3>Richmond Obeng Kwarteng</h3>
                            <p>Facilities Management</p>
                        </div>
                        <span class="team-arrow" aria-hidden="true">↗</span>
                    </div>
                </article>

                <!-- Team member 3 -->
                <article class="team-card reveal">
                    <div class="team-image-wrap">
                        <img
                            src="{{ asset('images/team/asabea-egyin.jpg') }}"
                            alt="Asabea Egyin"
                            loading="lazy"
                        >
                        <div class="team-image-overlay"></div>
                        <span class="team-number">03</span>
                    </div>

                    <div class="team-info">
                        <div>
                            <h3>Asabea Egyin</h3>
                            <p>Administration &amp; HR</p>
                        </div>
                        <span class="team-arrow" aria-hidden="true">↗</span>
                    </div>
                </article>

            </div>

            <div class="team-footer reveal">
                <p>
                    Great service starts with great people.
                </p>
                <span>OUR PEOPLE, OUR STRENGTH.</span>
            </div>

        </div>
    </section>


    <!-- =========================================
         OUR MISSION
    ========================================= -->
    <section class="mission-section" id="our-mission">
        <div class="mission-container">

            <div class="mission-visual reveal">
                <div class="mission-image">
                    <img
                        src="{{ asset('images/about-mission.jpg') }}"
                        alt="Facility management professionals maintaining a modern building"
                        loading="lazy"
                    >
                </div>

                <div class="mission-image-accent"></div>

                <div class="mission-image-note">
                <span class="mission-note-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 3 4.5 6v5.2c0 4.7 3.2 8.1 7.5 9.8 4.3-1.7 7.5-5.1 7.5-9.8V6L12 3Z"
                              stroke="currentColor" stroke-width="1.6"
                              stroke-linejoin="round"/>
                        <path d="m8.5 12 2.2 2.2 4.8-5"
                              stroke="currentColor" stroke-width="1.6"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                    <span>
                    <strong>Purpose in every project</strong>
                    <small>Driven by quality and responsibility</small>
                </span>
                </div>
            </div>

            <div class="mission-content reveal">
            <span class="section-eyebrow">
                <span></span>
                OUR PURPOSE
            </span>

                <h2>
                    Creating better environments for
                    <span>businesses to thrive.</span>
                </h2>

                <p class="mission-lead">
                    At Jadeite Africa, our mission is to deliver smart,
                    sustainable facility management solutions that help
                    businesses thrive.
                </p>

                <p>
                    We specialise in maintaining, operating and improving
                    buildings to support efficiency, safety, reliability
                    and long-term value. From commercial offices and
                    industrial facilities to healthcare and educational
                    environments, we recognise that every space has
                    different needs.
                </p>

                <p>
                    Our approach combines experienced people, effective
                    processes and practical solutions. We work to
                    understand each client's priorities and deliver
                    services that support their operations, their people
                    and their long-term objectives.
                </p>

                <div class="mission-points">

                    <div class="mission-point">
                        <span class="mission-point-check" aria-hidden="true">✓</span>
                        <span>
                        <strong>Operational excellence</strong>
                        <small>Making everyday facility operations more effective.</small>
                    </span>
                    </div>

                    <div class="mission-point">
                        <span class="mission-point-check" aria-hidden="true">✓</span>
                        <span>
                        <strong>Sustainable thinking</strong>
                        <small>Encouraging responsible and efficient facility practices.</small>
                    </span>
                    </div>

                    <div class="mission-point">
                        <span class="mission-point-check" aria-hidden="true">✓</span>
                        <span>
                        <strong>Client-focused delivery</strong>
                        <small>Building solutions around real operational needs.</small>
                    </span>
                    </div>

                </div>

                <a href="#our-values" class="mission-link">
                    Explore our values
                    <span aria-hidden="true">↗</span>
                </a>
            </div>

        </div>
    </section>


    <!-- =========================================
         OUR VALUES
    ========================================= -->
    <section class="values-section" id="our-values">
        <div class="values-background-shape" aria-hidden="true"></div>

        <div class="values-container">

            <div class="values-heading reveal">
            <span class="section-eyebrow values-eyebrow">
                <span></span>
                WHAT GUIDES US
            </span>

                <h2>Our values.</h2>

                <p>
                    Our core values shape every service we deliver,
                    guiding how we operate, serve our clients and
                    grow as an organisation.
                </p>
            </div>

            <div class="values-grid">

                <!-- Value 1 -->
                <article class="value-card reveal">
                    <div class="value-card-top">
                        <span class="value-number">01</span>
                        <span class="value-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"
                                  stroke="currentColor" stroke-width="1.5"
                                  stroke-linejoin="round"/>
                        </svg>
                    </span>
                    </div>
                    <h3>Excellence in Service</h3>
                    <p>
                        We are committed to consistent, high-quality
                        service delivery through professionalism,
                        attention to detail and continuous improvement.
                    </p>
                    <span class="value-card-line"></span>
                </article>

                <!-- Value 2 -->
                <article class="value-card reveal">
                    <div class="value-card-top">
                        <span class="value-number">02</span>
                        <span class="value-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M12 21s7-3.5 7-10V5l-7-2-7 2v6c0 6.5 7 10 7 10Z"
                                  stroke="currentColor" stroke-width="1.5"
                                  stroke-linejoin="round"/>
                            <path d="M12 7v10m-4-5h8"
                                  stroke="currentColor" stroke-width="1.5"
                                  stroke-linecap="round"/>
                        </svg>
                    </span>
                    </div>
                    <h3>Sustainability</h3>
                    <p>
                        We encourage environmentally responsible practices
                        and practical solutions that support efficient
                        use of resources and better-managed facilities.
                    </p>
                    <span class="value-card-line"></span>
                </article>

                <!-- Value 3 -->
                <article class="value-card reveal">
                    <div class="value-card-top">
                        <span class="value-number">03</span>
                        <span class="value-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M12 3 4.5 6v5.2c0 4.7 3.2 8.1 7.5 9.8 4.3-1.7 7.5-5.1 7.5-9.8V6L12 3Z"
                                  stroke="currentColor" stroke-width="1.5"
                                  stroke-linejoin="round"/>
                            <path d="m8.5 12 2.2 2.2 4.8-5"
                                  stroke="currentColor" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    </div>
                    <h3>Integrity</h3>
                    <p>
                        We build trust through transparency, accountability,
                        honesty and a strong ethical foundation in
                        every professional relationship.
                    </p>
                    <span class="value-card-line"></span>
                </article>

                <!-- Value 4 -->
                <article class="value-card reveal">
                    <div class="value-card-top">
                        <span class="value-number">04</span>
                        <span class="value-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M4 17 9 12l3 3 8-9M14 6h6v6"
                                  stroke="currentColor" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    </div>
                    <h3>Innovation</h3>
                    <p>
                        We embrace practical ideas, modern tools and
                        evolving technology to improve how facilities
                        are managed and services are delivered.
                    </p>
                    <span class="value-card-line"></span>
                </article>

                <!-- Value 5 -->
                <article class="value-card reveal">
                    <div class="value-card-top">
                        <span class="value-number">05</span>
                        <span class="value-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="8" r="4"
                                    stroke="currentColor" stroke-width="1.5"/>
                            <path d="M5 21c.5-4 3-6 7-6s6.5 2 7 6M19 5l1.5 1.5L22 5"
                                  stroke="currentColor" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    </div>
                    <h3>Proactive Leadership</h3>
                    <p>
                        We anticipate operational needs, identify
                        opportunities for improvement and take
                        responsible action to support our clients.
                    </p>
                    <span class="value-card-line"></span>
                </article>

                <!-- Value 6 -->
                <article class="value-card reveal">
                    <div class="value-card-top">
                        <span class="value-number">06</span>
                        <span class="value-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M16 20v-1.5a4.5 4.5 0 0 0-4.5-4.5h-5A4.5 4.5 0 0 0 2 18.5V20m7-9a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7-5h6m-3-3v6"
                                  stroke="currentColor" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    </div>
                    <h3>Client-Centred Approach</h3>
                    <p>
                        We listen, collaborate and tailor our solutions
                        to each client's unique needs, priorities
                        and expectations.
                    </p>
                    <span class="value-card-line"></span>
                </article>

            </div>

            <div class="values-footer reveal">
                <p>
                    These values are more than principles.
                    They are the standard we strive to bring to every engagement.
                </p>
                <a href="{{ route('contact') }}">
                    Work with us
                    <span aria-hidden="true">↗</span>
                </a>
            </div>

        </div>
    </section>

@endsection
