@extends('layouts.app')

@section('title', 'Admin Edit User')

@section('content')
    <h1 class="h3 mb-4">Edit User</h1>
    @include('partials.errors')

    <form action="{{ route('admin.user.update', $user) }}" method="POST" class="card shadow-sm p-4">
        @csrf
        @method('PUT')
        <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div>
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required></div>
        <div class="mb-3"><label class="form-label">Role</label><select name="role" class="form-select" required><option value="member" @selected(old('role', $user->role) === 'member')>Member</option><option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option></select></div>
        <div class="mb-3"><label class="form-label">New Password</label><input type="password" name="password" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Confirm New Password</label><input type="password" name="password_confirmation" class="form-control"></div>
        <button type="submit" class="btn btn-primary">Update User</button>
        <a href="{{ route('admin.user.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
@endsection
