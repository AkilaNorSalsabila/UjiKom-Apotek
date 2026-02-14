@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center text-white">
                    <div>
                        <h1>{{ isset($ruang) ? 'Edit Ruang Kuliah' : 'Tambah Ruang Kuliah' }}</h1>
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
                        <h4 class="card-title">{{ isset($ruang) ? 'Edit' : 'Tambah' }} Data Ruang</h4>
                    </div>
                    <a href="{{ route('ruang.index') }}" class="btn btn-danger btn-sm">Kembali</a>
                </div>

                <div class="card-body">
                    <form action="{{ isset($ruang) ? route('ruang.update', $ruang->id_ruang) : route('ruang.store') }}" method="POST">
                        @csrf
                        @if(isset($ruang))
                            @method('PUT')
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">ID Ruang (Primary Key)</label>
                                    <input type="text" name="id_ruang" 
                                        class="form-control @error('id_ruang') is-invalid @enderror" 
                                        value="{{ old('id_ruang', $ruang->id_ruang ?? '') }}" 
                                        {{ isset($ruang) ? 'readonly' : '' }} required>
                                    @error('id_ruang')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nama Ruang Kuliah</label>
                                    <input type="text" name="nama_ruang" 
                                        class="form-control @error('nama_ruang') is-invalid @enderror" 
                                        value="{{ old('nama_ruang', $ruang->nama_ruang ?? '') }}" required>
                                    @error('nama_ruang')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
                            <a href="{{ route('ruang.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection