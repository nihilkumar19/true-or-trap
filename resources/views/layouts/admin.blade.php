<!DOCTYPE html>
<html lang="en">
<head>
   
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{
        display: flex;
        min-height: 100vh;
    }
    .sidebar{
        width: 240px;
        background: #f8f9fa;
        padding: 20px;
        border-right: 1px solid #ddd;
    }
    .sidebar a {
        display: block;
        padding: 10px;
        margin-bottom: 5px;
        text-decoration: none;
        color: #333;
        border-radius: 5px;
    }
    .sidebar a.active, .sidebar a:hover {
        background: #007bff;
        color: #fff;
    }
    .content{
        flex: 1;
        padding: 20px;
    }
    </style>
</head>
<body>
    <div class="sidebar">
        <h5 class="mb-4">Admin Panel </h5>
        <a href="{{ route('admin.dashboard')}}" class="{{ request()->is('admin/dashboard') ? 'active' : ''}}">Dashboard</a>
        <a href="{{ route('admin.categories.index')}}" class="{{ request()->is('admin/categories*') ? 'active' : ''}}">Manage Cateories</a>
        <a href="{{route('admin.logout')}}">Logout</a>
    </div>

    <div class ="content">
        @yield('content')
    </div>
    <footer>
        <p>&copy; {{ date('Y') }} Nihil Kumar. All rights reserved.</p>
    </footer>
</body>
</html>