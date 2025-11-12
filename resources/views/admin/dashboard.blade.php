@extends('admin.layouts.admin')




@section('title', 'Dashboard')

@section('content')
<div class="container">
    <h3>Welcome to Admin Dashboard</h3>
    <p class="text-muted">Manage your categories easily from the sidebar.</p>
</div>
@endsection

<!--
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand">OfferCheck Admin</a>
    <form method="POST" action="{{ route('admin.logout') }}">
      @csrf
      <button class="btn btn-outline-light">Logout</button>
    </form>
  </div>
</nav>
<div class="container mt-5">
  <h1>Welcome, Admin!</h1>
  <p>This is your dashboard. All controls will be added here later.</p>
</div>
</body>
</html>
-->