@extends('admin.layouts.main')

@section('content')
<h2>Data Produk</h2>
<p>Halaman produk berhasil dimuat.</p>
@endsection

@section('content')
<h2>Produk</h2>

<a href="{{ route('products.create') }}" class="btn btn-primary mb-3">
Tambah Produk
</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
<tr>
    <th>Gambar</th>
    <th>Nama</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

@foreach($products as $p)
<tr>
    <td>
    @if($p->image)
        <img src="{{ asset('storage/'.$p->image) }}" width="60">
    @else
        <span class="text-muted">No Image</span>
    @endif
</td>
    <td>{{ $p->name }}</td>
    <td>Rp {{ number_format($p->price) }}</td>
    <td>{{ $p->stock }}</td>
    <td>
        <a href="{{ route('products.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>

        <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
</table>
@endsection