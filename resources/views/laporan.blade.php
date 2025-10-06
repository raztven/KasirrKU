@extends('layouts.app')
@section('title', 'Laporan Penjualan')
@section('konten')
<h1 class="mt-4 fw-bold">
    <i class="bi bi-receipt me-2"></i> Laporan Penjualan
</h1>

<div class="card shadow-sm rounded-3 mb-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span>Data Laporan Penjualan</span>
        <div>
            <a href="/dashboard" class="btn btn-danger btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button onclick="window.print()" class="btn btn-success btn-sm">
                <i class="bi bi-printer"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="card-body" id="printArea">
        <div class="text-center mb-3">
            <h5 class="fw-bold mb-0">Laporan Penjualan</h5>
            <small class="text-muted">
                Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y, H:i') }}
            </small>
            <hr class="my-3">
        </div>

        <table class="table table-striped table-bordered mt-3 align-middle">
            <thead class="table-light text-center">
                <tr>
                    <th>No</th>
                    <th>Tanggal Penjualan</th>
                    <th>Nama Pelanggan</th>
                    <th>Produk (Jumlah)</th>
                    <th>Total Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penjualan as $index => $data)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($data->tanggal_penjualan)->format('d-m-Y H:i') }}</td>
                    <td>{{ $data->nama_pelanggan }}</td>
                    <td>{{ $data->jumlah_produk }}</td>
                    <td class="text-end">Rp {{ number_format($data->total_harga, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada data penjualan</td>
                </tr>
                @endforelse
            </tbody>
            @if ($penjualan->count() > 0)
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total Keseluruhan</th>
                    <th class="text-end">
                        Rp {{ number_format($penjualan->sum('total_harga'), 0, ',', '.') }}
                    </th>
                </tr>
            </tfoot>
            @endif
        </table>

        <div class="text-center mt-4">
            <p class="mb-0 fw-semibold">Terima kasih telah bertransaksi di toko kami!</p>
            <small class="text-muted">Laporan ini dibuat secara otomatis oleh sistem penjualan.</small>
        </div>
    </div>
</div>

{{-- CSS Mode Cetak --}}
<style>
    @media print {
        body * {
            visibility: hidden;
        }

        #printArea,
        #printArea * {
            visibility: visible;
        }

        #printArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 20px;
        }

        .card-header,
        .btn,
        h1 {
            display: none !important;
        }

        table {
            font-size: 12px;
        }

        th,
        td {
            padding: 4px !important;
        }
    }
</style>
@endsection