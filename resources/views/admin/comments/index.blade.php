@extends('admin.layouts.admin')

@section('title','Comments')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>All Comments</h3>
        <form class="d-flex" method="GET" action="{{ route('admin.comments.index') }}">
            <select name="reviewed" class="form-select me-2">
                <option value="">All</option>
                <option value="0" {{ request('reviewed')==='0' ? 'selected':'' }}>Unreviewed</option>
                <option value="1" {{ request('reviewed')==='1' ? 'selected':'' }}>Reviewed</option>
            </select>
            <input type="number" name="offer_id" class="form-control me-2" placeholder="Offer ID" value="{{ request('offer_id') }}">
            <button class="btn btn-outline-primary">Filter</button>
        </form>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th width="60">#</th>
                <th>Offer</th>
                <th>User</th>
                <th>Email / Phone</th>
                <th>Comment</th>
                <th>Date</th>
                <th>Reviewed</th>
                <th width="200">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($comments as $k => $c)
                <tr>
                    <td>{{ $comments->firstItem() + $k }}</td>
                    <td>
                        {{ $c->offer?->title ?? '—' }}
                        @if($c->offer)
                            <div class="small text-muted">#{{ $c->offer_id }} / {{ $c->offer->slug }}</div>
                        @endif
                    </td>
                    <td>
                        {{ $c->user_name ?? $c->user?->name ?? 'Guest' }}
                        @if($c->user)
                            <div class="small text-muted">{{ $c->user->email }}</div>
                        @endif
                    </td>
                    <td>
                        {{ $c->user_email ?? '—' }}<br>
                        <span class="text-muted">{{ $c->user_phone ?? '—' }}</span>
                    </td>
                    <td style="white-space:pre-wrap">{{ $c->comment_text }}</td>
                    <td>{{ $c->created_at->format('d M Y, h:i A') }}</td>
                    <td>
                        @if($c->is_reviewed)
                            <span class="badge bg-success">Reviewed</span>
                        @else
                            <span class="badge bg-warning text-dark">Pending</span>
                        @endif
                    </td>
                    <td>
                        {{-- Toggle reviewed --}}
                        <form action="{{ route('admin.comments.update', $c->id) }}" method="POST" style="display:inline-block">
                            @csrf @method('PATCH')
                            <input type="hidden" name="is_reviewed" value="{{ $c->is_reviewed ? 0 : 1 }}">
                            <button class="btn btn-sm {{ $c->is_reviewed ? 'btn-secondary' : 'btn-success' }}">
                                {{ $c->is_reviewed ? 'Mark Unreviewed' : 'Mark Reviewed' }}
                            </button>
                        </form>

                        {{-- Delete --}}
                        <form action="{{ route('admin.comments.destroy', $c->id) }}" method="POST" style="display:inline-block">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Delete this comment?')" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center">No comments found</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $comments->links() }}
    </div>
</div>
@endsection
