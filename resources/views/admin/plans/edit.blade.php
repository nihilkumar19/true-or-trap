@extends('admin.layouts.admin')

@section('title','Edit Subscription Plan')

@section('content')
<div class="container mt-4">
    <h3>Edit Subscription Plan</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.plans.update', $plan->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label class="form-label">Plan Name</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name',$plan->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description',$plan->description) }}</textarea>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Price (₹)</label>
                <input type="number" step="0.01" name="price" class="form-control"
                       value="{{ old('price',$plan->price) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Duration (days)</label>
                <input type="number" name="duration_days" class="form-control"
                       value="{{ old('duration_days',$plan->duration_days) }}" required>
            </div>
            <div class="col-md-4 d-flex align-items-center">
                <div class="form-check mt-4">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input"
                           {{ old('is_active',$plan->is_active) ? 'checked':'' }}>
                    <label class="form-check-label">Active</label>
                </div>
            </div>
        </div>

        <button class="btn btn-primary">Update Plan</button>
        <a href="{{ route('admin.plans.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
