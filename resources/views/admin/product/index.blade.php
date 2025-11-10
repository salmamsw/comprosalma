@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
<div class="card">
    <div class="card-header border-0">
        <h3 class="card-title">Produk</h3>
        <div class="card-tools">
            <a href="#" class="btn btn-tool btn-sm">
                <i class="fas fa-download"></i>
            </a>
            <a href="#" class="btn btn-tool btn-sm">
                <i class="fas fa-bars"></i>
            </a>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped table-valign-middle">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Penjualan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-circle img-size-32 mr-2">
                        {{ $product->name }}
                    </td>
                    <td>{{ $product->price }} USD</td>
                    <td>
                        <small class="text-success mr-1">
                            <i class="fas fa-arrow-up"></i> {{ $product->growth }}%
                        </small>
                        {{ $product->sales }} Sold
                    </td>
                    <td>
                        <a href="{{ route('admin.products.show', $product->id) }}" class="text-muted">
                            <i class="fas fa-search"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
