@extends('admin.layouts.admin')


@section('title', 'Manage Categories')

@section('content')
<div class="container">
  <h4 class="mb-4">Manage Categories</h4>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <a href="{{ route('admin.categories.create') }}" class="btn btn-primary mb-3">+ Add New Category</a>

  <table class="table table-bordered align-middle">
    <thead class="table-light">
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Image</th>
        <th>Order</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($categories as $category)
        <tr>
          <td>{{ $category->id }}</td>
          <td>{{ $category->name }}</td>
          <td>
            @if($category->icon)
              <img src="{{ asset($category->icon) }}" width="60" height="60" style="object-fit:cover">
            @else
              <span class="text-muted">No image</span>
            @endif
          </td>
          <td>{{ $category->display_order }}</td>
          <td class="d-flex gap-2">
           <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-primary">Edit</a>
          <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete this category?')">
             @csrf
             @method('DELETE')
            <button class="btn btn-sm btn-danger">Delete</button>
         </form>
       </td>

        </tr>
      @empty
        <tr>
          <td colspan="5" class="text-center text-muted">No categories found</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
