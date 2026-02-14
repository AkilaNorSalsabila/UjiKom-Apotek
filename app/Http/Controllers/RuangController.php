<?php

namespace App\Http\Controllers;

use App\Models\Ruang;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class RuangController extends Controller
{
    public function index() {
        $data_ruang = Ruang::all();
        return view('ruang.index', compact('data_ruang'));
    }

    public function create() {
        return view('ruang.form');
    }

    public function store(Request $request) {
    $request->validate([
        'id_ruang' => 'required|unique:ruang,id_ruang',
        'nama_ruang' => 'required'
    ], [
        'id_ruang.unique' => 'ID Ruang sudah terdaftar, gunakan ID lain!',
        'id_ruang.required' => 'ID Ruang wajib diisi!',
        'nama_ruang.required' => 'Nama Ruang tidak boleh kosong!'
    ]);

    Ruang::create($request->all());
    return redirect()->route('ruang.index')->with('success', 'Data Ruang berhasil ditambah!');
}

    public function edit($id) {
        $ruang = Ruang::findOrFail($id);
        return view('ruang.form', compact('ruang'));
    }

    public function update(Request $request, $id) {
    $request->validate([
        'nama_ruang' => 'required'
    ], [
        'nama_ruang.required' => 'Nama Ruang wajib diisi saat mengubah data!'
    ]);

    $ruang = Ruang::findOrFail($id);
    $ruang->update($request->all());
    return redirect()->route('ruang.index')->with('success', 'Data Ruang berhasil diperbarui!');
}

    public function destroy($id) {
        Ruang::findOrFail($id)->delete();
        return redirect()->route('ruang.index')->with('success', 'Data Ruang berhasil dihapus!');
    }

    public function cetak() {
        $data_ruang = Ruang::all();
        $pdf = Pdf::loadView('ruang.cetak', compact('data_ruang'));
        return $pdf->stream('laporan-ruang.pdf');
    }
}