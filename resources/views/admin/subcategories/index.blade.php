@extends('admin.layouts.admin')

@section('title','Sub Categories')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Sub Category List</h3>
        <a href="{{ route('admin.subcategories.create') }}" class="btn btn-primary">+ Add New</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th width="60">#</th>
                <th>Category</th>
                <th>Name</th>
                <th>Icon</th>
                <th>Order</th>
                <th width="140">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($subcategories as $key => $row)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $row->category->name }}</td>
                    <td>{{ $row->name }}</td>
                    <td>
                        @if($row->icon)
                            <img src="{{ asset($row->icon) }}" width="40" alt="icon">
                        @else
                            <small>No icon</small>
                        @endif
                    </td>
                    <td>{{ $row->display_order }}</td>
                    <td>
                        <a href="{{ route('admin.subcategories.edit', $row->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('admin.subcategories.destroy', $row->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Del</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">No Data Found</td></tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
