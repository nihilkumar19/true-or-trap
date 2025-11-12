@extends('admin.layouts.sidebar')
@section('title', 'Add Banner')

@section('content')
<div class="container mt-4">
    <h3>Add Banner</h3>

    @if($errors->any())
        <div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Banner Image</label>
            <input type="file" name="image" class="form-control" required>
            <small class="text-muted">Max 4MB, jpg/jpeg/png/webp</small>
        </div>

        <div class="mb-3">
            <label>Banner Link (optional)</label>
            <input type="url" name="link" class="form-control" placeholder="https://example.com">
        </div>

        <div class="mb-3">
            <label>Display Order</label>
            <input type="number" name="order_no" class="form-control" min="1" value="1">
        </div>

        <button class="btn btn-success">Save Banner</button>
        <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
