@extends('layouts.app')

@section('content')
    <!-- HERO SECTION -->
    <div class="main-banner wow fadeIn" id="top" data-wow-duration="1s" data-wow-delay="0.5s">

        <!-- Page Title -->
        <div class="page-title dark-background" data-aos="fade">
            <div class="container">
                <center>
                    <h1>
                        @if($privacyPolicy && $privacyPolicy->current_as_of)
                            Current as of <b style="color: #105e2d;">{{ $privacyPolicy->current_as_of }}</b>
                        @else
                            <b style="color: #ff0000;">Privacy Policy not added</b>
                        @endif
                    </h1>
                </center><br>
            </div>
        </div><!-- End Page Title -->

        <!-- Contact Section -->
        <section id="contact" class="contact section">
            <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
                <div class="row gy-4">
                    {!! $privacyPolicy && $privacyPolicy->content ? $privacyPolicy->content : '<p>Privacy Policy not added.</p>' !!}
                </div>
            </div>
        </section><!-- /Contact Section -->

    </div>
@endsection
