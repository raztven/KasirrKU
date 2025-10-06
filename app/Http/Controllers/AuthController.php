<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    function login_tampil(){
        return view('login');
    }
 
    function login_submit(Request $request){
        $data = $request->only('username', 'password');
        if (Auth::attempt($data)) {
            $request->session()->regenerate();

            return redirect('/')->with('sukses', 'Selamat Anda Berhasil Login');
        }
        return redirect('/login')->with('gagal', 'Username atau Password anda salah, Silahkan coba lagi');
    }

    function register_tampil(){
        return view('register');
    }

    function register_submit(Request $request){
        $request->validate([
            'username' => 'string|unique:users,username',
            'password' => 'string|min:4'
        ],[
            'username' => 'Username ini sudah digunakan',
            'password' => 'Password Minimal 4 Karakter'
        ]);

        $user = new User(); 
        $user->nama = $request->nama;
        $user->username = $request->username;
        $user->password = bcrypt($request->password);
        $user->level = $request->level;

        $user->save();

        return redirect('/login')->with('sukses', 'Registrasi Berhasil');
    }
    function logout(){
        Auth::logout();
        return redirect('/login')->with('sukses', 'Berhasil Logout');
    }
}
