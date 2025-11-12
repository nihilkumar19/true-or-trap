@extends('admin.layouts.admin')


@section('title', 'Edit Category')

@section('content')
<div class="card p-4">
  <h4>Edit Category</h4>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label class="form-label">Category Name</label>
      <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Current Image</label><br>
      @if($category->icon)
        <img src="{{ asset($category->icon) }}" width="80" height="80" style="object-fit:cover" class="mb-2">
      @else
        <span class="text-muted">No image uploaded</span>
      @endif
    </div>

    <div class="mb-3">
      <label class="form-label">Change Image (optional)</label>
      <input type="file" name="icon" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">Order (1–10)</label>
      <select name="display_order" class="form-select" required>
        @for($i = 1; $i <= 10; $i++)
          <option value="{{ $i }}" {{ $category->display_order == $i ? 'selected' : '' }}>
            {{ $i }}
          </option>
        @endfor
      </select>
    </div>

    <button class="btn btn-success">Update Category</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
  </form>
</div>
@endsection
