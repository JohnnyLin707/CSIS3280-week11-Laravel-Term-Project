@extends('layouts.app')

@section('title', 'Admin Users')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Admin Users</h1>
        <a href="{{ route('admin.user.create') }}" class="btn btn-primary">Create User</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle bg-white">
            <thead class="table-light"><tr><th>Name</th><th>Email</th><th>Role</th><th>Meal Plans</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge {{ $user->isAdmin() ? 'bg-danger' : 'bg-secondary' }}">{{ ucfirst($user->role) }}</span></td>
                        <td>{{ $user->mealPlans()->count() }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.user.edit', $user) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.user.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this user and related meal plans?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
@endsection
