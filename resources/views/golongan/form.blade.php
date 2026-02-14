@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center text-white">
                    <div>
                        <h1>{{ $golongan->exists ? 'Edit Data Golongan' : 'Tambah Data Golongan' }}</h1>
                        <p>Silakan lengkapi formulir di bawah ini dengan benar sesuai data akademik.</p>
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
                        <h4 class="card-title">{{ $golongan->exists ? 'Edit' : 'Tambah' }} Data Golongan</h4>
                    </div>
                    <a href="{{ route('golongan.index') }}" class="btn btn-danger btn-sm">Kembali</a>
                </div>

                <div class="card-body">
                    <form action="{{ $golongan->exists ? route('golongan.update', $golongan->id_Gol) : route('golongan.store') }}" method="POST">
                        @csrf
                        @if($golongan->exists)
                            @method('PUT')
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">ID Golongan (Primary Key)</label>
                                    <input type="text" name="id_Gol" 
                                        class="form-control @error('id_Gol') is-invalid @enderror" 
                                        value="{{ old('id_Gol', $golongan->id_Gol) }}" 
                                        placeholder="Contoh: G1"
                                        {{ $golongan->exists ? 'readonly' : '' }} required>
                                    @error('id_Gol')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nama Golongan</label>
                                    <input type="text" name="nama_Gol" 
                                        class="form-control @error('nama_Gol') is-invalid @enderror" 
                                        value="{{ old('nama_Gol', $golongan->nama_Gol) }}" 
                                        placeholder="Contoh: Golongan A"
                                        required>
                                    @error('nama_Gol')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
                            <a href="{{ route('golongan.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection