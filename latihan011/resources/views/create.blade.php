@extends('app')

@section('title', 'Tambah Produk')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-success text-white">
        <h4 class="mb-0">Tambah Produk</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('products.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Produk</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>

                <textarea name="description"
                          class="form-control"
                          rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>

                <input type="number"
                       name="price"
                       class="form-control"
                       value="{{ old('price') }}"
                       min="0"
                       step="0.01"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>

                <input type="number"
                       name="stock"
                       class="form-control"
                       value="{{ old('stock') }}"
                       min="0"
                       required>
            </div>

            <button type="submit" class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('products.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection