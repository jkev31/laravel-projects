@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
    <h1>Tambah Produk</h1>
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <p><input type="text" name="name" placeholder="Nama Produk" value="{{ old('name') }}" required></p>
        <p><textarea name="description" placeholder="Deskripsi">{{ old('description') }}</textarea></p>
        <p><input type="number" name="price" placeholder="Harga" value="{{ old('price') }}" required></p>
        <p><input type="number" name="stock" placeholder="Stok" value="{{ old('stock', 0) }}" required></p>
        <button type="submit">Simpan</button>
    </form>
@endsection