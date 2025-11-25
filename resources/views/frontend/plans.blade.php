@extends('layouts.frontend')

@section('title','Subscription Plans')

@section('content')
<div class="container py-4">

    {{-- PAGE TITLE --}}
    <h2 class="mb-3">Subscription Plans</h2>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- CURRENT ACTIVE PLAN --}}
    @if(isset($currentSubscription) && $currentSubscription)
        <div class="alert alert-info">
            <strong>Current Plan:</strong> {{ $currentSubscription->plan->name ?? '' }} <br>
            <strong>Valid Till:</strong> {{ optional($currentSubscription->ends_at)->format('d M Y') }}
        </div>
    @endif


    {{-- ================== PAID SUBSCRIPTION PLANS ================== --}}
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
                            <a href="{{ route('plans.purchase', $plan->id) }}" class="btn btn-primary">
                                Choose Plan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p>No subscription plans available right now.</p>
        @endforelse
    </div>



    {{-- ===========================================================
            ⭐ ELITE MEMBERSHIP — MANUAL APPROVAL SECTION
       =========================================================== --}}
    <hr class="my-5">
    <h2 class="mb-3">Elite Membership</h2>
    <p>Get early access and deeper verification details on selected Elite posts.</p>

    {{-- CHECK IF USER IS ELITE --}}
    @if(isset($user) && $user->is_elite)
        <div class="alert alert-info">
            You are already an <strong>Elite member</strong>. 🎉
        </div>
    @endif

    {{-- EXISTING PENDING REQUEST --}}
    @if(isset($existing) && $existing && !$user->is_elite)
        <div class="alert alert-warning">
            Latest request status: <strong>{{ $existing->status }}</strong>
            @if($existing->status === 'Pending')
                – Our team is reviewing your request.
            @endif
        </div>
    @endif


    {{-- ELITE REQUEST FORM --}}
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Elite Access – Simple Plan</h5>

                    <ul>
                        <li>Access to Elite-only posts</li>
                        <li>Priority verification updates</li>
                        <li>Early access to new features</li>
                    </ul>

                    {{-- ⭐ FIXED ROUTE NAME --}}
                    <form method="POST" action="{{ route('plans.basic.store') }}">
                        @csrf

                        <input type="hidden" name="plan_name" value="Elite Access">

                        <div class="mb-3">
                            <label>Duration</label>
                            <select name="duration" class="form-select">
                                <option value="1 Month">1 Month</option>
                                <option value="3 Months">3 Months</option>
                                <option value="6 Months">6 Months</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Why do you want Elite access? (optional)</label>
                            <textarea name="reason" class="form-control" rows="3"></textarea>
                        </div>

                        <button class="btn btn-primary"
                            @if(isset($existing) && $existing && $existing->status === 'Pending' && !$user->is_elite) disabled @endif>
                            Request Subscription
                        </button>

                        @if(isset($existing) && $existing && $existing->status === 'Pending' && !$user->is_elite)
                            <p class="small text-muted mt-2">You already have a pending request.</p>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
