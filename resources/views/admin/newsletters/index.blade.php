@extends('admin.layouts.admin')

@section('title','Newsletter Subscribers')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Newsletter Subscribers</h3>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Email</th>
                <th>Subscribed On</th>
                <th width="120">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subscribers as $i => $n)
                <tr>
                    <td>{{ $subscribers->firstItem() + $i }}</td>
                    <td>{{ $n->email }}</td>
                    <td>{{ $n->created_at->format('d M Y, h:i A') }}</td>
                    <td>
                        <form action="{{ route('admin.newsletters.destroy', $n->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this subscriber?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">No subscribers yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $subscribers->links() }}
    </div>
</div>
@endsection
