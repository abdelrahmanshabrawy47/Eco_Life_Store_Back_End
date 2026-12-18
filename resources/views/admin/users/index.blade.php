@extends('admin.layouts.app')
@section('content')
<h3>Users</h3>
<form method="GET" class="mb-3">
    <div class="input-group">
        <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name or email">
        <button class="btn btn-outline-secondary">Search</button>
    </div>
</form>
<div class="table-responsive card">
<table class="table table-striped mb-0">
    <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Joined</th></tr></thead>
    <tbody>
    @foreach ($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->phone }}</td>
            <td><span class="badge {{ $user->is_admin ? 'bg-success' : 'bg-secondary' }}">{{ $user->is_admin ? 'Admin' : 'User' }}</span></td>
            <td>{{ $user->created_at?->format('Y-m-d') }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
