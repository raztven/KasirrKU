<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    function dashboard()
    {
        $totalPelanggan = Pelanggan::count();
        $totalProduk = Produk::count();
        $totalPenjualan = Penjualan::count();
        $totalUser = User::count();

        return view('dashboard', compact('totalPelanggan', 'totalProduk', 'totalPenjualan', 'totalUser'));
    }
}
