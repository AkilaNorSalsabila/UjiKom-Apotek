<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\MataKuliah;
use Illuminate\Database\QueryException;

class MataKuliahController extends Controller
{
    public function index()
    {
        // Perbaikan: Diurutkan berdasarkan Kode MK agar rapi sesuai urutan MK_1_1, MK_1_2, dst.
        $data_mk = MataKuliah::orderBy('Kode_mk', 'asc')->get();
        return view('matakuliah.index', compact('data_mk'));
    }

    public function create(Request $request)
    {
        // Ambil input semester dari form jika ada (untuk auto-generate yang lebih akurat)
        // Jika belum ada input, default ke semester 1
        $selectedSemester = $request->get('semester', 1);

        // 1. Cari data terakhir pada semester yang dipilih
        // Contoh: cari yang kodenya LIKE "MK_2_%"
        $lastMK = MataKuliah::where('Kode_mk', 'LIKE', "MK_{$selectedSemester}_%")
                             ->orderBy('Kode_mk', 'desc')
                             ->first();

        if (!$lastMK) {
            // Jika belum ada mata kuliah di semester tersebut, mulai dari urutan 1
            $newCode = "MK_{$selectedSemester}_1";
        } else {
            // 2. Pecah string MK_2_5 menjadi array [MK, 2, 5]
            $parts = explode('_', $lastMK->Kode_mk);
            
            if(count($parts) >= 3) {
                $lastNumber = (int)$parts[2]; 
                $newNumber = $lastNumber + 1;
                $newCode = "MK_{$selectedSemester}_{$newNumber}";
            } else {
                $newCode = "MK_{$selectedSemester}_1";
            }
        }

        $mk = new MataKuliah();
        $mk->Kode_mk = $newCode;
        $mk->semester = $selectedSemester; // Set default semester di form

        return view('matakuliah.form', compact('mk'));
    }

    public function store(Request $request) 
    {
        $request->validate([
            'Kode_mk' => 'required|unique:matakuliah,Kode_mk', 
            'Nama_mk' => 'required|string|max:100',
            'sks'     => 'required|numeric|min:1|max:6',
            'semester'=> 'required|numeric|min:1|max:8',
        ], [
            'Kode_mk.unique' => 'Kode Mata Kuliah ini sudah terdaftar!',
            'Kode_mk.required' => 'Kode Mata Kuliah wajib diisi.',
            'Nama_mk.required' => 'Nama Mata Kuliah tidak boleh kosong.',
            'sks.max' => 'SKS maksimal adalah 6.',
            'semester.max' => 'Semester maksimal adalah 8.',
        ]);

        MataKuliah::create($request->all());
        
        return redirect()->route('matakuliah.index')
                         ->with('success', 'Mata kuliah ' . $request->Nama_mk . ' berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $mk = MataKuliah::where('Kode_mk', $id)->firstOrFail();
        return view('matakuliah.form', compact('mk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Nama_mk' => 'required|string|max:100',
            'sks'     => 'required|numeric|min:1|max:6',
            'semester'=> 'required|numeric|min:1|max:8',
        ]);

        $mk = MataKuliah::where('Kode_mk', $id)->firstOrFail();
        $mk->update($request->all());

        return redirect()->route('matakuliah.index')
                         ->with('success', 'Data Mata Kuliah berhasil diperbarui!');
    }

    public function destroy($id)
    {
        try {
            $mk = MataKuliah::where('Kode_mk', $id)->firstOrFail();
            $nama = $mk->Nama_mk;
            $mk->delete();

            return redirect()->route('matakuliah.index')
                             ->with('success', 'Mata kuliah ' . $nama . ' berhasil dihapus.');

        } catch (QueryException $e) {
            if ($e->getCode() == "23000") {
                return redirect()->route('matakuliah.index')
                                 ->with('error', 'Gagal: Mata kuliah masih digunakan di data Pengampu/Jadwal/KRS.');
            }

            return redirect()->route('matakuliah.index')
                             ->with('error', 'Terjadi kesalahan sistem.');
        }
    }

    public function cetakPDF()
    {
        // Samakan urutan PDF dengan urutan di tabel Index (berdasarkan Kode_mk)
        $data_mk = MataKuliah::orderBy('Kode_mk', 'asc')->get();
        
        $pdf = Pdf::loadView('matakuliah.pdf', compact('data_mk'))
                  ->setPaper('a4', 'portrait');
                  
        return $pdf->stream('Laporan_Data_Mata_Kuliah.pdf');
    }
}