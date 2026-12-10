@extends('layouts.app')

@section('title', 'Form Transaksi')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Form Transaksi</h5>
        </div>
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="tanggal" class="form-label">Tanggal:</label>
                    <input type="date" class="form-control" id="tanggal" name="tanggal"
                           value="{{ old('tanggal', date('Y-m-d')) }}" required>
                </div>
                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan:</label>
                    <input type="text" class="form-control" id="keterangan" name="keterangan"
                           maxlength="200" placeholder="Masukkan Keterangan" value="{{ old('keterangan') }}">
                </div>

                <!-- Input pilih item sementara (tanpa atribut name, jadi tidak ikut terkirim) -->
                <div class="row g-2 mb-3">
                    <div class="col-md-2">
                        <input type="text" class="form-control" id="id_item" placeholder="Klik ID Item"
                               data-bs-toggle="modal" data-bs-target="#itemModal" readonly style="cursor: pointer;">
                    </div>
                    <div class="col-md-2">
                        <input type="text" class="form-control" id="name_item" placeholder="Nama Item" readonly>
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control" id="price_item" placeholder="Harga" readonly>
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control text-end" id="qty_item" placeholder="Qty" value="1" min="1">
                    </div>
                    <div class="col-md-3">
                        <input type="number" class="form-control text-end" id="subtotal_item" placeholder="Subtotal" value="0" readonly>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-success w-100" id="btnAddCart">+</button>
                    </div>
                </div>

                <!-- Keranjang -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 80px;" class="text-center">Aksi</th>
                                <th style="width: 50px;" class="text-center">No</th>
                                <th>Nama Item</th>
                                <th style="width: 150px;" class="text-end">Harga (Rp)</th>
                                <th style="width: 120px;" class="text-center">Qty</th>
                                <th style="width: 180px;" class="text-end">Subtotal (Rp)</th>
                            </tr>
                        </thead>
                        <tbody id="cartBody">
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada item dipilih. Klik ID Item di atas.
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5" class="text-end fw-bold">Grand Total (Rp):</th>
                                <th class="fw-bold text-primary fs-5 text-end" id="grandTotalText">0</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="text-end mt-3">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-lg">Batal</a>
                    <button type="submit" class="btn btn-primary btn-lg" id="btnSubmitTransaction" disabled>Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL PILIH ITEM -->
    <div class="modal fade" id="itemModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Pilih Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <input type="text" class="form-control" id="searchItemInput" placeholder="Cari nama barang...">
                    </div>
                    <div class="table-responsive" style="max-height: 350px;">
                        <table class="table table-hover table-bordered align-middle">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="text-center">Aksi</th>
                                    <th>ID</th>
                                    <th>Nama Barang</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Stok</th>
                                </tr>
                            </thead>
                            <tbody id="itemListBody">
                                @foreach ($products as $product)
                                    <tr>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-warning btn-sm btn-pilih"
                                                    data-bs-dismiss="modal"
                                                    data-id="{{ $product->id }}"
                                                    data-name="{{ $product->name }}"
                                                    data-price="{{ $product->price }}">Pilih</button>
                                        </td>
                                        <td>{{ $product->id }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td class="text-end">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                        <td class="text-end">{{ $product->stock }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let cart = [];

    // 1. Pilih barang dari modal, isi ke form
    $(document).on('click', '.btn-pilih', function () {
        let price = $(this).data('price');
        $('#id_item').val($(this).data('id'));
        $('#name_item').val($(this).data('name'));
        $('#price_item').val(price);
        $('#qty_item').val(1);
        $('#subtotal_item').val(price);
    });

    // 2. Subtotal otomatis saat qty berubah
    $('#qty_item').on('input change', function () {
        let qty = parseInt($(this).val()) || 0;
        let price = parseFloat($('#price_item').val()) || 0;
        $('#subtotal_item').val(qty * price);
    });

    // 3. Cari barang di modal
    $('#searchItemInput').on('keyup', function () {
        let value = $(this).val().toLowerCase();
        $('#itemListBody tr').filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    // 4. Tambah ke keranjang
    $('#btnAddCart').on('click', function () {
        let id = $('#id_item').val();
        let name = $('#name_item').val();
        let price = parseFloat($('#price_item').val());
        let qty = parseInt($('#qty_item').val());

        if (!id) {
            alert('Silakan pilih barang terlebih dahulu!');
            return;
        }
        if (isNaN(qty) || qty <= 0) {
            alert('Jumlah (qty) minimal 1!');
            return;
        }

        // Kalau barang sudah ada, tambah qty-nya
        let existingItem = cart.find(item => item.id == id);
        if (existingItem) {
            existingItem.qty += qty;
            existingItem.subtotal = existingItem.qty * existingItem.price;
        } else {
            cart.push({ id: id, name: name, price: price, qty: qty, subtotal: qty * price });
        }

        // Kosongkan input sementara
        $('#id_item, #name_item, #price_item').val('');
        $('#qty_item').val(1);
        $('#subtotal_item').val(0);

        renderCart();
    });

    // 5. Hapus dari keranjang
    $(document).on('click', '.btn-hapus', function () {
        cart.splice($(this).data('index'), 1);
        renderCart();
    });

    // 6. Gambar ulang tabel keranjang + hitung grand total
    function renderCart() {
        let cartBody = $('#cartBody');
        cartBody.empty();

        if (cart.length === 0) {
            cartBody.html(`
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        Belum ada item dipilih. Klik ID Item di atas.
                    </td>
                </tr>
            `);
            $('#btnSubmitTransaction').prop('disabled', true);
            $('#grandTotalText').text('0');
            return;
        }

        let grandTotal = 0;
        cart.forEach((item, index) => {
            grandTotal += item.subtotal;
            cartBody.append(`
                <tr>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm btn-hapus" data-index="${index}">Hapus</button>
                        <input type="hidden" name="items[${index}][id]" value="${item.id}">
                        <input type="hidden" name="items[${index}][qty]" value="${item.qty}">
                    </td>
                    <td class="text-center">${index + 1}</td>
                    <td>${item.name}</td>
                    <td class="text-end">Rp ${item.price.toLocaleString('id-ID')}</td>
                    <td class="text-center">${item.qty}</td>
                    <td class="text-end">Rp ${item.subtotal.toLocaleString('id-ID')}</td>
                </tr>
            `);
        });

        $('#grandTotalText').text('Rp ' + grandTotal.toLocaleString('id-ID'));
        $('#btnSubmitTransaction').prop('disabled', false);
    }
</script>
@endpush