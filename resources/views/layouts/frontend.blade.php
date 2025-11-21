<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Offers')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    {{-- Google Analytics (Optional) --}}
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

{{-- ==================== --}}
{{-- NAVBAR --}}
{{-- ==================== --}}
<nav class="navbar navbar-dark bg-dark">
    <div class="container d-flex justify-content-between align-items-center">

        <a class="navbar-brand" href="/">
            OfferProofs
        </a>

        <a href="{{ url('/subscribe') }}" class="btn btn-outline-light btn-sm">
            Subscribe
        </a>
    </div>
</nav>

{{-- ==================== --}}
{{-- MAIN CONTENT --}}
{{-- ==================== --}}
<main class="py-4">
    @yield('content')
</main>

{{-- ==================== --}}
{{-- FOOTER --}}
{{-- ==================== --}}
<footer class="bg-light py-5 mt-5 border-top">
    <div class="container text-center">

        <p class="mt-4">
            <a href="{{ route('page.about') }}">About</a> |
            <a href="{{ route('page.terms') }}">Terms & Conditions</a> |
            <a href="{{ route('page.privacy') }}">Privacy Policy</a> |
            <a href="{{ route('page.contact') }}">Contact Us</a>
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
