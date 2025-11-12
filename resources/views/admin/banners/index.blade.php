@extends('admin.layouts.sidebar')
@section('title', 'Manage Banners')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Banners</h3>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">+ Add Banner</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Link</th>
                <th>Order</th>
                <th width="180">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($banners as $i => $b)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><img src="{{ asset($b->image) }}" width="120" class="rounded shadow-sm"></td>
                    <td>{{ $b->link ?? '—' }}</td>
                    <td>{{ $b->order_no }}</td>
                    <td>
                        <a href="{{ route('admin.banners.edit', $b->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.banners.destroy', $b->id) }}" method="POST" style="display:inline-block;">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this banner?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No banners found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
