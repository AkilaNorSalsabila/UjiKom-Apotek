<?php

namespace App\Http\Controllers;

use App\Models\Pengampu;
use App\Models\Matakuliah;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PengampuController extends Controller
{
    public function index() {
        // Mengelompokkan berdasarkan Kode_mk agar satu baris per mata kuliah
        $data_pengampu = Pengampu::with(['matakuliah', 'dosen'])
            ->get()
            ->groupBy('Kode_mk'); 
            
        return view('pengampu.index', compact('data_pengampu'));
    }

    public function create() {
        $matakuliah = Matakuliah::all();
        $dosen = Dosen::all();
        return view('pengampu.form', compact('matakuliah', 'dosen'));
    }

    public function store(Request $request) {
        $request->validate([
            'Kode_mk' => 'required',
            'NIP' => 'required'
        ]);

        $exists = Pengampu::where('Kode_mk', $request->Kode_mk)
                          ->where('NIP', $request->NIP)
                          ->exists();
                          
        if ($exists) {
            return redirect()->back()->with('error', 'Dosen tersebut sudah terdaftar sebagai pengampu MK ini.');
        }

        Pengampu::create($request->all());
        return redirect()->route('pengampu.index')->with('success', 'Data Pengampu berhasil ditambah.');
    }

    // Nama method disesuaikan dengan route('pengampu.hapus')
    public function hapus($kode_mk, $nip) {
        Pengampu::where('Kode_mk', $kode_mk)
                ->where('NIP', $nip)
                ->delete();
                
        return redirect()->route('pengampu.index')->with('success', 'Dosen berhasil dihapus dari tim pengampu.');
    }

    public function cetak() {
        // Untuk PDF juga dikelompokkan agar tampilannya rapi
        $data_pengampu = Pengampu::with(['matakuliah', 'dosen'])
            ->get()
            ->groupBy('Kode_mk');
            
        $pdf = Pdf::loadView('pengampu.cetak', compact('data_pengampu'));
        return $pdf->stream('Laporan_Pengampu_MK.pdf');
    }
}