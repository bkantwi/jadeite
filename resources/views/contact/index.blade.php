@extends('layouts.app')
@section('content')

{{--    --}}{{-- This section handles displaying the success or error message after form submission. --}}
{{--    @if (session('success') || session('error'))--}}
{{--        --}}{{----}}
{{--            This is the snackbar element. We are now using a more explicit if/else--}}
{{--            to set the class to 'success' or 'error'. This makes it clearer--}}
{{--            which class is being applied based on the session data.--}}
{{--        --}}
{{--        <div id="snackbar" class="@if(session('success')) success @else error @endif">--}}
{{--            --}}{{-- This line displays the actual message from the session. --}}
{{--            {{ session('success') ?? session('error') }}--}}
{{--        </div>--}}
{{--    @endif--}}
<style>
    #snackbar {
        visibility: visible;
        min-width: 280px;
        max-width: 90%;
        margin-left: auto;
        margin-right: auto;
        background-color: #28a745; /* Green by default (success) */
        color: #fff;
        text-align: center;
        border-radius: 8px;
        padding: 16px;
        position: fixed;
        z-index: 9999;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 16px;
        animation: fadein 0.5s, fadeout 0.5s 3.5s;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.2);
    }

    /* Override color for error */
    #snackbar.error {
        background-color: #dc3545;
    }

    @keyframes fadein {
        from { bottom: 0; opacity: 0; }
        to   { bottom: 30px; opacity: 1; }
    }

    @keyframes fadeout {
        from { bottom: 30px; opacity: 1; }
        to   { bottom: 0; opacity: 0; }
    }

</style>
    <!-- Contact Section -->
    <section id="contact" class="contact section light-background" style="padding-top: 90px;">

        @if (session('success') || session('error'))
            <div id="snackbar" class="{{ session('success') ? 'success' : 'error' }}">
                {{ session('success') ?? session('error') }}
            </div>
        @endif

        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h3 class="fw-bold text-center mb-3" style="font-size: x-large">Let us know how we can help your business</h3>
                    <p class="text-center mb-4">
                        Please provide us with some information about yourself and your business to effectively be of service to you.
                    </p>

                    <form action="{{ route('contact.email') }}" method="POST" class="bg-white p-4 rounded shadow-sm">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" name="first_name" class="form-control" placeholder="Enter your first name" required>
                            </div>

                            <div class="col-md-6">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" name="last_name" class="form-control" placeholder="Enter your last name" required>
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Mobile Number</label>
                                <div class="input-group">
                                    <input type="text" name="phone" class="form-control" placeholder="+233245678901" required>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <label for="company_name" class="form-label">Company Name</label>
                                <input type="text" name="company_name" class="form-control" placeholder="Enter your company name" required>
                            </div>

                            <div class="col-md-6">
                                <label for="company_size" class="form-label">Company Size</label>
                                <select name="company_size" class="form-select" required>
                                    <option value="" disabled selected>Select size</option>
                                    <option value="1-10">1 - 10</option>
                                    <option value="11-50">11 - 50</option>
                                    <option value="51-200">51 - 200</option>
                                    <option value="201+">201+</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="product_suite" class="form-label">What type of service are you interested in?</label>
                                <select name="product_suite" class="form-select" required>
                                    <option value="" disabled selected>Select service type</option>
                                    <option value="Facility Management">Facility Management</option>
                                    <option value="Maintenance Services">Maintenance Services</option>
                                    <option value="Operations Support">Operations Support</option>
                                    <option value="Project Execution">Project Execution</option>
                                    <option value="Sustainable Solutions">Sustainable Solutions</option>
                                    <option value="All">All of the above</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label for="plan" class="form-label">Plan</label>
                                <select name="plan" class="form-select">
                                    <option value="Premium" selected>Premium</option>
                                    <option value="Standard">Standard</option>
                                    <option value="Prestige">Prestige</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label">Message</label>
                                <textarea type="text" name="message" class="form-control" placeholder="What is on your mind?" required></textarea>
                            </div>

                            <div class="col-12 text-center">
                                <button type="submit" class="btn w-50" style="background-color: #105e2d"><span class="text text-white">Submit</span></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const snackbar = document.getElementById('snackbar');
            if (snackbar) {
                setTimeout(() => {
                    snackbar.style.display = 'none';
                }, 4000);
            }
        });
    </script>

@endsection
