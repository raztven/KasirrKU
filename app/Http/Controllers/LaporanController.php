<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $penjualan = DB::table('penjualan')
            ->leftJoin('pelanggan', 'pelanggan.id', '=', 'penjualan.id_pelanggan')
            ->leftJoin('detail_penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id')
            ->leftJoin('produk', 'produk.id', '=', 'detail_penjualan.id_produk')
            ->select(
                'penjualan.id',
                'penjualan.tanggal_penjualan',
                'pelanggan.nama_pelanggan',
                DB::raw('GROUP_CONCAT(CONCAT(produk.nama_produk, " (", detail_penjualan.jumlah_produk, ")") SEPARATOR ", ") as jumlah_produk'),
                'penjualan.total_harga'
            )
            ->groupBy('penjualan.id', 'penjualan.tanggal_penjualan', 'pelanggan.nama_pelanggan', 'penjualan.total_harga')
            ->orderBy('penjualan.tanggal_penjualan', 'desc')
            ->get();

        return view('laporan', compact('penjualan'));
    }
}
