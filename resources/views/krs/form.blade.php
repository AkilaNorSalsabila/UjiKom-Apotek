@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container text-white">
        <h1>Input Manual KRS (Admin)</h1>
        <p>Pilih mahasiswa dan centang mata kuliah yang ingin didaftarkan.</p>
    </div>
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" class="img-fluid w-100 h-100">
    </div>
</div>

<div class="container-fluid content-inner mt-n5 py-0">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('krs.store') }}" method="POST">
                @csrf
                <div class="row">
                    {{-- Pilih Mahasiswa --}}
                    <div class="col-md-12 mb-4">
                        <label class="form-label font-weight-bold">1. Pilih Mahasiswa</label>
                        <select name="NIM" class="form-select @error('NIM') is-invalid @enderror" required>
                            <option value="">-- Cari NIM atau Nama Mahasiswa --</option>
                            @foreach($mahasiswa as $m)
                                <option value="{{ $m->NIM }}">{{ $m->NIM }} - {{ $m->Nama }}</option>
                            @endforeach
                        </select>
                        @error('NIM') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Tabel Pilih Mata Kuliah --}}
                    <div class="col-md-12 mb-3">
                        <label class="form-label font-weight-bold">2. Centang Mata Kuliah</label>
                        <div class="table-responsive border rounded">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="50" class="text-center">Pilih</th>
                                        <th>Kode</th>
                                        <th>Nama Mata Kuliah</th>
                                        <th class="text-center">SKS</th>
                                        <th class="text-center">Semester</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($matakuliah as $mk)
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox" name="selected_mk[]" value="{{ $mk->Kode_mk }}" class="form-check-input">
                                        </td>
                                        <td>{{ $mk->Kode_mk }}</td>
                                        <td>{{ $mk->Nama_mk }}</td>
                                        <td class="text-center">{{ $mk->sks }}</td>
                                        <td class="text-center">{{ $mk->semester }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @error('selected_mk') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-3 d-flex justify-content-end gap-2">
                    <a href="{{ route('krs.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Daftarkan & Setujui KRS</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection