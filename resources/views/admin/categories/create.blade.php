@extends('admin.layouts.admin')


@section('title', 'Add Category')

@section('content')
<div class="card p-4">
  <h4>Add Category</h4>
  
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
      <label class="form-label">Category Name</label>
      <input type="text" name="name" class="form-control" placeholder="Enter category name" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Category Image</label>
      <input type="file" name="icon" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">Order (1–10)</label>
      <select name="display_order" class="form-select" required>
        @for($i = 1; $i <= 10; $i++)
          <option value="{{ $i }}">{{ $i }}</option>
        @endfor
      </select>
    </div>

    <button class="btn btn-primary">Save Category</button>
  </form>
</div>
@endsection
