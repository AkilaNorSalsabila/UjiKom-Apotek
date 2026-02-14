@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center text-white">
                    <div>
                        <h1>{{ $mk->exists ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah' }}</h1>
                        <p>Silakan lengkapi formulir di bawah ini dengan benar untuk manajemen data akademik.</p>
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
                        <h4 class="card-title">{{ $mk->exists ? 'Edit' : 'Tambah' }} Data Mata Kuliah</h4>
                    </div>
                    <a href="{{ route('matakuliah.index') }}" class="btn btn-danger btn-sm"> Kembali</a>
                </div>

                <div class="card-body">
                    <form action="{{ $mk->exists ? route('matakuliah.update', $mk->Kode_mk) : route('matakuliah.store') }}" method="POST">
                        @csrf
                        @if($mk->exists)
                            @method('PUT')
                        @endif

                        <div class="row">
                            {{-- Kolom Kode MK --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">Kode Mata Kuliah</label>
                                    <input type="text" name="Kode_mk" 
                                        class="form-control bg-light @error('Kode_mk') is-invalid @enderror" 
                                        value="{{ old('Kode_mk', $mk->Kode_mk) }}" 
                                        readonly required>
                                    <small class="text-primary">* Kode digenerate otomatis oleh sistem.</small>
                                    @error('Kode_mk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Kolom Nama MK --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">Nama Mata Kuliah</label>
                                    <input type="text" name="Nama_mk" 
                                        class="form-control @error('Nama_mk') is-invalid @enderror" 
                                        value="{{ old('Nama_mk', $mk->Nama_mk) }}" 
                                        placeholder="Contoh: Pemrograman Web" required>
                                    @error('Nama_mk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Kolom SKS --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">SKS</label>
                                    <input type="number" name="sks" 
                                        class="form-control @error('sks') is-invalid @enderror" 
                                        value="{{ old('sks', $mk->sks) }}" 
                                        min="1" max="6" required>
                                    @error('sks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Kolom Semester --}}
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-bold">Semester</label>
                                    <input type="number" name="semester" 
                                        class="form-control @error('semester') is-invalid @enderror" 
                                        value="{{ old('semester', $mk->semester) }}" 
                                        min="1" max="8" required>
                                    @error('semester')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 border-top pt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Simpan Data
                            </button>
                            <a href="{{ route('matakuliah.index') }}" class="btn btn-soft-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection