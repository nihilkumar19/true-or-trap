@extends('admin.layouts.admin')

@section('title','Subscription Plans')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Subscription Plans</h3>
        <a href="{{ route('admin.plans.create') }}" class="btn btn-primary btn-sm">Add Plan</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Price</th>
                <th>Duration</th>
                <th>Active</th>
                <th width="190">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($plans as $i => $p)
                <tr>
                    <td>{{ $plans->firstItem() + $i }}</td>
                    <td>{{ $p->name }}</td>
                    <td>₹{{ number_format($p->price, 2) }}</td>
                    <td>{{ $p->duration_days }} days</td>
                    <td>
                        @if($p->is_active)
                            <span class="badge bg-success">Yes</span>
                        @else
                            <span class="badge bg-secondary">No</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.plans.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.plans.destroy', $p->id) }}" method="POST"
      \                        style="display:inline-block"
                              onsubmit="return confirm('Delete this plan?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">No plans found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div>
        {{ $plans->links() }}
    </div>
</div>
@endsection
