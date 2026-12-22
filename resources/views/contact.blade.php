
@extends('layouts.app')

@section('content')

    <section class="contact-hero">
        <div class="contact-hero-inner">
        <span class="contact-eyebrow">
            <span></span>
            LET'S TALK
        </span>

            <h1>Let's make your facility <span>work better.</span></h1>

            <p>
                Have a question, need a service, or looking for a reliable
                facility management partner? We'd love to hear from you.
                Send us a message and our team will get back to you.
            </p>
        </div>
    </section>

    <section class="contact-section">
        <div class="contact-container">

            <!-- Contact information -->
            <aside class="contact-information">
                <span class="contact-label">GET IN TOUCH</span>

                <h2>We're here to help.</h2>

                <p class="contact-info-description">
                    Tell us what you need. Whether it's building maintenance,
                    operations management, sustainability or a project
                    enquiry, our team is ready to assist.
                </p>

                <div class="contact-detail">
                <span class="contact-detail-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"
                              stroke="currentColor" stroke-width="1.7"/>
                        <circle cx="12" cy="10" r="2.5"
                                stroke="currentColor" stroke-width="1.7"/>
                    </svg>
                </span>
                    <div>
                        <strong>Our Office</strong>
                        <p>17 Sapele Loop, Kokomlemle,<br>Accra, Ghana.</p>
                    </div>
                </div>

                <div class="contact-detail">
                <span class="contact-detail-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M7 3h3l2 5-2.5 1.5a15 15 0 0 0 5 5L16 12l5 2v3c0 1.1-.9 2-2 2C10.7 19 5 13.3 5 5c0-1.1.9-2 2-2Z"
                              stroke="currentColor" stroke-width="1.7"
                              stroke-linejoin="round"/>
                    </svg>
                </span>
                    <div>
                        <strong>Call Us</strong>
                        <a href="tel:+233257885778">+233 25 788 5778</a>
                        <a href="tel:+233209328348">+233 20 932 8348</a>
                    </div>
                </div>

                <div class="contact-detail">
                <span class="contact-detail-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <rect x="3" y="5" width="18" height="14" rx="2"
                              stroke="currentColor" stroke-width="1.7"/>
                        <path d="m4 7 8 6 8-6"
                              stroke="currentColor" stroke-width="1.7"
                              stroke-linecap="round"/>
                    </svg>
                </span>
                    <div>
                        <strong>Email Us</strong>
                        <a href="mailto:jadeiteafrica@gmail.com">
                            jadeiteafrica@gmail.com
                        </a>
                    </div>
                </div>

                <div class="contact-information-footer">
                    <span>JADEITE AFRICA LIMITED</span>
                    <span>Better spaces. Better experiences.</span>
                </div>
            </aside>

            <!-- Contact form -->
            <div class="contact-form-wrapper">
                <div class="contact-form-heading">
                    <span class="contact-label">SEND AN ENQUIRY</span>
                    <h2>How can we help you?</h2>
                    <p>Fill in the form below and we'll be in touch.</p>
                </div>

                @if(session('success'))
                    <div class="contact-alert contact-alert-success" role="status">
                        <strong>Message sent successfully!</strong>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="contact-alert contact-alert-error" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('contact.store') }}"
                      method="POST"
                      class="contact-form"
                      id="contactForm">
                    @csrf

                    <div class="contact-form-grid">

                        <div class="form-group">
                            <label for="name">Full name <span>*</span></label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Enter your full name"
                                autocomplete="name"
                                required
                            >
                            @error('name')
                            <small class="form-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Email address <span>*</span></label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="you@example.com"
                                autocomplete="email"
                                required
                            >
                            @error('email')
                            <small class="form-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone number</label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                placeholder="+233 XX XXX XXXX"
                                autocomplete="tel"
                            >
                            @error('phone')
                            <small class="form-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject <span>*</span></label>
                            <input
                                type="text"
                                id="subject"
                                name="subject"
                                value="{{ old('subject') }}"
                                placeholder="What is your enquiry about?"
                                required
                            >
                            @error('subject')
                            <small class="form-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group form-group-full">
                            <label for="message">Your message <span>*</span></label>
                            <textarea
                                id="message"
                                name="message"
                                rows="6"
                                placeholder="Tell us a little about what you need..."
                                required
                            >{{ old('message') }}</textarea>
                            @error('message')
                            <small class="form-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    <button type="submit" class="contact-submit" id="contactSubmit">
                        <span>Send Message</span>
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M5 12h14m-7-7 7 7-7 7"
                                  stroke="currentColor" stroke-width="1.8"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>

                    <p class="contact-form-note">
                        Your information will only be used to respond to your enquiry.
                    </p>
                </form>
            </div>

        </div>
    </section>


    <!-- OFFICE LOCATION SECTION -->
    <section class="office-location-section" id="our-location">
        <div class="office-location-container">

            <div class="office-location-heading reveal">
                <div>
                    <span class="contact-label">COME VISIT US</span>
                    <h2>Find us in <span>Accra.</span></h2>
                    <p>
                        We'd be happy to welcome you. Visit our office
                        or get directions to find us.
                    </p>
                </div>

                <a
                    href="https://www.google.com/maps/search/?api=1&query=17+Sapele+Loop%2C+Kokomlemle%2C+Accra%2C+Ghana"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="office-directions-button"
                >
                    Get directions
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M7 17 17 7M7 7h10v10"
                              stroke="currentColor"
                              stroke-width="1.8"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>

            <div class="office-location-card reveal">

                <div class="office-map">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3970.9400523183326!2d-0.20693370000000003!3d5.5758815!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xfdf9a1315ecbe53%3A0x37b56b10709a0dc3!2s17%20Sapele%20Loop%2C%20Ama_4!5e0!3m2!1sen!2sgh!4v1797958589459!5m2!1sen!2sgh"
                        title="Map showing Jadeite Africa's office at 17 Sapele Loop, Accra"
                        loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen>
                    </iframe>
                </div>

                <div class="office-location-details">
                    <div class="office-location-icon">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"
                                  stroke="currentColor" stroke-width="1.7"/>
                            <circle cx="12" cy="10" r="2.5"
                                    stroke="currentColor" stroke-width="1.7"/>
                        </svg>
                    </div>

                    <div>
                        <span class="office-detail-label">JADEITE AFRICA LIMITED</span>
                        <h3>Our Office</h3>
                        <p>
                            17 Sapele Loop,<br>
                            Kokomlemle,<br>
                            Accra, Ghana.
                        </p>

                        <a
                            href="https://www.google.com/maps/search/?api=1&query=17+Sapele+Loop%2C+Kokomlemle%2C+Accra%2C+Ghana"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="office-text-link"
                        >
                            View on Google Maps
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
