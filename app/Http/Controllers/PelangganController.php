<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    function pelanggan_tampil(){
        $pelanggan = Pelanggan::all();
        return view('pelanggan', compact('pelanggan'));
    }
    
    function pelanggan_submit(Request $request){
        $data = new Pelanggan();
        $data->nama_pelanggan = $request->nama_pelanggan;
        $data->alamat = $request->alamat;
        $data->no_telepon = $request->no_telepon;

        $data->save();

        return redirect('/pelanggan')->with('sukses', 'Berhasil Menambahkan Data');
    }
    function hapus($id) {
        $data = Pelanggan::find($id);
        $data->delete();
        return redirect('/pelanggan')->with('sukses', 'Berhasil Menghapus Data');
    }
    function edit($id) {
        $data = Pelanggan::find($id);        
        return view('pelanggan_edit', compact('data'));
    }
    function edit_submit(Request $request, $id) {
        $data = Pelanggan::find($id);        
        
        $data->nama_pelanggan =$request->input('nama_pelanggan');
        $data->alamat =$request->input('alamat');
        $data->no_telepon =$request->input('no_telepon');

        $data->save();
        return redirect('/pelanggan')->with('sukses', 'Berhasil Mengedit');
    }
}
