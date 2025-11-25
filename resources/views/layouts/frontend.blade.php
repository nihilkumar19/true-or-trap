<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Offers')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- ⭐ REQUIRED for Social Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    {{-- Google Analytics --}}
    @if(config('app.google_analytics_id'))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('app.google_analytics_id') }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ config('app.google_analytics_id') }}');
        </script>
    @endif

</head>
<body>

{{-- ====================================== --}}
{{-- NAVBAR --}}
{{-- ====================================== --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            OfferProofs
        </a>

        <!-- Mobile Toggler -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">

            <ul class="navbar-nav align-items-center gap-2">

                <!-- ⭐ Report Offer Button -->
                <li class="nav-item">
                    <a href="{{ route('report.form') }}" class="btn btn-warning btn-sm">
                        Report Offer
                    </a>
                </li>

                <!-- Plans Button -->
                <li class="nav-item">
                    <a href="{{ route('plans.index') }}" class="btn btn-outline-light btn-sm">
                        Plans
                    </a>
                </li>

                <!-- Subscribe -->
                <li class="nav-item">
                    <a href="{{ url('/subscribe') }}" class="btn btn-outline-light btn-sm">
                        Subscribe
                    </a>
                </li>

                @auth

                    {{-- ⭐ Elite Badge --}}
                    @if(Auth::user()->is_elite)
                        <span class="badge bg-warning text-dark me-2">Elite</span>
                    @endif

                    <!-- User Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="btn btn-light btn-sm dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">

                            @if(!Auth::user()->phone)
                                <li>
                                    <a href="/verify-phone" class="dropdown-item">
                                        Verify Phone
                                    </a>
                                </li>
                            @endif

                            <li>
                                <form action="{{ route('user.logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger">
                                        Logout
                                    </button>
                                </form>
                            </li>

                        </ul>
                    </li>

                @else
                    <!-- Login Button -->
                    <li class="nav-item">
                        <a href="{{ route('google.login') }}" class="btn btn-primary btn-sm">
                            Login
                        </a>
                    </li>
                @endauth
            </ul>

        </div>

    </div>
</nav>



{{-- ====================================== --}}
{{-- MAIN CONTENT --}}
{{-- ====================================== --}}
<main class="py-4">
    @yield('content')
</main>


{{-- ====================================== --}}
{{-- FOOTER --}}
{{-- ====================================== --}}
<footer class="bg-light py-5 mt-5 border-top">
    <div class="container text-center">

        <p class="mt-4">
    <a href="{{ route('page.about') }}">About</a> |
    <a href="{{ route('page.terms') }}">Terms & Conditions</a> |
    <a href="{{ route('page.privacy') }}">Privacy Policy</a> |
    <a href="{{ route('page.contact') }}">Contact Us</a> |
    <a href="{{ route('seller.form') }}">For Sellers</a>
</p>

        <p class="text-muted small">
            © {{ date('Y') }} DSolution. All rights reserved.
        </p>

    </div>
</footer>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
