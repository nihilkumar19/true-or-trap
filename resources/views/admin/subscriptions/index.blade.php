@extends('admin.layouts.admin')

@section('title','Subscriptions')

@section('content')
<h3>Subscription Requests</h3>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>User</th>
            <th>Plan</th>
            <th>Status</th>
            <th>Requested On</th>
            <th>Approved On</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($subscriptions as $s)
        <tr>
            <td>{{ $s->user->name }} <br> {{ $s->user->email }}</td>
            <td>{{ $s->plan->name }}</td>
            <td>{{ ucfirst($s->status) }}</td>
            <td>{{ $s->requested_on }}</td>
            <td>{{ $s->approved_on }}</td>

            <td>
                @if($s->status == 'pending')
                    <form action="{{ route('admin.subscriptions.approve', $s->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-success btn-sm">Approve</button>
                    </form>

                    <form action="{{ route('admin.subscriptions.reject', $s->id) }}" method="POST" class="mt-1">
                        @csrf
                        <button class="btn btn-danger btn-sm">Reject</button>
                    </form>
                @else
                    -
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
