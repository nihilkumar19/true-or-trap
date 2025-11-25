@php
    use Illuminate\Support\Str;
@endphp

@extends('admin.layouts.admin')

@section('title', 'User Subscriptions')

@section('content')
<div class="container mt-4">

    <h3 class="mb-3">User Subscription Requests</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Plan</th>
                    <th>Duration</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Requested On</th>
                    <th>Approved On</th>
                    <th>Start / End</th>
                    <th>Elite</th>
                    <th width="210">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($subscriptions as $key => $sub)
                    @php
                        $status = strtolower($sub->status ?? '');
                    @endphp

                    <tr>
                        {{-- ID --}}
                        <td>{{ $key + 1 }}</td>

                        {{-- USER --}}
                        <td>
                            {{ $sub->user->name ?? '-' }}<br>
                            <small class="text-muted">{{ $sub->user->email ?? '' }}</small>
                        </td>

                        {{-- PLAN --}}
                        <td>{{ $sub->plan_name ?? ($sub->plan->name ?? '-') }}</td>

                        {{-- DURATION --}}
                        <td>{{ $sub->duration ?? '-' }}</td>

                        {{-- REASON --}}
                        <td>
                            @if($sub->reason)
                                <span title="{{ $sub->reason }}">
                                    {{ Str::limit($sub->reason, 40) }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- STATUS --}}
                        <td>
                            @if($status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($status === 'active')
                                <span class="badge bg-success">Active</span>
                            @elseif($status === 'expired')
                                <span class="badge bg-secondary">Expired</span>
                            @elseif($status === 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @else
                                <span class="badge bg-light text-dark">{{ $sub->status }}</span>
                            @endif
                        </td>

                        {{-- REQUESTED / APPROVED --}}
                        <td>{{ $sub->requested_on ? $sub->requested_on->format('d M Y') : '-' }}</td>
                        <td>{{ $sub->approved_on ? $sub->approved_on->format('d M Y') : '-' }}</td>

                        {{-- START / END --}}
                        <td>
                            <small>
                                Start: {{ $sub->starts_at ? $sub->starts_at->format('d M Y') : '-' }}<br>
                                End: {{ $sub->ends_at ? $sub->ends_at->format('d M Y') : '-' }}
                            </small>
                        </td>

                        {{-- ELITE FLAG – FIXED --}}
                        <td>
                            @if($sub->plan_name === 'Elite Access')
                                <span class="badge bg-warning text-dark">Elite</span>
                            @else
                                <span class="badge bg-light text-muted">Normal</span>
                            @endif
                        </td>

                        {{-- ACTIONS --}}
                        <td>

                            {{-- VIEW --}}
                            <a href="{{ route('admin.subscriptions.show', $sub->id) }}"
                               class="btn btn-sm btn-outline-secondary w-100 mb-1">
                                View
                            </a>

                            {{-- UPDATE --}}
                            <form method="POST" action="{{ route('admin.subscriptions.update', $sub->id) }}">
                                @csrf
                                @method('PUT')

                                <select name="status" class="form-select form-select-sm mb-1" required>
                                    <option value="active"   {{ $status === 'active' ? 'selected' : '' }}>Approve (Active)</option>
                                    <option value="expired"  {{ $status === 'expired' ? 'selected' : '' }}>Mark Expired</option>
                                    <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Reject</option>
                                </select>

                                <button class="btn btn-sm btn-primary w-100">
                                    Update
                                </button>
                            </form>

                            {{-- DELETE --}}
                            <form action="{{ route('admin.subscriptions.destroy', $sub->id) }}" method="POST" class="mt-1">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Delete this subscription?')"
                                        class="btn btn-sm btn-danger w-100">
                                    Delete
                                </button>
                            </form>

                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="11" class="text-center text-muted">No subscriptions found.</td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>
@endsection
