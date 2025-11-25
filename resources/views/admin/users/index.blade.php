@extends('admin.layouts.admin')

@section('title', 'Users')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">All Users</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Login Type</th>
            <th>Joined On</th>
            <th>Status</th>
            <th>Elite</th>
            <th>Action</th>
        </tr>
        </thead>

        <tbody>
        @forelse($users as $key => $user)
            <tr>
                <td>{{ $key + 1 }}</td>

                {{-- ⭐ Name + Elite Badge --}}
                <td>
                    {{ $user->name }}

                    @if($user->is_elite)
                        <span class="badge bg-warning text-dark ms-2">Elite</span>
                    @endif
                </td>

                <td>{{ $user->email }}</td>

                <td>{{ $user->phone ?? '-' }}</td>

                <td>{{ ucfirst($user->login_type) }}</td>

                <td>{{ $user->created_at->format('d M Y') }}</td>

                {{-- Status --}}
                <td>
                    @if($user->is_blocked)
                        <span class="badge bg-danger">Blocked</span>
                    @else
                        <span class="badge bg-success">Active</span>
                    @endif
                </td>

                {{-- ⭐ Elite Status column --}}
                <td>
                    @if($user->is_elite)
                        <span class="badge bg-warning text-dark">Elite</span>
                    @else
                        <span class="badge bg-secondary">Normal</span>
                    @endif
                </td>

                {{-- Action --}}
                <td>
                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        {{-- Elite Toggle --}}
                        <div class="form-check mb-2">
                            <input type="checkbox" class="form-check-input"
                                   name="is_elite" value="1"
                                   {{ $user->is_elite ? 'checked' : '' }}>
                            <label class="form-check-label small">Elite</label>
                        </div>

                        {{-- Block / Unblock --}}
                        <button class="btn btn-sm {{ $user->is_blocked ? 'btn-success' : 'btn-danger' }}">
                            {{ $user->is_blocked ? 'Unblock' : 'Block' }}
                        </button>

                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="text-center">No Users Found</td>
            </tr>
        @endforelse
        </tbody>
    </table>

</div>
@endsection
