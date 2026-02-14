<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function showRegistrationForm() {
        return view('auth.register');
    }

    public function register(Request $request) {
        // 1. Validasi Input
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|unique:users,username|max:50',
            'password' => 'required|min:6',
            'role' => 'required|in:mahasiswa,dosen,admin'
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi!',
            'username.required' => 'NIM/NIP/Username tidak boleh kosong.',
            'username.unique' => 'NIM/NIP/Username ini sudah memiliki akun!',
            'username.max' => 'NIM/NIP maksimal 50 karakter.',
            'password.min' => 'Password minimal 6 karakter.',
            'role.required' => 'Pilih peran Anda (Mahasiswa/Dosen/Admin).'
        ]);

        DB::beginTransaction();
        try {
            // 2. Simpan ke tabel USERS (Buat Akun Login)
            User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'nama_lengkap' => $request->nama_lengkap,
            ]);

            // 3. Logika Simpan ke Tabel Identitas (Master Data)
            if ($request->role == 'mahasiswa') {
                // Cek apakah NIM sudah ada di tabel Mahasiswa?
                $mhsExists = DB::table('Mahasiswa')->where('NIM', $request->username)->exists();
                
                if (!$mhsExists) {
                    DB::table('Mahasiswa')->insert([
                        'NIM' => $request->username,
                        'Nama' => $request->nama_lengkap,
                        'Semester' => 1
                    ]);
                }
            } elseif ($request->role == 'dosen') {
                // Cek apakah NIP sudah ada di tabel Dosen?
                $dosenExists = DB::table('Dosen')->where('NIP', $request->username)->exists();
                
                if (!$dosenExists) {
                    DB::table('Dosen')->insert([
                        'NIP' => $request->username,
                        'Nama' => $request->nama_lengkap,
                    ]);
                }
            }

            DB::commit();
            return redirect('/login')->with('success', 'Akun berhasil dibuat! Silakan login.');
            
        } catch (\Exception $e) {
            DB::rollback();
            // Memberikan pesan error yang lebih rapi tanpa kode SQL yang menakutkan
            return back()->withInput()->withErrors(['username' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
}