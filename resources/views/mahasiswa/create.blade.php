@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="text-white">Tambah Mahasiswa</h1>
                        <p class="text-white">Silakan lengkapi formulir di bawah ini dengan benar.</p>
                    </div>
                    <div>
                        <a href="{{ route('mahasiswa.index') }}" class="btn btn-link btn-soft-light text-white">
                            <i class="fas fa-arrow-left"></i> Kembali ke List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" alt="header" class="theme-color-default-img img-fluid w-100 h-100 animated-scaleX">
    </div>
</div> 

<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('mahasiswa.store') }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="form-label">NIM</label>
                            <input type="text" name="NIM" class="form-control" placeholder="Masukkan NIM" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="Nama" class="form-control" placeholder="Masukkan Nama" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Golongan</label>
                            <select name="id_Gol" class="form-select" required>
                                <option value="">-- Pilih Golongan --</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                            </select>
                        </div>
                        <div class="text-start mt-4">
                            <button type="submit" class="btn btn-primary">Simpan Data Mahasiswa</button>
                            <a href="{{ route('mahasiswa.index') }}" class="btn btn-danger">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection