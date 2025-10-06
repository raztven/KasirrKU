<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    function index(){
        $produk = Produk::all();
        return view('produk', compact('produk'));
    }

    function produk_tambah(){
        return view('produk_tambah');
    }

    function produk_submit(Request $request){
        $data = new Produk();
        $data->nama_produk = $request->nama_produk;
        $data->harga = $request->harga;
        $data->stok = $request->stok;

        $data->save();

        return redirect('/produk')->with('sukses', 'Berhasil Menambahkan Data');
    }

    function hapus($id) {
        $data = produk::find($id);
        $data->delete();
        return redirect('/produk')->with('sukses', 'Berhasil Menghapus Data');
    }

    function edit($id) {
        $data = Produk::find($id);        
        return view('produk_edit', compact('data'));
    }
    function edit_submit(Request $request, $id) {
        $data = Produk::find($id);        
        
        $data->nama_Produk =$request->input('nama_produk');
        $data->harga =$request->input('harga');
        $data->stok =$request->input('stok');

        $data->save();
        return redirect('/produk')->with('sukses', 'Berhasil Mengedit');
    }
}
