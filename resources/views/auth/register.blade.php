@extends('layouts.guest')

@section('content')
<div class="col-md-6 bg-white vh-100 d-flex align-items-center">
   <div class="row justify-content-center w-100">
      <div class="col-md-9 p-4">
         <div class="text-center mb-5">
            <a href="#" class="navbar-brand d-flex align-items-center justify-content-center mb-4">
               <img src="{{ asset('assets/images/logo-polije.png') }}" alt="Logo" style="height: 65px;">
               <h3 class="logo-title ms-3 fw-bold text-primary">SIAKAD POLIJE</h3>
            </a>
            <h1 class="fw-bold text-black" style="font-size: 2.2rem;">Daftar Akun</h1>
            <p class="text-secondary fs-5">Lengkapi data diri untuk akses layanan akademik.</p>
         </div>

         {{-- Menampilkan Alert jika ada error validasi secara umum --}}
         @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <ul class="mb-0 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
         @endif

         <form method="POST" action="{{ route('register') }}" class="mt-4">
            @csrf
            <div class="row">
               {{-- Nama Lengkap --}}
               <div class="col-md-12 mb-4">
                  <label class="form-label fw-bold fs-5">Nama Lengkap</label>
                  <input type="text" name="nama_lengkap" class="form-control form-control-lg border-2 shadow-sm @error('nama_lengkap') is-invalid @enderror" 
                         value="{{ old('nama_lengkap') }}" placeholder="Sesuai ijazah tanpa gelar" style="border-radius: 12px;" required autofocus>
                  @error('nama_lengkap')
                     <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>

               {{-- Role --}}
               <div class="col-md-6 mb-4">
                  <label class="form-label fw-bold fs-5">Daftar Sebagai</label>
                  <select name="role" class="form-select form-select-lg border-2 shadow-sm" id="roleSelect" style="border-radius: 12px;">
                     <option value="mahasiswa" {{ old('role') == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                     <option value="dosen" {{ old('role') == 'dosen' ? 'selected' : '' }}>Dosen</option>
                     <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin / Staf</option>
                  </select>
               </div>

               {{-- Username / NIM / NIP --}}
               <div class="col-md-6 mb-4">
                  <label class="form-label fw-bold fs-5" id="labelUsername">NIM</label>
                  <input type="text" name="username" class="form-control form-control-lg border-2 shadow-sm @error('username') is-invalid @enderror" 
                         value="{{ old('username') }}" placeholder="Nomor Induk" style="border-radius: 12px;" required>
                  @error('username')
                     <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>

               {{-- Password --}}
               <div class="col-md-12 mb-5">
                  <label class="form-label fw-bold fs-5">Buat Password</label>
                  <input type="password" name="password" class="form-control form-control-lg border-2 shadow-sm @error('password') is-invalid @enderror" 
                         placeholder="Min. 6 karakter" style="border-radius: 12px;" required>
                  @error('password')
                     <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
            </div>

            <div class="d-grid">
               <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold shadow-lg" style="border-radius: 12px; font-size: 1.2rem;">Buat Akun Sekarang</button>
            </div>
         </form>

         <div class="text-center mt-5">
            <p class="fs-6 text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="text-primary fw-bold text-underline">Login di sini</a></p>
         </div>
      </div>
   </div>
   
   {{-- Dekorasi SVG (Tetap) --}}
   <div class="sign-bg" style="z-index: -1;">
      <svg width="280" height="230" viewBox="0 0 431 398" fill="none" xmlns="http://www.w3.org/2000/svg">
         <g opacity="0.05">
            <rect x="-157.085" y="193.773" width="543" height="77.5714" rx="38.7857" transform="rotate(-45 -157.085 193.773)" fill="#3B8AFF"/>
            <rect x="7.46875" y="358.327" width="543" height="77.5714" rx="38.7857" transform="rotate(-45 7.46875 358.327)" fill="#3B8AFF"/>
         </g>
      </svg>
   </div>
</div>

<div class="col-md-6 d-md-block d-none p-0 vh-100 overflow-hidden">
   <div style="position: absolute; width: 100%; height: 100%; background: linear-gradient(to left, rgba(0,0,0,0.2), transparent); z-index: 1;"></div>
   <img src="{{ asset('assets/images/kampus-polije.jpg') }}" class="img-fluid" alt="Kampus Polije" style="object-fit: cover; height: 100%; width: 100%; filter: brightness(0.9);">
</div>

<script>
    // Logic Javascript untuk label (Tetap)
    function updateLabel() {
        const role = document.getElementById('roleSelect').value;
        const label = document.getElementById('labelUsername');
        const input = document.getElementsByName('username')[0];
        
        if (role === 'mahasiswa') {
            label.innerText = 'NIM';
            input.placeholder = 'Masukkan NIM';
        } else if (role === 'dosen') {
            label.innerText = 'NIP';
            input.placeholder = 'Masukkan NIP';
        } else {
            label.innerText = 'Username';
            input.placeholder = 'Masukkan Username Admin';
        }
    }

    document.getElementById('roleSelect').addEventListener('change', updateLabel);
    window.onload = updateLabel; // Jalankan saat reload jika ada error
</script>
@endsection