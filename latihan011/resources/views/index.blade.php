@extends('app')

@section('title', 'Daftar Produk')

@section('content')

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4 class="mb-0">Daftar Produk</h4>

        <a href="{{ route('products.create') }}"
           class="btn btn-success">
            + Tambah Produk
        </a>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $product['name'] }}</td>

                        <td>{{ $product['description'] ?? '-' }}</td>

                        <td>
                            Rp {{ number_format($product['price'], 0, ',', '.') }}
                        </td>

                        <td>{{ $product['stock'] }}</td>

                        <td>

                            <a href="{{ route('products.show', $product['id']) }}"
                               class="btn btn-info btn-sm">
                                Detail
                            </a>

                            <a href="{{ route('products.edit', $product['id']) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('products.destroy', $product['id']) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus produk?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    Hapus
                                </button>

                            </form>

                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada produk
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection