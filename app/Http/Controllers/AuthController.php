<?php

namespace App\Http\Controllers;

use App\Mock\Pengguna;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function form()
    {
        if (session()->has('pengguna')) {
            return redirect('/'.session('role'));
        }

        return view('auth.login', ['akun' => Pengguna::semua(), 'kataSandi' => Pengguna::KATA_SANDI]);
    }

    public function proses(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $akun = Pengguna::semua()[$data['email']] ?? null;

        // Pesan sengaja dibuat umum agar tidak membocorkan apakah email terdaftar.
        if (! $akun || ! hash_equals(Pengguna::KATA_SANDI, $data['password'])) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->put(['pengguna' => $akun + ['email' => $data['email']], 'role' => $akun['role']]);

        return redirect('/'.$akun['role']);
    }

    public function keluar(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
