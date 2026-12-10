@extends('layouts.app')

@section('title', 'Rekap Transaksi')

@section('content')
    <h2 class="mb-3">Transaksi</h2>

    <div class="mb-3">
        <a href="{{ route('transaksi.create') }}" class="btn btn-success btn-sm">Tambah</a>
        <a href="{{ route('transaksi.index') }}" class="btn btn-primary btn-sm">Rekap</a>
        <a href="{{ route('transaksi.detail') }}" class="btn btn-warning btn-sm">Rekap Detail</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 100px;">Aksi</th>
                        <th>ID</th>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td>
                                <a href="{{ route('transaksi.show', $transaction) }}" class="btn btn-warning btn-sm">View</a>
                            </td>
                            <td>{{ $transaction->id }}</td>
                            <td>{{ $transaction->invoice_number }}</td>
                            <td>{{ date('d-m-Y', strtotime($transaction->transaction_date)) }}</td>
                            <td class="text-end">Rp {{ number_format($transaction->total_amount, 2, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $transactions->links() }}
    </div>
@endsection