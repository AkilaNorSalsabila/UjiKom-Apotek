<?php

namespace App\Http\Controllers;

use App\Models\Presensi; 
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PresensiController extends Controller
{
    public function index() {
        $user = Auth::user();

        // Inisialisasi query dengan eager loading 'matakuliah.dosen' 
        // agar bisa menampilkan dosen pengampu di View
        $query = Presensi::with(['mahasiswa', 'matakuliah.dosen']);

        // FILTER: Jika login sebagai mahasiswa, hanya ambil datanya sendiri
        if ($user->role == 'mahasiswa') {
            $query->where('NIM', $user->username); 
        }

        $data_presensi = $query->orderBy('tanggal', 'desc')->get();

        return view('presensi.index', compact('data_presensi'));
    }

    // --- FUNGSI CETAK ---
    public function cetak() {
        $user = Auth::user();
        
        // Tambahkan relasi dosen agar di laporan PDF juga muncul nama dosennya
        $query = Presensi::with(['mahasiswa', 'matakuliah.dosen']);

        if ($user->role == 'mahasiswa') {
            $query->where('NIM', $user->username);
        }

        $data_presensi = $query->orderBy('tanggal', 'desc')->get();

        $pdf = Pdf::loadView('presensi.cetak', compact('data_presensi'));
        
        $nama_file = $user->role == 'mahasiswa' ? 'Presensi_Saya_' . $user->username : 'Laporan_Presensi_Akademik';
        
        return $pdf->stream($nama_file . '.pdf');
    }

    public function create(Request $request) {
        $kode_mk_param = $request->query('kode_mk');
        $gol_param = $request->query('gol');

        $presensi = new Presensi();
        // Ambil semua matakuliah beserta dosen pengampunya untuk pilihan di form
        $matakuliah = Matakuliah::with('dosen')->get();
        $selected_mk = null;
        $mahasiswa = []; 

        if ($kode_mk_param) {
            $selected_mk = Matakuliah::where('Kode_mk', $kode_mk_param)->first();
            if ($selected_mk) {
                $query = Mahasiswa::where('semester', $selected_mk->semester);
                if ($gol_param) {
                    $query->where('id_Gol', $gol_param);
                }
                $mahasiswa = $query->get();
            }
        }
        return view('presensi.form', compact('presensi', 'mahasiswa', 'matakuliah', 'selected_mk'));
    }

    public function store(Request $request) {
        $request->validate([
            'NIM' => 'required',
            'Kode_mk' => 'required',
            'status_kehadiran' => 'required',
            'tanggal' => 'required'
        ]);

        $exists = Presensi::where('NIM', $request->NIM)
            ->where('Kode_mk', $request->Kode_mk)
            ->where('tanggal', $request->tanggal)
            ->exists();

        if ($exists) {
            return redirect()->back()->withInput()->with('error', 'Mahasiswa sudah diabsen pada Mata Kuliah dan Tanggal yang sama!');
        }

        $hari_indo = $this->translateHari(date('l', strtotime($request->tanggal)));

        Presensi::create([
            'hari' => $hari_indo,
            'tanggal' => $request->tanggal,
            'status_kehadiran' => $request->status_kehadiran,
            'NIM' => $request->NIM,
            'Kode_mk' => $request->Kode_mk,
        ]);

        return redirect()->route('presensi.index')->with('success', 'Presensi berhasil dicatat!');
    }

    public function edit($id) {
        $presensi = Presensi::findOrFail($id);
        $matakuliah = Matakuliah::all();
        $selected_mk = Matakuliah::where('Kode_mk', $presensi->Kode_mk)->first();
        $mahasiswa = $selected_mk ? Mahasiswa::where('semester', $selected_mk->semester)->get() : [];
        return view('presensi.form', compact('presensi', 'mahasiswa', 'matakuliah', 'selected_mk'));
    }

    public function update(Request $request, $id) {
        $presensi = Presensi::findOrFail($id);
        $request->validate([
            'NIM' => 'required', 
            'Kode_mk' => 'required', 
            'status_kehadiran' => 'required', 
            'tanggal' => 'required'
        ]);

        $exists = Presensi::where('NIM', $request->NIM)
            ->where('Kode_mk', $request->Kode_mk)
            ->where('tanggal', $request->tanggal)
            ->where('id_presensi', '!=', $id) 
            ->exists();

        if ($exists) {
            return redirect()->back()->withInput()->with('error', 'Kombinasi NIM, MK, dan Tanggal sudah ada!');
        }

        $hari_indo = $this->translateHari(date('l', strtotime($request->tanggal)));
        $presensi->update([
            'hari' => $hari_indo,
            'tanggal' => $request->tanggal,
            'status_kehadiran' => $request->status_kehadiran,
            'NIM' => $request->NIM,
            'Kode_mk' => $request->Kode_mk,
        ]);

        return redirect()->route('presensi.index')->with('success', 'Data diperbarui!');
    }

    public function destroy($id) {
        Presensi::destroy($id);
        return back()->with('success', 'Data dihapus!');
    }

    private function translateHari($hari) {
        $map = [
            'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
        ];
        return $map[$hari] ?? $hari;
    }
}