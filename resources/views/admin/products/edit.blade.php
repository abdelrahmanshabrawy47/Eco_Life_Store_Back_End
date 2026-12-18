@extends('admin.layouts.app')
@section('content')
<h3>Edit Product</h3>
@if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.products._form', ['product' => $product])
    <button class="btn btn-primary">Update</button>
</form>
</div></div>
@endsection
