@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <h1>Edit Produk</h1>
    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')
        <p><input type="text" name="name" value="{{ old('name', $product->name) }}" required></p>
        <p><textarea name="description">{{ old('description', $product->description) }}</textarea></p>
        <p><input type="number" name="price" value="{{ old('price', $product->price) }}" required></p>
        <p><input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required></p>
        <button type="submit">Update</button>
    </form>
@endsection