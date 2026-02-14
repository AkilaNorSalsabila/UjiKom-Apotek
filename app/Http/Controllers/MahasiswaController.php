<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class MahasiswaController extends Controller
{
    // 1. Menampilkan daftar mahasiswa
    public function index()
    {
        // Mengambil data dengan urutan Semester (ASC) lalu id_Gol (ASC)
        // Ini akan membuat data mahasiswa semester 1 berkumpul, lalu urut per golongan A, B, C...
        $data_mhs = Mahasiswa::orderBy('Semester', 'asc')
                             ->orderBy('id_Gol', 'asc')
                             ->get(); 
                                 
        return view('mahasiswa.index', compact('data_mhs'));
    }

    // 2. Menampilkan form tambah
    public function create() 
    {
        $mhs = new Mahasiswa(); 
        return view('mahasiswa.form', compact('mhs'));
    }

    // 3. Menyimpan data mahasiswa baru
    public function store(Request $request) 
    {
        $request->validate([
            'NIM'      => 'required|unique:mahasiswa,NIM', 
            'Nama'     => 'required|string|max:100',
            'Semester' => 'required|numeric|min:1|max:14', // Menambah validasi rentang semester
            'Nohp'     => 'required|max:15',
            'Alamat'   => 'required',
            'id_Gol'   => 'required'
        ], [
            'NIM.unique' => 'NIM ini sudah terdaftar! Harap periksa kembali.',
            'Semester.numeric' => 'Semester harus berupa angka.',
        ]);

        Mahasiswa::create($request->all());
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambah!');
    }

    // 4. Menampilkan form edit berdasarkan NIM
    public function edit($id) 
    {
        $mhs = Mahasiswa::where('NIM', $id)->firstOrFail(); 
        return view('mahasiswa.form', compact('mhs'));
    }

    // 5. Memperbarui data mahasiswa
    public function update(Request $request, $id)
    {
        $request->validate([
            'Nama'     => 'required|string|max:100',
            'Semester' => 'required|numeric|min:1|max:14',
            'Nohp'     => 'required|max:15',
            'Alamat'   => 'required',
            'id_Gol'   => 'required'
        ]);

        $mhs = Mahasiswa::where('NIM', $id)->firstOrFail();
        $mhs->update($request->all());

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    // 6. Menghapus data mahasiswa
    public function destroy($id)
    {
        $mhs = Mahasiswa::where('NIM', $id)->firstOrFail();
        $nama = $mhs->Nama;
        $mhs->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa ' . $nama . ' berhasil dihapus!');
    }

    // 7. Fungsi Cetak PDF
    public function cetakPDF()
    {
        // Pastikan urutan di PDF sama dengan urutan di tabel Index agar tidak membingungkan
        $data_mhs = Mahasiswa::orderBy('Semester', 'asc')
                             ->orderBy('id_Gol', 'asc')
                             ->get();
        
        $pdf = Pdf::loadView('mahasiswa.pdf', compact('data_mhs'))
                  ->setPaper('a4', 'portrait');
                  
        return $pdf->stream('Laporan_Data_Mahasiswa.pdf');
    }
}