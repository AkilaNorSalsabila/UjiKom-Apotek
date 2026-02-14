<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

// Import Models
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Matakuliah;
use App\Models\Ruang;

// Import Controllers
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\GolonganController;
use App\Http\Controllers\RuangController;
use App\Http\Controllers\KrsController;
use App\Http\Controllers\PengampuController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// --- AUTHENTICATION (Guest) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    // FITUR LUPA PASSWORD
    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');

    Route::post('/forgot-password', function (Request $request) {
        $user = User::where('username', $request->username)->first();
        if ($user) {
            return redirect()->route('password.reset', ['username' => $request->username]);
        }
        return back()->withErrors(['username' => 'Username/NIM tidak terdaftar!']);
    })->name('password.email');

    Route::get('/reset-password/{username}', function ($username) {
        return view('auth.reset-password', ['username' => $username]);
    })->name('password.reset');

    Route::post('/update-password', function (Request $request) {
        $request->validate(['password' => 'required|min:6|confirmed']);
        $user = User::where('username', $request->username)->first();
        $user->update(['password' => Hash::make($request->password)]);
        return redirect()->route('login')->with('success', 'Password berhasil diperbarui! Silakan login.');
    })->name('password.update');
});

// --- SEMUA ROUTE DI BAWAH INI HARUS LOGIN ---
Route::middleware('auth')->group(function () {
    
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // --- DASHBOARD ---
    Route::get('/dashboard', function () {
        $data = [
            'total_mahasiswas'  => Mahasiswa::count(),
            'total_dosen'       => Dosen::count(),
            'total_matakuliah'  => Matakuliah::count(),
            'total_ruang'       => Ruang::count(),
            
            // Statistik Kehadiran (Sesuaikan nama tabel jika perlu)
            'grafik_hadir'     => DB::table('presensi_akademik')->where('status_kehadiran', 'Hadir')->count(),
            'grafik_izin'      => DB::table('presensi_akademik')->where('status_kehadiran', 'Izin')->count(),
            'grafik_sakit'     => DB::table('presensi_akademik')->where('status_kehadiran', 'Sakit')->count(),
            'grafik_alpa'      => DB::table('presensi_akademik')->where('status_kehadiran', 'Alpa')->count(),
        ];
        return view('dashboard', $data); 
    })->name('dashboard');

    // --- FITUR PROFIL ---
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // --- MASTER DATA & CETAK ---

    // GOLONGAN
    Route::get('golongan/cetak', [GolonganController::class, 'cetak'])->name('golongan.cetak');
    Route::resource('golongan', GolonganController::class);

    // MAHASISWA
    Route::get('mahasiswa/cetak-pdf', [MahasiswaController::class, 'cetakPDF'])->name('mahasiswa.cetak');
    Route::resource('mahasiswa', MahasiswaController::class);

    // DOSEN
    Route::get('dosen/cetak-pdf', [DosenController::class, 'cetakPDF'])->name('dosen.cetak');
    Route::resource('dosen', DosenController::class);

    // MATA KULIAH
    Route::get('matakuliah/cetak-pdf', [MataKuliahController::class, 'cetakPDF'])->name('matakuliah.pdf');
    Route::resource('matakuliah', MataKuliahController::class);

    // RUANG
    Route::get('ruang/cetak', [RuangController::class, 'cetak'])->name('ruang.cetak');
    Route::resource('ruang', RuangController::class);

    // --- KRS (KARTU RENCANA STUDI) ---
    Route::get('krs/cetak', [KrsController::class, 'cetak'])->name('krs.cetak');
    // Route khusus untuk Admin Menyetujui/Menolak KRS
    Route::post('krs/status/{nim}/{kode_mk}', [KrsController::class, 'updateStatus'])->name('krs.updateStatus');
    // Hapus KRS menggunakan parameter ganda
    Route::delete('krs/{nim}/{kode_mk}', [KrsController::class, 'destroy'])->name('krs.destroy');
    // Resource KRS (Tanpa Edit/Update/Show karena kita pakai updateStatus khusus)
    Route::resource('krs', KrsController::class)->except(['show', 'edit', 'update', 'destroy']);
    Route::post('/krs/approve-all/{nim}', [KrsController::class, 'approveAll'])->name('krs.approveAll');

    // PENGAMPU
    Route::get('pengampu/cetak', [PengampuController::class, 'cetak'])->name('pengampu.cetak');
    Route::delete('pengampu/{kode_mk}/{nip}', [PengampuController::class, 'destroy'])->name('pengampu.hapus');
    Route::resource('pengampu', PengampuController::class)->except(['destroy']);

    // JADWAL
    Route::get('jadwal/cetak', [JadwalController::class, 'cetak'])->name('jadwal.cetak');
    Route::delete('jadwal/{hari}/{mk}/{ruang}/{gol}', [JadwalController::class, 'destroy'])->name('jadwal.hapus');
    Route::resource('jadwal', JadwalController::class)->except(['destroy']);

    // --- PRESENSI ---
    Route::get('presensi/cetak', [PresensiController::class, 'cetak'])->name('presensi.cetak');
    Route::resource('presensi', PresensiController::class);
    
    // API UNTUK FILTER (AJAX)
    Route::get('/api/mahasiswa-by-mk/{kode_mk}', function ($kode_mk) {
        $mk = Matakuliah::where('Kode_mk', $kode_mk)->first();
        if ($mk) {
            return Mahasiswa::where('semester', $mk->semester)->get();
        }
        return response()->json([]);
    });
});