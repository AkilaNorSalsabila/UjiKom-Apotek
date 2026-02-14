@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center text-white">
                    <div>
                        <h1>{{ $dosen->exists ? 'Edit Data' : 'Tambah Data' }}</h1>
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
                        <h4 class="card-title">{{ $dosen->exists ? 'Edit' : 'Tambah' }} Data Dosen</h4>
                    </div>
                    <a href="{{ route('dosen.index') }}" class="btn btn-danger btn-sm">Kembali</a>
                </div>

                <div class="card-body">
                    <form action="{{ $dosen->exists ? route('dosen.update', $dosen->NIP) : route('dosen.store') }}" method="POST">
                        @csrf
                        @if($dosen->exists)
                            @method('PUT')
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">NIP (Primary Key)</label>
                                    <input type="text" name="NIP" 
                                        class="form-control @error('NIP') is-invalid @enderror" 
                                        value="{{ old('NIP', $dosen->NIP) }}" 
                                        {{ $dosen->exists ? 'readonly' : '' }} required>
                                    
                                    @error('NIP')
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
                                    <input type="text" name="Nama" class="form-control" value="{{ old('Nama', $dosen->Nama) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">No HP</label>
                                    <input type="text" name="Nohp" class="form-control" value="{{ old('Nohp', $dosen->Nohp) }}" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Alamat</label>
                                    <textarea name="Alamat" class="form-control" rows="3" required>{{ old('Alamat', $dosen->Alamat) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection