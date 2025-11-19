<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Offers')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- ✅ Optional Google Analytics --}}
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
    {{-- 🧭 Navbar --}}
    <nav class="navbar navbar-dark bg-dark">
    <div class="container d-flex justify-content-between align-items-center">
        
        <!-- Left: Brand -->
        <a class="navbar-brand" href="/">
            OfferProofs
        </a>

        <!-- Right: Subscribe Button -->
        <a href="{{ url('/subscribe') }}" class="btn btn-outline-light btn-sm">
            Subscribe
        </a>

    </div>
</nav>


    {{-- 🌐 Page Content --}}
    <main class="py-4">
        @yield('content')
    </main>

    {{-- 📰 Newsletter Subscription Footer --}}
    <footer class="bg-light py-5 mt-5 border-top">
        <div class="container text-center">
            <!--  
                <h5 class="mb-3">Subscribe to Our Newsletter</h5>

            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="d-flex justify-content-center align-items-center" style="max-width: 400px; margin: 0 auto;">
                @csrf
                <input type="email" name="email" class="form-control me-2" placeholder="Enter your email" required>
                <button class="btn btn-primary">Subscribe</button>
            </form>

            @if(session('success'))
                <div class="alert alert-success mt-3" style="max-width:400px; margin:10px auto;">
                    {{ session('success') }}
                </div>
            @endif
        -->

            <p class="mt-4">
             <a href="{{ route('page.about') }}">About</a> |
             <a href="{{ route('page.terms') }}">Terms & Conditions</a> |
             <a href="{{ route('page.privacy') }}">Privacy Policy</a> |
             <a href="{{ route('page.contact') }}">Contact Us</a>
            </p>

                <p class="text-muted small">© {{ date('Y') }} DSolution. All rights reserved.</p>

        </div>
    </footer>

    {{-- ✅ ADD BOOTSTRAP JS HERE --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  

</body>
</html>
