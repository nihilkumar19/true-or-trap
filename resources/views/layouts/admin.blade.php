<!DOCTYPE html>
<html>
<head>
    <title>@yield('title') - Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }
        .sidebar {
            height: 100vh;
            background: #222;
            color: #fff;
            width: 230px;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 60px;
        }
        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #ddd;
            text-decoration: none;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #444;
            color: #fff;
        }
        .content-page {
            margin-left: 230px;
            padding: 25px;
        }
        .navbar-top {
            position: fixed;
            top: 0;
            left: 230px;
            right: 0;
            z-index: 100;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark navbar-top p-2">
    <span class="navbar-brand">Admin Panel</span>

    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button class="btn btn-sm btn-danger">Logout</button>
    </form>
</nav>

<div class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active':'' }}">Dashboard</a>

    <a href="{{ route('admin.categories.index') }}" class="{{ request()->is('admin/categories*') ? 'active':'' }}">Categories</a>

    <a href="{{ route('admin.subcategories.index') }}" class="{{ request()->is('admin/subcategories*') ? 'active':'' }}">Sub Categories</a>

    <a href="{{ route('admin.offers.index') }}" class="{{ request()->is('admin/offers*') ? 'active' : '' }}">Offers</a>

    {{-- ✅ NEW LINK: Newsletter Subscribers --}}
    <a href="{{ route('admin.newsletters.index') }}" class="{{ request()->is('admin/newsletters*') ? 'active' : '' }}">Newsletter Subscribers</a>

    <a href="{{ route('admin.banners.index') }}" class="{{ request()->is('admin/banners*') ? 'active' : '' }}">Banners</a>


</div>

<div class="content-page">
    @yield('content')
</div>

<footer class="mt-auto text-center mt-5 text-muted">
    <p>&copy; {{ date('Y') }} Dsolution. All rights reserved.</p>
</footer>

</body>
</html>
