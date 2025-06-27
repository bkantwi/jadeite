@extends('layouts.app')
@section('content')

    <div class="main-banner wow fadeIn" id="top" data-wow-duration="1s" data-wow-delay="0.5s">
            <div class="container">
                <center><h1>Current as of <b style="color: #105e2d;">{{ $termsOfService->current_as_of }}</b></h1></center><br >
            </div>
            <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
                <div class="row gy-4">
                    {!! $termsOfService->content ?? 'Privacy Policy not added.' !!}
                </div>
            </div>
    </div>

@endsection
