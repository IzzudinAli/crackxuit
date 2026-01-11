@extends('admin.layouts.main')

@section('content')
<h2>Edit Produk</h2>

<form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
@csrf
@method('PUT')

@if($product->image)
    <img src="{{ asset('storage/'.$product->image) }}" width="120" class="mb-2">
@endif

<input type="file" name="image" class="form-control mb-2">
<input class="form-control mb-2" name="name" value="{{ $product->name }}">
<input class="form-control mb-2" name="price" value="{{ $product->price }}">
<input class="form-control mb-2" name="stock" value="{{ $product->stock }}">
<textarea class="form-control mb-2" name="description">{{ $product->description }}</textarea>

<button class="btn btn-warning">Update</button>
</form>
@endsection