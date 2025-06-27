@extends('layouts.app')
@section('content')

    <section id="team" class="team section">
        <div class="container">
            <br><br><br>
            <div class="section-header text-center mb-5">
                <h2 class="section-title">Meet the Jadeite Africa Family</h2>
                <p class="section-subtitle">We have an entire team dedicated to your success and satisfaction</p>
            </div>

            <div class="row gy-4">
                @foreach ($teams as $team)
                    <div class="col-6 col-md-3 d-flex align-items-stretch">
                        <div class="team-member">
                            <div class="member-img">
                                <img src="{{ asset('storage/' . $team->image) }}" alt="{{ $team->title }}" class="img-fluid">
                            </div>
                            <div class="member-info">
                                <h4>{{ $team->name }}</h4>
                                <span>{{ $team->title }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

@endsection
