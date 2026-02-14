<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm() {
        return view('auth.login');
    }

    public function login(Request $request) {
        // 1. Validasi Input
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            // Custom pesan error jika diperlukan
            'username.required' => 'Username/NIM/NIP wajib diisi.',
            'password.required' => 'Password tidak boleh kosong.',
        ]);

        // 2. Proses Autentikasi
        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();

            // Ambil data user yang login
            $user = Auth::user();

            // 3. Pesan Berhasil untuk SweetAlert
            // Mengirimkan flash session 'success' yang akan ditangkap di View
            session()->flash('success', 'Selamat Datang, ' . $user->username . '! Anda berhasil masuk.');

            // 4. Logika Redirect berdasarkan Role
            if ($user->role == 'admin') {
                return redirect()->intended('/dashboard');
            } elseif ($user->role == 'dosen') {
                return redirect()->intended('/dashboard'); // Arahkan ke dashboard dosen jika ada
            } else {
                return redirect()->intended('/dashboard'); // Arahkan ke dashboard mahasiswa
            }
        }

        // 5. Gagal Login
        // Mengirimkan error yang akan memicu Pop-up Merah SweetAlert
        return back()->withErrors([
            'username' => 'Identitas tersebut tidak cocok dengan data kami.',
        ])->onlyInput('username');
    }

    public function logout(Request $request) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Tambahkan pesan sukses logout
        return redirect('/login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}