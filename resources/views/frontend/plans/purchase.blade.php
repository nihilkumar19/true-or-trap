@extends('layouts.frontend')

@section('content')
<div class="container py-5">

    <h3>Confirm Your Subscription</h3>

    <div class="card p-4 mt-3">
        <h4>{{ $plan->name }}</h4>
        <p><strong>Price:</strong> ₹{{ number_format($plan->price, 2) }}</p>
        <p><strong>Duration:</strong> {{ $plan->duration_days }} days</p>
        <p><strong>Description:</strong> {{ $plan->description }}</p>

        <form action="{{ route('plans.purchase.confirm', $plan->id) }}" method="POST">
            @csrf
            <button class="btn btn-success mt-3">Confirm Purchase</button>
            <a href="{{ route('plans.index') }}" class="btn btn-secondary mt-3">Cancel</a>
        </form>
    </div>

</div>
@endsection
