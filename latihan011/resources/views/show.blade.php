@extends('app')

@section('title', 'Detail Produk')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-info text-white">
        <h4 class="mb-0">Detail Produk</h4>
    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <tr>
                <th width="200">ID Produk</th>
                <td>{{ $product['id'] }}</td>
            </tr>

            <tr>
                <th>Nama Produk</th>
                <td>{{ $product['name'] }}</td>
            </tr>

            <tr>
                <th>Deskripsi</th>
                <td>{{ $product['description'] ?? '-' }}</td>
            </tr>

            <tr>
                <th>Harga</th>
                <td>
                    Rp {{ number_format($product['price'], 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <th>Stok</th>
                <td>{{ $product['stock'] }}</td>
            </tr>

        </table>

        <a href="{{ route('products.edit', $product['id']) }}"
           class="btn btn-warning">
            Edit Produk
        </a>

        <a href="{{ route('products.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </div>

</div>

@endsection