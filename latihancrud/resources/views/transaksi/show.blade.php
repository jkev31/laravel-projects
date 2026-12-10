@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Detail Transaksi</h5>
            <div class="d-print-none">
                <button type="button" id="btnCetak" class="btn btn-light btn-sm">Cetak</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
        </div>
        <div class="card-body">

            <!-- Header transaksi -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td class="fw-bold" style="width: 140px;">No. Invoice</td>
                            <td>: <span class="badge bg-info text-dark fs-6">{{ $transaction->invoice_number }}</span></td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Tanggal</td>
                            <td>: {{ date('d-m-Y', strtotime($transaction->transaction_date)) }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td class="fw-bold" style="width: 140px;">Keterangan</td>
                            <td>: {{ $transaction->description ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Dibuat Pada</td>
                            <td>: {{ $transaction->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Detail item -->
            <h6 class="fw-bold border-bottom pb-2">Daftar Item</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 50px;" class="text-center">No</th>
                            <th>Nama Item</th>
                            <th style="width: 170px;" class="text-end">Harga Satuan (Rp)</th>
                            <th style="width: 100px;" class="text-center">Qty</th>
                            <th style="width: 180px;" class="text-end">Subtotal (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($details as $detail)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $detail->product->name }}</td>
                                <td class="text-end">Rp {{ number_format($detail->price, 2, ',', '.') }}</td>
                                <td class="text-center">{{ $detail->quantity }}</td>
                                <td class="text-end">Rp {{ number_format($detail->subtotal, 2, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">
                                    Tidak ada item dalam transaksi ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end fw-bold fs-5">Grand Total:</th>
                            <th class="text-end fw-bold text-primary fs-5">
                                Rp {{ number_format($transaction->total_amount, 2, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $('#btnCetak').on('click', function () {
        window.print();
    });
</script>
@endpush