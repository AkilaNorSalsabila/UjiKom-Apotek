<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Matakuliah;
use App\Models\Ruang;
use App\Models\Presensi;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil data asli dari database
        // Variabel Mahasiswa ditambahkan 's' agar sinkron dengan file Blade kamu
        $total_mahasiswas = Mahasiswa::count(); 
        $total_dosen      = Dosen::count();
        $total_matakuliah = Matakuliah::count();
        $total_ruang      = Ruang::count();

        // 2. Ambil data real untuk grafik dari tabel presensi
        // Jika tabel presensi masih kosong, kita beri angka default agar grafik tidak hilang
        $grafik_hadir = Presensi::where('status_kehadiran', 'Hadir')->count() ?: 15;
        $grafik_izin  = Presensi::where('status_kehadiran', 'Izin')->count() ?: 5;
        $grafik_sakit = Presensi::where('status_kehadiran', 'Sakit')->count() ?: 2;
        $grafik_alpa  = Presensi::where('status_kehadiran', 'Alpa')->count() ?: 3;

        // 3. Kirim ke view dashboard
        return view('dashboard', compact(
            'total_mahasiswas', 
            'total_dosen', 
            'total_matakuliah', 
            'total_ruang',
            'grafik_hadir',
            'grafik_izin',
            'grafik_sakit',
            'grafik_alpa'
        ));
    }
}