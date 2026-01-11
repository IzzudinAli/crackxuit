@extends('admin.layouts.main')

@section('content')
<h2>Tambah Produk</h2>

<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
@csrf

<input class="form-control mb-2" name="name" placeholder="Nama Produk">
<input class="form-control mb-2" name="price" placeholder="Harga">
<input class="form-control mb-2" name="stock" placeholder="Stok">
<textarea class="form-control mb-2" name="description"></textarea>
<input type="file" name="image" class="form-control mb-2" onchange="previewImage(event)">

<img id="preview" width="120" class="d-none">

<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.classList.remove('d-none');
}
</script>

<button class="btn btn-success">Simpan</button>
</form>
@endsection