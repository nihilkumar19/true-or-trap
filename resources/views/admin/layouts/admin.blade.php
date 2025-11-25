<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ===== Top Navbar ===== */
        .navbar-top {
            position: fixed;
            top: 0;
            left: 230px;
            right: 0;
            height: 60px;
            z-index: 1000;
            background: #212529;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
        }

        /* ===== Sidebar ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 230px;
            height: 100vh;
            background: #222;
            color: #fff;
            padding-top: 70px;
            z-index: 999;
            overflow-y: auto;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #ddd;
            text-decoration: none;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #007bff;
            color: #fff;
        }

        /* ===== Content ===== */
        .content-page {
            margin-left: 230px;
            padding: 80px 25px 40px 25px;
            min-height: 100vh;
            background: #f9f9f9;
        }

        footer {
            text-align: center;
            color: #666;
            padding: 15px 0;
            border-top: 1px solid #ddd;
            background: #f5f5f5;
            margin-top: 20px;
        }
    </style>
</head>

<body>

{{-- ====================== --}}
{{-- TOP NAVBAR --}}
{{-- ====================== --}}
<nav class="navbar-top text-white">
    <span class="fw-bold">Admin Panel</span>

    <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
        @csrf
        <button class="btn btn-sm btn-danger">Logout</button>
    </form>
</nav>


{{-- ====================== --}}
{{-- SIDEBAR --}}
{{-- ====================== --}}
<div class="sidebar">

    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
        Dashboard
    </a>

    <a href="{{ route('admin.categories.index') }}"
       class="{{ request()->is('admin/categories*') ? 'active' : '' }}">
        Categories
    </a>

    <a href="{{ route('admin.offers.index') }}"
       class="{{ request()->is('admin/offers*') ? 'active' : '' }}">
        Offers
    </a>

    @if (Route::has('admin.comments.index'))
        <a href="{{ route('admin.comments.index') }}"
           class="{{ request()->is('admin/comments*') ? 'active' : '' }}">
            Comments
        </a>
    @endif

    <a href="{{ route('admin.users.index') }}"
       class="{{ request()->is('admin/users*') ? 'active' : '' }}">
        Users
    </a>

    {{-- ⭐ SELLER REQUESTS --}}
    @if (Route::has('admin.seller-requests.index'))
        <a href="{{ route('admin.seller-requests.index') }}"
           class="{{ request()->is('admin/seller-requests*') ? 'active' : '' }}">
            Seller Requests
        </a>
    @endif

    {{-- ⭐ REPORTS --}}
    @if (Route::has('admin.reports.index'))
        <a href="{{ route('admin.reports.index') }}"
           class="{{ request()->is('admin/reports*') ? 'active' : '' }}">
            Reports
        </a>
    @endif

    <a href="{{ route('admin.settings.index') }}"
       class="{{ request()->is('admin/settings*') ? 'active' : '' }}">
        Settings
    </a>

    @if (Route::has('admin.newsletters.index'))
        <a href="{{ route('admin.newsletters.index') }}"
           class="{{ request()->is('admin/newsletters*') ? 'active' : '' }}">
            Newsletter Subscribers
        </a>
    @endif

    @if (Route::has('admin.banners.index'))
        <a href="{{ route('admin.banners.index') }}"
           class="{{ request()->is('admin/banners*') ? 'active' : '' }}">
            Banners
        </a>
    @endif

    {{-- ⭐ SUBSCRIPTION PLANS --}}
    @if (Route::has('admin.plans.index'))
        <a href="{{ route('admin.plans.index') }}"
           class="{{ request()->is('admin/plans*') ? 'active' : '' }}">
            Subscription Plans
        </a>
    @endif

    {{-- ⭐ USER SUBSCRIPTIONS --}}
    @if (Route::has('admin.subscriptions.index'))
        <a href="{{ route('admin.subscriptions.index') }}"
           class="{{ request()->is('admin/subscriptions*') ? 'active' : '' }}">
            Subscriptions
        </a>
    @endif

</div>


{{-- ====================== --}}
{{-- MAIN CONTENT --}}
{{-- ====================== --}}
<div class="content-page">
    @yield('content')

    <footer>
        <p>&copy; {{ date('Y') }} Dsolution. All rights reserved.</p>
    </footer>
</div>

</body>
</html>
