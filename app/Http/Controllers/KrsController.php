<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class KrsController extends Controller
{
    public function index() {
        $user = Auth::user();

        if ($user->role == 'mahasiswa') {
            $data_krs = Krs::with(['mahasiswa', 'matakuliah'])
                ->where('NIM', $user->username)
                ->get();
            
            $matakuliah_tersedia = Matakuliah::orderBy('semester', 'asc')->get();
            return view('krs.index', compact('data_krs', 'matakuliah_tersedia'));
        } else {
            // Admin melihat semua data dikelompokkan per NIM
            $data_krs = Krs::with(['mahasiswa', 'matakuliah'])
                ->orderBy('NIM', 'asc')
                ->get();

            return view('krs.index', compact('data_krs'));
        }
    }

    public function create() {
        if (Auth::user()->role != 'admin') return abort(403);
        
        $mahasiswa = Mahasiswa::all();
        $matakuliah = Matakuliah::all();
        return view('krs.form', compact('mahasiswa', 'matakuliah'));
    }

    public function store(Request $request) {
        $user = Auth::user();
        $nim = ($user->role == 'admin') ? $request->NIM : $user->username;

        if (!$request->has('selected_mk')) {
            return redirect()->back()->with('error', 'Pilih minimal satu mata kuliah.');
        }

        foreach ($request->selected_mk as $kode_mk) {
            $exists = Krs::where('NIM', $nim)->where('Kode_mk', $kode_mk)->exists();
            if (!$exists) {
                Krs::create([
                    'NIM' => $nim,
                    'Kode_mk' => $kode_mk,
                    // ADMIN INPUT = LANGSUNG DISETUJUI
                    'status' => ($user->role == 'admin') ? 'Disetujui' : 'Pending'
                ]);
            }
        }

        return redirect()->route('krs.index')->with('success', 'Data KRS berhasil diperbarui!');
    }

    public function approveAll($nim) {
        Krs::where('NIM', $nim)->where('status', 'Pending')->update(['status' => 'Disetujui']);
        return redirect()->back()->with('success', 'Semua mata kuliah NIM ' . $nim . ' disetujui.');
    }

    public function updateStatus(Request $request, $nim, $kode_mk) {
        Krs::where('NIM', $nim)->where('Kode_mk', $kode_mk)->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Status berhasil diubah.');
    }

    public function destroy($nim, $kode_mk) {
        Krs::where('NIM', $nim)->where('Kode_mk', $kode_mk)->delete();
        return redirect()->back()->with('success', 'Mata kuliah berhasil dihapus dari daftar.');
    }

    public function cetak() {
        $user = Auth::user();
        $data_krs = ($user->role == 'mahasiswa') 
            ? Krs::with(['mahasiswa', 'matakuliah'])->where('NIM', $user->username)->get()
            : Krs::with(['mahasiswa', 'matakuliah'])->get();

        $pdf = Pdf::loadView('krs.cetak', compact('data_krs'));
        return $pdf->stream('krs-' . ($user->username ?? 'admin') . '.pdf');
    }
}