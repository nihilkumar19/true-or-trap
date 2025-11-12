@extends('admin.layouts.sidebar')
@section('title', 'Edit Banner')

@section('content')
<div class="container mt-4">
    <h3>Edit Banner</h3>

    @if($errors->any())
        <div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Banner Image</label>
            <input type="file" name="image" class="form-control">
            @if($banner->image)
                <img src="{{ asset($banner->image) }}" width="200" class="mt-3 rounded shadow-sm">
            @endif
        </div>

        <div class="mb-3">
            <label>Banner Link (optional)</label>
            <input type="url" name="link" class="form-control" value="{{ old('link', $banner->link) }}">
        </div>

        <div class="mb-3">
            <label>Display Order</label>
            <input type="number" name="order_no" class="form-control" min="1" value="{{ old('order_no', $banner->order_no) }}">
        </div>

        <button class="btn btn-primary">Update Banner</button>
        <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
