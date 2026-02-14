<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profil.index'); 
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'foto'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password'     => 'nullable|min:8|confirmed',
        ]);

        // 1. Update Nama
        $user->nama_lengkap = $request->nama_lengkap;

        // 2. Update Password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // 3. Update Foto Profil
        if ($request->hasFile('foto')) {
            // Hapus foto lama dari storage jika bukan foto default
            if ($user->foto && Storage::exists('public/profiles/' . $user->foto)) {
                Storage::delete('public/profiles/' . $user->foto);
            }

            // Beri nama unik: timestamp_username.ekstensi
            $fileName = time() . '_' . $user->username . '.' . $request->foto->extension();
            
            // Simpan ke storage/app/public/profiles
            $request->foto->storeAs('public/profiles', $fileName);
            
            // Simpan nama filenya saja ke database
            $user->foto = $fileName;
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}