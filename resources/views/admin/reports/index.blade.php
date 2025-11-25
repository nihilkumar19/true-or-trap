@extends('layouts.admin')

@section('title', 'Reports')

@section('content')

<h3 class="mb-3">User Reports</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Platform</th>
                    <th>Offer Link</th>
                    <th>User Opinion</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($reports as $report)
                <tr>
                    <td>{{ $report->id }}</td>
                    <td>{{ $report->platform }}</td>
                    <td>
                        <a href="{{ $report->offer_link }}" target="_blank">
                            Open Link
                        </a>
                    </td>
                    <td>{{ ucfirst($report->user_opinion) }}</td>
                    <td>
                        <span class="badge bg-info text-dark">
                            {{ ucfirst($report->status) }}
                        </span>
                    </td>
                    <td>{{ $report->created_at->format('d M Y') }}</td>

                    <td>
                        <a href="{{ route('admin.reports.show', $report->id) }}"
                           class="btn btn-sm btn-primary">
                           View
                        </a>

                        <form action="{{ route('admin.reports.destroy', $report->id) }}"
                              method="POST"
                              style="display:inline-block">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this report?')">
                                Delete
                            </button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>

        <div>
            {{ $reports->links() }}
        </div>

    </div>
</div>

@endsection
