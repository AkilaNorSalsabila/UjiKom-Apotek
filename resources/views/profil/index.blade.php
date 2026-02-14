@extends('layouts.app') 

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0 text-primary">Pengaturan Profil</h5>
                </div>
                <div class="card-body p-4">
                    
                    @if(session('success'))
                        <div class="alert alert-success border-0 mb-4">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 text-center mb-4">
                                {{-- Area Preview Foto --}}
                                <div class="position-relative d-inline-block">
                                    <img id="preview-foto" 
                                        src="{{ Auth::user()->foto ? asset('storage/profiles/' . Auth::user()->foto) : asset('assets/images/default-avatar.png') }}" 
                                        class="rounded-circle img-thumbnail mb-3 shadow-sm" 
                                        style="width: 150px; height: 150px; object-fit: cover;">
                                </div>
                                
                                {{-- Input File --}}
                                <input type="file" name="foto" id="input-foto" class="form-control form-control-sm @error('foto') is-invalid @enderror">
                                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <small class="text-muted d-block mt-2">Format: JPG/PNG, Max 2MB</small>
                            </div>

                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Username / NIM / NIP</label>
                                    <input type="text" class="form-control bg-light" value="{{ Auth::user()->username }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror" value="{{ old('nama_lengkap', Auth::user()->nama_lengkap) }}">
                                    @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                
                                <hr>
                                <p class="text-muted small">Kosongkan password jika tidak ingin diubah.</p>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Password Baru</label>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Konfirmasi Password Baru</label>
                                    <input type="password" name="password_confirmation" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary px-4 shadow">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Script Magic untuk Live Preview --}}
<script>
    document.getElementById('input-foto').onchange = function (evt) {
        const [file] = this.files;
        if (file) {
            // Mengganti src gambar secara real-time
            document.getElementById('preview-foto').src = URL.createObjectURL(file);
        }
    };
</script>
@endsection