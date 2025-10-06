<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    // Tampilkan daftar pembelian
    public function index()
    {
        $pembelian = DB::table('penjualan')
            ->leftJoin('pelanggan', 'pelanggan.id', '=', 'penjualan.id_pelanggan')
            ->select('penjualan.*', 'pelanggan.nama_pelanggan')
            ->get();

        // Ambil data pelanggan dan produk untuk modal
        $pelanggan = DB::table('pelanggan')->get();
        $produk = DB::table('produk')->get();

        return view('pembelian', compact('pembelian', 'pelanggan', 'produk'));
    }

    // Simpan data pembelian baru
    public function pembelian_submit(Request $request)
    {
        $penjualan = Penjualan::create([
            'id_pelanggan'       => $request->id_pelanggan,
            'tanggal_penjualan'  => now(),
            'total_harga'        => 0,
        ]);

        $total = 0;

        foreach ($request->produk as $idProduk => $jumlah) {
            if ($jumlah > 0) {
                $produk = Produk::findOrFail($idProduk);

                // Cek stok
                if ($produk->stok < $jumlah) {
                    return back()->with('error', "Stok $produk->nama_produk habis");
                }

                // Hitung subtotal
                $subtotal = $produk->harga * $jumlah;
                $total += $subtotal;

                // Simpan detail penjualan
                DetailPenjualan::create([
                    'id_penjualan'   => $penjualan->id,
                    'id_produk'      => $idProduk,
                    'jumlah_produk'  => $jumlah,
                    'sub_total'      => $subtotal,
                ]);

                // Kurangi stok produk
                $produk->stok -= $jumlah;
                $produk->save();
            }
        }

        // Update total harga penjualan
        $penjualan->update(['total_harga' => $total]);

        return redirect('/pembelian')->with('sukses', 'Penjualan berhasil disimpan');
    }

    // Hapus data pembelian
    public function hapus($id)
    {
        $penjualan = Penjualan::findOrFail($id);

        // Hapus semua detail terlebih dahulu
        $penjualan->detail()->delete();

        // Hapus data penjualan utama
        $penjualan->delete();

        return redirect('/pembelian')->with('sukses', 'Data pembelian berhasil dihapus!');
    }

    // Detail pembelian
    public function detail($id)
    {
        $penjualan = Penjualan::with(['pelanggan', 'detail.produk'])->findOrFail($id);
        return view('detail', compact('penjualan'));
    }

    public function laporan()
    {
        
    }
}
