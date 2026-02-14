@extends('layouts.guest')

@section('content')
<div class="col-md-6 bg-white vh-100 d-flex align-items-center">
   <div class="row justify-content-center w-100">
      <div class="col-md-9 p-4">
         <div class="text-center mb-5">
            <h1 class="fw-bold text-black" style="font-size: 2.2rem;">Password Baru</h1>
            <p class="text-secondary fs-5">Akun <strong>{{ $username }}</strong> terverifikasi. Silakan buat password baru.</p>
         </div>

         <form method="POST" action="{{ route('password.update') }}" class="mt-4">
            @csrf
            <input type="hidden" name="username" value="{{ $username }}">
            
            <div class="row">
               <div class="col-md-12 mb-4">
                  <label class="form-label fw-bold fs-5">Password Baru</label>
                  <input type="password" name="password" class="form-control form-control-lg border-2 shadow-sm" placeholder="Minimal 6 karakter" style="border-radius: 12px;" required autofocus>
               </div>

               <div class="col-md-12 mb-5">
                  <label class="form-label fw-bold fs-5">Ulangi Password Baru</label>
                  <input type="password" name="password_confirmation" class="form-control form-control-lg border-2 shadow-sm" placeholder="Ketik ulang password" style="border-radius: 12px;" required>
               </div>
            </div>

            <div class="d-grid">
               <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold shadow-lg" style="border-radius: 12px;">Simpan & Login</button>
            </div>
         </form>
      </div>
   </div>
</div>

<div class="col-md-6 d-md-block d-none p-0 vh-100 overflow-hidden">
   <div style="position: absolute; width: 100%; height: 100%; background: linear-gradient(to left, rgba(0,0,0,0.4), transparent); z-index: 1;"></div>
   <img src="{{ asset('assets/images/kampus-polije.jpg') }}" class="img-fluid" alt="Kampus Polije" style="object-fit: cover; height: 100%; width: 100%;">
</div>
@endsection