<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Matakuliah;
use App\Models\Ruang;
use App\Models\Golongan;
use App\Models\Krs; 
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JadwalController extends Controller
{
    public function index(Request $request) {
        $user = Auth::user();
        
        // 1. Tentukan semester default
        $semester_default = 1; 

        if ($user->role == 'mahasiswa') {
            // Kita ambil data mhs menggunakan array agar aman dari masalah Case Sensitive (Huruf Besar/Kecil)
            $mhs = DB::table('mahasiswa')->where('NIM', $user->username)->first();
            
            if ($mhs) {
                // Mengkonversi objek ke array agar bisa dicek tanpa peduli S besar atau s kecil
                $mhsArray = (array)$mhs;
                // Cari mana yang ada: 'semester' atau 'Semester'
                $semester_default = $mhsArray['semester'] ?? $mhsArray['Semester'] ?? 1;
            }
        }

        // 2. Ambil input semester dari filter dropdown, jika tidak ada, pakai default mhs
        $semester_dipilih = $request->get('semester', $semester_default);

        // 3. Ambil JADWAL UMUM (difilter berdasarkan semester untuk tabel admin/umum)
        $data_jadwal = Jadwal::whereHas('matakuliah', function($query) use ($semester_dipilih) {
            $query->where('semester', $semester_dipilih);
        })
        ->with(['matakuliah.pengampu.dosen', 'ruang', 'golongan'])
        ->get();
        
        // 4. Inisialisasi variabel jadwal_saya
        $jadwal_saya = collect(); 

        if ($user->role == 'dosen') {
            // Logika Dosen: Username adalah NIP
            $jadwal_saya = Jadwal::whereHas('matakuliah.pengampu', function($query) use ($user) {
                $query->where('NIP', $user->username); 
            })->with(['matakuliah.pengampu.dosen', 'ruang', 'golongan'])->get();

        } elseif ($user->role == 'mahasiswa') {
            // Logika Mahasiswa: Username adalah NIM
            $nim = $user->username; 
            
            // Ambil daftar Kode_mk dari tabel KRS berdasarkan NIM tersebut
            $krs_mhs = Krs::where('NIM', $nim)->pluck('Kode_mk');

            // Ambil jadwal yang Kode_mk nya ada di dalam daftar KRS mahasiswa
            $jadwal_saya = Jadwal::whereIn('Kode_mk', $krs_mhs)
                ->with(['matakuliah.pengampu.dosen', 'ruang', 'golongan'])
                ->get();
        }

        return view('jadwal.index', compact('data_jadwal', 'jadwal_saya', 'semester_dipilih'));
    }

    public function create() {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('jadwal.index')->with('error', 'Hanya Admin yang boleh menambah jadwal.');
        }
        $data['matakuliah'] = Matakuliah::all();
        $data['ruang'] = Ruang::all();
        $data['golongan'] = Golongan::all();
        $data['hari_list'] = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        return view('jadwal.form', $data);
    }

    public function store(Request $request) {
        $request->validate([
            'hari' => 'required',
            'Kode_mk' => 'required',
            'id_ruang' => 'required',
            'id_Gol' => 'required'
        ]);

        $exists = Jadwal::where('hari', $request->hari)
                        ->where('id_ruang', $request->id_ruang)
                        ->where('id_Gol', $request->id_Gol)
                        ->exists();

        if ($exists) {
            return redirect()->back()->withErrors('Jadwal bentrok! Ruangan sudah terisi.')->withInput();
        }

        Jadwal::create($request->only(['hari', 'Kode_mk', 'id_ruang', 'id_Gol']));
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function destroy($hari, $mk, $ruang, $gol) {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('jadwal.index')->with('error', 'Hanya Admin yang boleh menghapus jadwal.');
        }

        Jadwal::where('hari', $hari)
              ->where('Kode_mk', $mk)
              ->where('id_ruang', $ruang)
              ->where('id_Gol', $gol)
              ->delete();

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus!');
    }

    public function cetak(Request $request) {
        $semester_dipilih = $request->get('semester', 1);
        $data_jadwal = Jadwal::whereHas('matakuliah', function($query) use ($semester_dipilih) {
            $query->where('semester', $semester_dipilih);
        })->with(['matakuliah.pengampu.dosen', 'ruang', 'golongan'])->get();
        
        $pdf = Pdf::loadView('jadwal.cetak', compact('data_jadwal', 'semester_dipilih'));
        return $pdf->stream('Laporan_Jadwal_Kuliah_Semester_'.$semester_dipilih.'.pdf');
    }
}