@extends('layouts.frontend')

@section('title','Subscription Plans')

@section('content')
<div class="container py-4">
    <h2 class="mb-3">Subscription Plans</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($currentSubscription)
        <div class="alert alert-info">
            <strong>Current Plan:</strong> {{ $currentSubscription->plan->name ?? '' }} <br>
            <strong>Valid Till:</strong> {{ optional($currentSubscription->ends_at)->format('d M Y') }}
        </div>
    @endif

    <div class="row">
        @forelse($plans as $plan)
            <div class="col-12 col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $plan->name }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">
                            ₹{{ number_format($plan->price,2) }} / {{ $plan->duration_days }} days
                        </h6>

                        @if($plan->description)
                            <p class="card-text small mt-2">
                                {{ $plan->description }}
                            </p>
                        @endif

                        <div class="mt-auto">
                            <form action="{{ route('plans.purchase', $plan->id) }}" method="POST">
                                @csrf
                                <a href="{{ route('plans.purchase', $plan->id) }}" class="btn btn-primary">
                                  Choose Plan
                                  </a>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p>No subscription plans available right now.</p>
        @endforelse
    </div>
</div>
@endsection
