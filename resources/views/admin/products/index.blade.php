@extends('admin.layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Products</h3>
    <a href="{{ route('admin.products.create') }}" class="btn btn-success">Add Product</a>
</div>
<form method="GET" class="mb-3">
    <div class="input-group">
        <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search products">
        <button class="btn btn-outline-secondary">Search</button>
    </div>
</form>
@if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
<div class="table-responsive card">
<table class="table table-striped mb-0">
    <thead><tr><th>Thumbnail</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Active</th><th>Actions</th></tr></thead>
    <tbody>
    @foreach ($products as $product)
        <tr>
            <td>@if($product->image)<img src="{{ Storage::url($product->image) }}" style="height:50px" alt="">@endif</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category?->name }}</td>
            <td>{{ number_format($product->price, 2) }}</td>
            <td>{{ $product->stock }}</td>
            <td><span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span></td>
            <td>
                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-primary">Edit</a>
                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('Delete this product?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
