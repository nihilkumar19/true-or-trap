@extends('admin.layouts.admin')

@section('title','Edit Sub Category')

@section('content')

<div class="container mt-4">

    <h3>Edit Sub Category</h3>
    <form action="{{ route('admin.subcategories.update', $subcategory->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $cat->id == $subcategory->category_id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $subcategory->name }}">
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Old Icon</label><br>
            @if($subcategory->icon)
                <img src="{{ asset($subcategory->icon) }}" width="50" alt="icon"><br>
            @else
                <small>No icon uploaded</small>
            @endif
        </div>

        <div class="mb-3">
            <label>New Icon (optional)</label>
            <input type="file" name="icon" class="form-control">
            @error('icon') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Display Order</label>
            <input type="number" name="display_order" class="form-control" min="1" max="10" value="{{ $subcategory->display_order }}">
            @error('display_order') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.subcategories.index') }}" class="btn btn-secondary">Back</a>
    </form>

</div>

@endsection
