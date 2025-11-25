@extends('layouts.frontend')

@section('content')
<div class="container mt-4">
    <h3>Confirm Purchase</h3>

    <div class="card p-3 mt-3">
        <h4>{{ $plan->name }}</h4>
        <p>Price: ₹{{ $plan->price }}</p>
        <p>Duration: {{ $plan->duration_days }} days</p>

        <form action="{{ route('plans.purchase.confirm', $plan->id) }}" method="POST">
            @csrf
            <button class="btn btn-primary">Confirm Subscription</button>
        </form>
    </div>
</div>
@endsection
