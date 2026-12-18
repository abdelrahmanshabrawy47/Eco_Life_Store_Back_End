@extends('admin.layouts.app')
@section('content')
<h3>Create Product</h3>
@if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.products._form')
    <button class="btn btn-success">Create</button>
</form>
</div></div>
@endsection
