@extends('layouts.guest')

@section('content')
<div class="col-md-6 bg-white vh-100 d-flex align-items-center">
   <div class="row justify-content-center w-100">
      <div class="col-md-9 p-4">
         <div class="text-center mb-5">
            <a href="#" class="navbar-brand d-flex align-items-center justify-content-center mb-4">
               <img src="{{ asset('assets/images/logo-polije.png') }}" alt="Logo" style="height: 65px;">
               <h3 class="logo-title ms-3 fw-bold text-primary" style="letter-spacing: 1px;">SIAKAD POLIJE</h3>
            </a>
            <h1 class="fw-bold text-black" style="font-size: 2.2rem;">Lupa Password?</h1>
            <p class="text-secondary fs-5">Jangan panik! Masukkan Username/NIM Anda untuk memulihkan akun.</p>
         </div>

         {{-- Notifikasi Error Global --}}
         @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius: 12px;">
               <ul class="mb-0">
                  @foreach($errors->all() as $error)
                     <li>{{ $error }}</li>
                  @endforeach
               </ul>
            </div>
         @endif

         <form method="POST" action="{{ route('password.email') }}" class="mt-4">
            @csrf
            <div class="row">
               <div class="col-md-12 mb-5">
                  <label class="form-label fw-bold fs-5 text-dark">Username / NIM / NIP</label>
                  <input type="text" name="username" 
                         class="form-control form-control-lg border-2 shadow-sm @error('username') is-invalid @enderror" 
                         placeholder="Masukkan ID terdaftar" 
                         value="{{ old('username') }}"
                         style="border-radius: 12px;" required autofocus>
                  
                  @error('username')
                     <div class="invalid-feedback fw-bold">
                        {{ $message }}
                     </div>
                  @enderror
                  
                  <small class="text-muted mt-2 d-block text-center text-md-start">Kami akan memvalidasi akun Anda sebelum melakukan reset.</small>
               </div>
            </div>

            <div class="d-grid">
               <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold shadow-lg" style="border-radius: 12px; font-size: 1.2rem;">Minta Reset Password</button>
            </div>
         </form>

         <div class="text-center mt-5">
            <p class="fs-6 text-muted">Ingat password Anda? <a href="{{ route('login') }}" class="text-primary fw-bold text-underline">Kembali ke Login</a></p>
         </div>
      </div>
   </div>
   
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
   <div style="position: absolute; width: 100%; height: 100%; background: linear-gradient(to left, rgba(0,0,0,0.4), transparent); z-index: 1;"></div>
   <img src="{{ asset('assets/images/kampus-polije.jpg') }}" class="img-fluid" alt="Kampus Polije" style="object-fit: cover; height: 100%; width: 100%; filter: brightness(0.8) contrast(1.1);">
</div>
@endsection