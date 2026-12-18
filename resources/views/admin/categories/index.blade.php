@extends('admin.layouts.app')
@section('content')
<h3>Categories</h3>
<form method="GET" class="mb-3">
    <div class="input-group">
        <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search categories">
        <button class="btn btn-outline-secondary">Search</button>
    </div>
</form>
@if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
<div class="card mb-3"><div class="card-body">
<form method="POST" action="{{ route('admin.categories.store') }}" class="row g-2">
    @csrf
    <div class="col-md-10"><input name="name" value="{{ old('name') }}" class="form-control" placeholder="Category name" required></div>
    <div class="col-md-2"><button class="btn btn-success w-100">Create</button></div>
</form>
</div></div>
<div class="table-responsive card">
<table class="table table-striped mb-0">
    <thead><tr><th>Name</th><th>Slug</th><th>Actions</th></tr></thead>
    <tbody>
    @foreach ($categories as $category)
        <tr>
            <td colspan="3">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="row g-2">
                    @csrf @method('PUT')
                    <div class="col-md-5"><input name="name" value="{{ $category->name }}" class="form-control" required></div>
                    <div class="col-md-3"><input value="{{ $category->slug }}" class="form-control" readonly></div>
                    <div class="col-md-2"><button class="btn btn-primary w-100">Update</button></div>
                </form>
            </td>
        </tr>
        <tr>
            <td>{{ $category->name }}</td><td>{{ $category->slug }}</td>
            <td>
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
<div class="mt-3">{{ $categories->links() }}</div>
@endsection
