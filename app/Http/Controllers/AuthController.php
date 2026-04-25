<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index()
    {
        if (session('user_id')) {
            return redirect(session('role') === 'admin' ? '/admin' : '/mahasiswa');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return redirect('/auth')->with('flash_message', 'Username tidak ditemukan.')->with('flash_type', 'danger');
        }

        if (!Hash::check($request->password, $user->password)) {
            return redirect('/auth')->with('flash_message', 'Password salah.')->with('flash_type', 'danger');
        }

        session([
            'user_id'  => $user->id,
            'role'     => $user->role,
            'nama'     => $user->nama,
            'username' => $user->username,
        ]);

        return redirect($user->role === 'admin' ? '/admin' : '/mahasiswa');
    }

    public function register()
    {
        if (session('user_id') && session('role') !== 'admin') {
            return redirect('/mahasiswa');
        }
        return view('auth.register');
    }

    public function tambah(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => 'required|string|unique:users,username|max:50',
            'npm'      => 'required|string|max:20',
            'email'    => 'required|email|max:100',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'nama'     => $request->nama,
            'username' => $request->username,
            'npm'      => $request->npm,
            'email'    => $request->email,
            'no_telp'  => $request->telp,
            'password' => Hash::make($request->password),
            'role'     => 'mahasiswa',
        ]);

        if (session('role') === 'admin') {
            return redirect('/peminjaman/tambah')->with('flash_message', 'Mahasiswa baru berhasil didaftarkan. Anda dapat mencari mahasiswa tersebut sekarang.')->with('flash_type', 'success');
        }

        return redirect('/auth')->with('flash_message', 'Registrasi berhasil! Silakan login.')->with('flash_type', 'success');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/auth')->with('flash_message', 'Anda telah logout.')->with('flash_type', 'info');
    }
}
