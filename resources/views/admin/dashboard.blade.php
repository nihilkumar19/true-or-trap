@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid">

    {{-- ===================== --}}
    {{-- 🌟 TOP METRIC CARDS --}}
    {{-- ===================== --}}
    <div class="row g-3">

        <div class="col-md-3">
            <div class="card shadow-sm p-4 text-center bg-white border-0">
                <h6 class="text-muted">Total Offers</h6>
                <h2 class="fw-bold">{{ $stats['offers'] }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-4 text-center bg-white border-0">
                <h6 class="text-muted">Total Reports</h6>
                <h2 class="fw-bold">{{ $stats['reports'] }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-4 text-center bg-white border-0">
                <h6 class="text-muted">Seller Requests</h6>
                <h2 class="fw-bold">{{ $stats['seller_requests'] }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-4 text-center bg-white border-0">
                <h6 class="text-muted">Total Users</h6>
                <h2 class="fw-bold">{{ $stats['users'] }}</h2>
            </div>
        </div>
    </div>



    {{-- ================================================== --}}
    {{-- 📈 LINE GRAPHS (Users / Reports / Offers per day) --}}
    {{-- ================================================== --}}
    <div class="row mt-4">

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5>New Users (7 Days)</h5>
                <canvas id="usersChart"></canvas>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5>Reports (7 Days)</h5>
                <canvas id="reportsChart"></canvas>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5>New Offers (7 Days)</h5>
                <canvas id="offersChart"></canvas>
            </div>
        </div>

    </div>



    {{-- ======================= --}}
    {{-- 🥧 PIE CHARTS --}}
    {{-- ======================= --}}
    <div class="row mt-4">

        {{-- Offer True/False/Unknown --}}
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5>Offer Verification Status</h5>
                <canvas id="offerPie"></canvas>
            </div>
        </div>

        {{-- Platform distribution from reports --}}
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5>Reported Platforms</h5>
                <canvas id="platformPie"></canvas>
            </div>
        </div>

        {{-- Device Type (Fake analytics demo) --}}
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5>User Device Types</h5>
                <canvas id="devicePie"></canvas>
            </div>
        </div>

    </div>



    {{-- ======================= --}}
    {{-- 📊 BAR CHARTS --}}
    {{-- ======================= --}}
    <div class="row mt-4">

        <div class="col-md-6">
            <div class="card shadow-sm p-3">
                <h5>Top 5 Viewed Offers</h5>
                <canvas id="topOffersBar"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm p-3">
                <h5>Top Categories (Offer Count)</h5>
                <canvas id="categoriesBar"></canvas>
            </div>
        </div>

    </div>

</div>


{{-- ===================================================== --}}
{{-- 📌 CHART.JS SCRIPTS --}}
{{-- ===================================================== --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById("usersChart"), {
    type: "line",
    data: { 
        labels: {!! json_encode($dates) !!},
        datasets: [{
            label: "Users",
            borderColor: "#007bff",
            data: {!! json_encode($usersChart) !!},
            tension: 0.3
        }]
    }
});

new Chart(document.getElementById("reportsChart"), {
    type: "line",
    data: { 
        labels: {!! json_encode($dates) !!},
        datasets: [{
            label: "Reports",
            borderColor: "#dc3545",
            data: {!! json_encode($reportsChart) !!},
            tension: 0.3
        }]
    }
});

new Chart(document.getElementById("offersChart"), {
    type: "line",
    data: { 
        labels: {!! json_encode($dates) !!},
        datasets: [{
            label: "Offers",
            borderColor: "#28a745",
            data: {!! json_encode($offersChart) !!},
            tension: 0.3
        }]
    }
});

// PIE — Offer status
new Chart(document.getElementById("offerPie"), {
    type: "pie",
    data: {
        labels: ["True", "False", "Reviewing"],
        datasets: [{
            data: [{{ $offer_true }}, {{ $offer_false }}, {{ $offer_check }}],
            backgroundColor: ["#28a745", "#dc3545", "#ffc107"]
        }]
    }
});

// PIE — Reported platforms
new Chart(document.getElementById("platformPie"), {
    type: "pie",
    data: {
        labels: {!! json_encode($platform_labels) !!},
        datasets: [{
            data: {!! json_encode($platform_data) !!},
            backgroundColor: ["#6f42c1","#17a2b8","#fd7e14","#20c997","#007bff"]
        }]
    }
});

// PIE — Device statistics (Fake analytics)
new Chart(document.getElementById("devicePie"), {
    type: "pie",
    data: {
        labels: ["Mobile", "Desktop", "Tablet"],
        datasets: [{
            data: [65, 25, 10],
            backgroundColor: ["#0d6efd", "#6c757d", "#20c997"]
        }]
    }
});

// BAR — Top Offers views
new Chart(document.getElementById("topOffersBar"), {
    type: "bar",
    data: {
        labels: {!! json_encode($topOffersLabels) !!},
        datasets: [{
            label: "Views",
            backgroundColor: "#007bff",
            data: {!! json_encode($topOffersViews) !!}
        }]
    }
});

// BAR — Top categories
new Chart(document.getElementById("categoriesBar"), {
    type: "bar",
    data: {
        labels: {!! json_encode($categoriesLabels) !!},
        datasets: [{
            label: "Offers",
            backgroundColor: "#28a745",
            data: {!! json_encode($categoriesData) !!}
        }]
    }
});
</script>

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