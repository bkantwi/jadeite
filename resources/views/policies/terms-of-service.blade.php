@extends('layouts.app')

@section('content')

    <div class="main-banner wow fadeIn" id="top" data-wow-duration="1s" data-wow-delay="0.5s">

        <div class="container">
            <center>
                <h1>
                    @if($termsOfService && $termsOfService->current_as_of)
                        Current as of <b style="color: #105e2d;">{{ $termsOfService->current_as_of }}</b>
                    @else
                        <b style="color: #ff0000;">Terms of Service not added</b>
                    @endif
                </h1>
            </center><br>
        </div>

        <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4">
                {!! $termsOfService && $termsOfService->content ? $termsOfService->content : '<p>Terms of Service not added.</p>' !!}
            </div>
        </div>

    </div>

@endsection
