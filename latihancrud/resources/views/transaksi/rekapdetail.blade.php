@extends('layouts.app')

@section('title', 'Rekap Detail Transaksi')

@section('content')
    <h2 class="mb-3">Rekap Detail</h2>

    <div class="mb-3">
        <a href="{{ route('transaksi.create') }}" class="btn btn-success btn-sm">Tambah</a>
        <a href="{{ route('transaksi.index') }}" class="btn btn-primary btn-sm">Rekap</a>
        <a href="{{ route('transaksi.detail') }}" class="btn btn-warning btn-sm">Rekap Detail</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No. Invoice</th>
                        <th>Tanggal Transaksi</th>
                        <th>Kode Item</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Quantity</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp
                    @forelse ($details as $detail)
                        @php $grandTotal += $detail->subtotal; @endphp
                        <tr>
                            <td>{{ $detail->transaction->invoice_number }}</td>
                            <td>{{ date('Y-m-d', strtotime($detail->transaction->transaction_date)) }}</td>
                            <td>{{ $detail->product_id }}</td>
                            <td>{{ $detail->product->name }}</td>
                            <td>{{ $detail->product->description ?? '-' }}</td>
                            <td class="text-end">{{ number_format($detail->price, 2, '.', '') }}</td>
                            <td class="text-end">{{ $detail->quantity }}</td>
                            <td class="text-end">{{ number_format($detail->subtotal, 2, '.', '') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada data detail transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="7" class="text-end fw-bold">Grand Total:</td>
                        <td class="text-end fw-bold text-primary">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection