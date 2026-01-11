@extends('admin.layouts.main')

@section('content')
<h2>Dashboard Admin</h2>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card text-bg-primary mb-3">
            <div class="card-body">
                <h5>Total Produk</h5>
                <p class="fs-3">{{ \App\Models\Product::count() }}</p>
            </div>
        </div>
    </div>
</div>
@endsection