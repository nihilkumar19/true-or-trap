@extends('layouts.frontend')


@section('content')
<div class="container mt-4">
    <h3>My Subscription</h3>

    @if ($subscription)
        <div class="card p-3 mt-3">
            <h4>{{ $subscription->plan->name }}</h4>
            <p>Status: {{ ucfirst($subscription->status) }}</p>
            <p>Started: {{ $subscription->starts_at }}</p>
            <p>Ends: {{ $subscription->ends_at }}</p>
        </div>
    @else
        <p>You have no active subscription.</p>
    @endif
</div>
@endsection
