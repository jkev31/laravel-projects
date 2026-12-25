@extends('app')

@section('title', 'Edit Produk')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-warning">
        <h4 class="mb-0">Edit Produk</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('products.update', $product['id']) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Produk</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $product['name']) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>

                <textarea name="description"
                          class="form-control"
                          rows="3">{{ old('description', $product['description'] ?? '') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>

                <input type="number"
                       name="price"
                       class="form-control"
                       value="{{ old('price', $product['price']) }}"
                       min="0"
                       step="0.01"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>

                <input type="number"
                       name="stock"
                       class="form-control"
                       value="{{ old('stock', $product['stock']) }}"
                       min="0"
                       required>
            </div>

            <button type="submit" class="btn btn-warning">
                Update
            </button>

            <a href="{{ route('products.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection