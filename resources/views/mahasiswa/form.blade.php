@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center text-white">
                    <div>
                        <h1>{{ $mhs->exists ? 'Edit Data' : 'Tambah Data' }}</h1>
                        <p>Silakan lengkapi formulir di bawah ini dengan benar.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" alt="header" class="theme-color-default-img img-fluid w-100 h-100 animated-none">
    </div>
</div>
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">{{ $mhs->exists ? 'Edit' : 'Tambah' }} Data Mahasiswa</h4>
                    </div>
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-danger btn-sm">Kembali</a>
                </div>

                <div class="card-body">
                    <form action="{{ $mhs->exists ? route('mahasiswa.update', $mhs->NIM) : route('mahasiswa.store') }}" method="POST">
                        @csrf
                        @if($mhs->exists)
                            @method('PUT')
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                
                                        <div class="form-group mb-3">
                                            <label class="form-label">NIM</label>
                                            <input type="text" name="NIM" 
                                                class="form-control @error('NIM') is-invalid @enderror" 
                                                placeholder="Masukkan NIM" 
                                                {{-- Tambahkan $mhs->NIM sebagai default value --}}
                                                value="{{ old('NIM', $mhs->NIM) }}" 
                                                {{-- Kunci NIM jika sedang dalam mode edit agar tidak bisa diubah --}}
                                                {{ $mhs->exists ? 'readonly' : '' }} 
                                                required>

                                            @error('NIM')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="Nama" class="form-control" value="{{ old('Nama', $mhs->Nama) }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label class="form-label">Semester</label>
                                    <input type="number" name="Semester" class="form-control" value="{{ old('Semester', $mhs->Semester) }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label class="form-label">No HP</label>
                                    <input type="text" name="Nohp" class="form-control" value="{{ old('Nohp', $mhs->Nohp) }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label class="form-label">Golongan</label>
                                    <select name="id_Gol" class="form-select" required>
                                        <option value="">-- Pilih --</option>
                                        @foreach(['A', 'B', 'C'] as $gol)
                                            <option value="{{ $gol }}" {{ old('id_Gol', $mhs->id_Gol) == $gol ? 'selected' : '' }}>Golongan {{ $gol }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Alamat</label>
                                    <textarea name="Alamat" class="form-control" rows="3" required>{{ old('Alamat', $mhs->Alamat) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection