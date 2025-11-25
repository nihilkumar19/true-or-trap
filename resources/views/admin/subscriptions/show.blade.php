@extends('admin.layouts.admin')

@section('title', 'Subscription Details')

@section('content')
<div class="container mt-4">

    <h3 class="mb-3">Subscription Details</h3>

    <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-sm btn-secondary mb-3">
        ← Back to list
    </a>

    <div class="card">
        <div class="card-body">
            {{-- USER INFO --}}
            <h5 class="mb-3">User Info</h5>
            <p><strong>Name:</strong> {{ $subscription->user->name ?? '-' }}</p>
            <p><strong>Email:</strong> {{ $subscription->user->email ?? '-' }}</p>
            <p>
                <strong>Elite Status:</strong>
                @if(optional($subscription->user)->is_elite)
                    <span class="badge bg-warning text-dark">Elite</span>
                @else
                    <span class="badge bg-light text-muted">Normal</span>
                @endif
            </p>

            <hr>

            {{-- PLAN INFO --}}
            <h5 class="mb-3">Plan Info</h5>
            <p><strong>Plan:</strong> {{ $subscription->plan_name ?? ($subscription->plan->name ?? '-') }}</p>
            <p><strong>Duration:</strong> {{ $subscription->duration ?? '-' }}</p>

            @if($subscription->reason)
                <p><strong>User Reason:</strong><br>{{ $subscription->reason }}</p>
            @endif

            <hr>

            {{-- STATUS & DATES --}}
            <h5 class="mb-3">Status & Dates</h5>

            @php
                $status = strtolower($subscription->status ?? '');
            @endphp

            <p>
                <strong>Status:</strong>
                @if($status === 'pending')
                    <span class="badge bg-warning text-dark">Pending</span>
                @elseif($status === 'active')
                    <span class="badge bg-success">Active</span>
                @elseif($status === 'expired')
                    <span class="badge bg-secondary">Expired</span>
                @elseif($status === 'rejected')
                    <span class="badge bg-danger">Rejected</span>
                @else
                    <span class="badge bg-light text-dark">{{ $subscription->status }}</span>
                @endif
            </p>

            <p><strong>Requested On:</strong> {{ $subscription->requested_on ?? '-' }}</p>
            <p><strong>Approved On:</strong> {{ $subscription->approved_on ?? '-' }}</p>
            <p><strong>Starts At:</strong> {{ $subscription->starts_at ?? '-' }}</p>
            <p><strong>Ends At:</strong> {{ $subscription->ends_at ?? '-' }}</p>
            <p><strong>Valid Till:</strong> {{ $subscription->valid_till ?? '-' }}</p>

            <hr>

            {{-- ACTIONS --}}
            @if($status === 'pending')
                <h5 class="mb-3">Admin Action</h5>

                <form action="{{ route('admin.subscriptions.update', $subscription->id) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    @method('PUT')

                    <button class="btn btn-success" name="status" value="active">
                        Approve (Active)
                    </button>

                    <button class="btn btn-danger" name="status" value="rejected">
                        Reject
                    </button>

                    <button class="btn btn-secondary" name="status" value="expired">
                        Mark Expired
                    </button>
                </form>
            @else
                <p class="text-muted mt-3">
                    This subscription is <strong>{{ ucfirst($subscription->status) }}</strong>.  
                    You can change status from the <a href="{{ route('admin.subscriptions.index') }}">subscription list</a>.
                </p>
            @endif
        </div>
    </div>

</div>
@endsection
