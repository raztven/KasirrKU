@extends('layouts.app')
@section('title', 'Detail Pembelian')
@section('konten')
<h1 class="mt-4 fw-bold">
    <i class="bi bi-receipt me-2"></i> Detail Pembelian
</h1>

<div class="card shadow-sm rounded-3 mb-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span>Informasi Pembelian</span>
        <div>
            <a href="/pembelian" class="btn btn-danger btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button onclick="window.print()" class="btn btn-success btn-sm">
                <i class="bi bi-printer"></i> Cetak Struk
            </button>
        </div>
    </div>

    <div class="card-body" id="printArea">
        <div class="text-center mb-3">
            <h5 class="fw-bold mb-0">Struk Pembelian</h5>
            <small class="text-muted">
                {{ \Carbon\Carbon::parse($penjualan->tanggal_penjualan)->format('d F Y, H:i') }}
            </small>
            <hr class="my-3">
        </div>

        <table class="table table-borderless">
            <tr>
                <td width="180" class="fw-semibold">Nama Pelanggan</td>
                <td>: {{ $penjualan->pelanggan->nama_pelanggan }}</td>
            </tr>
        </table>

        <table class="table table-striped table-bordered mt-3 align-middle">
            <thead class="table-light text-center">
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Sub Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penjualan->detail as $no => $detail)
                <tr>
                    <td class="text-center">{{ $no + 1 }}</td>
                    <td>{{ $detail->produk->nama_produk }}</td>
                    <td class="text-end">Rp {{ number_format($detail->sub_total / $detail->jumlah_produk, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $detail->jumlah_produk }}</td>
                    <td class="text-end">Rp {{ number_format($detail->sub_total, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total</th>
                    <th class="text-end">Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>

        <div class="text-center mt-4">
            <p class="mb-0 fw-semibold">Terima kasih telah bertransaksi!</p>
            <small class="text-muted">Harap simpan struk ini sebagai bukti pembelian.</small>
        </div>
    </div>
</div>

{{-- CSS untuk mode cetak --}}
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