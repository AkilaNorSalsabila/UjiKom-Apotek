<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DosenController extends Controller
{
    public function index()
    {
        $data_dosen = Dosen::all();
        return view('dosen.index', compact('data_dosen'));
    }

    public function create()
    {
        $dosen = new Dosen();
        return view('dosen.form', compact('dosen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'NIP' => 'required|unique:dosen,NIP',
            'Nama' => 'required',
            'Alamat' => 'required',
            'Nohp' => 'required'
        ], [
            'NIP.unique' => 'NIP ini sudah terdaftar! Gunakan NIP lain atau hapus data lama.'
        ]);

        Dosen::create($request->all());
        return redirect()->route('dosen.index')->with('success', 'Data Dosen berhasil ditambah!');
    }

    public function edit($id)
    {
        $dosen = Dosen::where('NIP', $id)->firstOrFail();
        return view('dosen.form', compact('dosen'));
    }

  public function update(Request $request, $id)
{
    // Validasi NIP agar tetap unik tapi mengabaikan NIP miliknya sendiri saat ini
    $request->validate([
        'NIP' => 'required|unique:dosen,NIP,' . $id . ',NIP',
        'Nama' => 'required',
        'Alamat' => 'required',
        'Nohp' => 'required'
    ]);

    // Cari data berdasarkan NIP lama ($id)
    $dosen = Dosen::where('NIP', $id)->firstOrFail();
    
    // Update semua data termasuk NIP baru
    $dosen->update($request->all());

    return redirect()->route('dosen.index')->with('success', 'Data Dosen berhasil diperbarui!');
}

    public function destroy($id)
    {
        $dosen = Dosen::where('NIP', $id)->firstOrFail();
        $dosen->delete();

        return redirect()->route('dosen.index')->with('success', 'Data Dosen berhasil dihapus!');
    }

    public function cetakPDF()
    {
        $data_dosen = Dosen::all();
        $pdf = Pdf::loadView('dosen.pdf', compact('data_dosen'));
        return $pdf->stream('laporan-dosen.pdf');
    }
}