@extends('layouts.guest')

@section('content')
<div class="col-md-6">
   <div class="row justify-content-center">
      <div class="col-md-9"> 
         <div class="card card-transparent shadow-none d-flex justify-content-center mb-0 auth-card">
            <div class="card-body">
               <a href="#" class="navbar-brand d-flex align-items-center mb-4">
                  <img src="{{ asset('assets/images/logo-polije.png') }}" alt="Logo" style="height: 65px;">
                  <h3 class="logo-title ms-3 fw-bold text-primary" style="letter-spacing: 1px;">SIAKAD POLIJE</h3>
               </a>
               
               <div class="mb-4">
                  <h1 class="fw-bold text-black" style="font-size: 2.5rem;">Sign In</h1>
                  <p class="text-secondary fs-5">Selamat datang! Silakan login untuk mengakses layanan akademik.</p>
               </div>
               
               <form action="{{ route('login') }}" method="POST" class="mt-4">
                  @csrf
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="form-group mb-4">
                           <label class="form-label fw-bold fs-5 text-dark">Username / NIM / NIP</label>
                           <input type="text" name="username" class="form-control form-control-lg border-2" placeholder="Masukkan ID Anda" style="border-radius: 10px;" value="{{ old('username') }}" required autofocus>
                        </div>
                     </div>
                     <div class="col-lg-12">
                        <div class="form-group mb-4">
                           <label class="form-label fw-bold fs-5 text-dark">Password</label>
                           <input type="password" name="password" class="form-control form-control-lg border-2" placeholder="********" style="border-radius: 10px;" required>
                        </div>
                     </div>
                  </div>

                  <div class="d-flex justify-content-between align-items-center mb-4">
                     <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label fs-6" for="remember">Ingat saya</label>
                     </div>
                     <a href="{{ route('password.request') }}" class="text-primary fw-bold small">Lupa Password?</a>
                  </div>

                  <div class="d-flex justify-content-center">
                     <button type="submit" class="btn btn-primary w-100 py-3 fs-5 fw-bold shadow" style="border-radius: 10px;">Masuk Sekarang</button>
                  </div>
                  
                  <p class="mt-5 text-center fs-6">
                     Belum memiliki akun? <a href="{{ route('register') }}" class="text-primary fw-bold text-underline">Daftar Akun Baru</a>
                  </p>
               </form>
            </div>
         </div>
      </div>
   </div>

   <div class="sign-bg">
      <svg width="280" height="230" viewBox="0 0 431 398" fill="none" xmlns="http://www.w3.org/2000/svg">
         <g opacity="0.08">
            <rect x="-157.085" y="193.773" width="543" height="77.5714" rx="38.7857" transform="rotate(-45 -157.085 193.773)" fill="#3B8AFF"/>
            <rect x="7.46875" y="358.327" width="543" height="77.5714" rx="38.7857" transform="rotate(-45 7.46875 358.327)" fill="#3B8AFF"/>
            <rect x="61.9355" y="138.545" width="310.286" height="77.5714" rx="38.7857" transform="rotate(45 61.9355 138.545)" fill="#3B8AFF"/>
            <rect x="62.3154" y="-190.173" width="543" height="77.5714" rx="38.7857" transform="rotate(45 62.3154 -190.173)" fill="#3B8AFF"/>
         </g>
      </svg>
   </div>
</div>

<div class="col-md-6 d-md-block d-none bg-primary p-0 mt-n1 vh-100 overflow-hidden">
   <div style="position: absolute; width: 100%; height: 100%; background: linear-gradient(to right, rgba(255,255,255,0.1), transparent);"></div>
   <img src="{{ asset('assets/images/kampus-polije.jpg') }}" class="img-fluid gradient-main animated-scaleX" alt="Kampus Polije" style="object-fit: cover; height: 100%; width: 100%; transform: scale(1.1);">
</div>

{{-- SweetAlert2 Script --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // 1. Pop-up untuk Error (Username/Password Salah)
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Akses Ditolak',
            text: 'Username, NIM, NIP atau Password yang Anda masukkan salah.',
            confirmButtonColor: '#3B8AFF',
            timer: 5000
        });
    @endif

    // 2. Pop-up untuk Berhasil (Jika dikirim melalui session success)
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000
        });
    @endif
</script>
@endsection