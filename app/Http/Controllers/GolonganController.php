<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use Barryvdh\DomPDF\Facade\Pdf; // Aktifkan jika sudah install dompdf
use App\Models\Golongan;
use Barryvdh\DomPDF\Facade\Pdf;

class GolonganController extends Controller
{
    public function index()
    {
        $golongan = Golongan::all();
        return view('golongan.index', compact('golongan'));
    }

    // Menampilkan halaman form untuk Tambah
    public function create()
    {
        $golongan = new Golongan(); // Objek kosong agar form.blade tidak error
        return view('golongan.form', compact('golongan'));
    }

    public function store(Request $request)
{
    $request->validate([
        'id_Gol' => 'required|unique:golongan,id_Gol',
        'nama_Gol' => 'required'
    ], [
        'id_Gol.required' => 'ID Golongan wajib diisi!',
        'id_Gol.unique'   => 'ID Golongan sudah terdaftar, gunakan ID lain!',
        'nama_Gol.required' => 'Nama Golongan tidak boleh kosong!'
    ]);

    Golongan::create($request->all());
    return redirect()->route('golongan.index')->with('success', 'Data Golongan berhasil ditambahkan!');
}

    // Menampilkan halaman form untuk Edit
    public function edit($id)
    {
        $golongan = Golongan::findOrFail($id);
        return view('golongan.form', compact('golongan'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'nama_Gol' => 'required'
    ], [
        'nama_Gol.required' => 'Nama Golongan wajib diisi untuk memperbarui data!'
    ]);

    $golongan = Golongan::findOrFail($id);
    $golongan->update($request->all());
    return redirect()->route('golongan.index')->with('success', 'Data Golongan berhasil diubah!');
}

    public function destroy($id)
    {
        Golongan::findOrFail($id)->delete();
        return redirect()->route('golongan.index')->with('success', 'Data berhasil dihapus!');
    }

   public function cetak()
{
    $golongan = Golongan::all();
    
    // Memanggil view cetak.blade.php
    $pdf = Pdf::loadView('golongan.cetak', compact('golongan'));
    
    // Download atau Stream (tampil di browser)
    return $pdf->stream('laporan-data-golongan.pdf');
}
}