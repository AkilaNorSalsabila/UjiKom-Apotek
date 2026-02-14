@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center text-white">
                    <div>
                        <h1>Jadwal Kuliah Semester {{ $semester_dipilih }}</h1>
                        <p>Manajemen jadwal perkuliahan dan akses presensi mahasiswa secara real-time.</p>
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
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="header-title">
                        <h4 class="card-title">
                            @if(auth()->user()->role == 'mahasiswa')
                                Daftar Jadwal Kuliah Saya
                            @else
                                Daftar Jadwal Kuliah
                            @endif
                        </h4>
                    </div>
                    
                    <div class="d-flex gap-3 align-items-center">
                        {{-- FILTER SEMESTER (Sembunyikan jika mahasiswa, karena mahasiswa fokus ke KRS-nya) --}}
                        @if(auth()->user()->role != 'mahasiswa')
                        <form action="{{ route('jadwal.index') }}" method="GET" id="filterSemester" class="d-flex align-items-center gap-2">
                            <label class="mb-0 fw-bold">Semester:</label>
                            <select name="semester" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 120px;">
                                @foreach([1,2,3,4,5,6,7,8] as $smt)
                                    <option value="{{ $smt }}" {{ $semester_dipilih == $smt ? 'selected' : '' }}>
                                        Semester {{ $smt }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                        @endif

                        <div class="d-flex gap-2 border-start ps-3">
                            <a href="{{ route('jadwal.cetak', ['semester' => $semester_dipilih]) }}" class="btn btn-danger btn-sm" target="_blank">
                                <i class="fas fa-file-pdf"></i> Cetak PDF
                            </a>
                            
                            @if(auth()->user()->role == 'admin')
                                <a href="{{ route('jadwal.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> Tambah Jadwal
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table id="datatable" class="table table-striped mb-0">
                            <thead class="bg-light"> 
                                <tr>
                                    <th class="text-center">Hari</th>
                                    <th>Mata Kuliah</th>
                                    <th class="text-center">SKS</th>
                                    <th>Dosen (Pengampu)</th>
                                    <th class="text-center">Ruang</th>
                                    <th class="text-center">Gol</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- 
                                    Gunakan $jadwal_saya untuk Mahasiswa & Dosen (Privat), 
                                    Gunakan $data_jadwal untuk Admin (Global/Filter)
                                --}}
                                @php 
                                    $display_data = (auth()->user()->role == 'admin') ? $data_jadwal : $jadwal_saya;
                                @endphp

                                @forelse($display_data as $j)
                                    @php
                                        // Cek apakah ini jadwal milik user login (untuk badge & tombol presensi)
                                        $isMyJadwal = false;
                                        if(auth()->user()->role == 'dosen') {
                                            $isMyJadwal = $j->matakuliah->pengampu->contains('NIP', auth()->user()->username);
                                        } elseif(auth()->user()->role == 'mahasiswa') {
                                            $isMyJadwal = true; // Karena $jadwal_saya sudah difilter di controller
                                        }
                                    @endphp
                                    <tr style="background-color: #ffffff !important;">
                                        <td class="text-center"><strong>{{ $j->hari }}</strong></td>
                                        <td>
                                            {{ $j->matakuliah->Nama_mk }}
                                            @if($isMyJadwal)
                                                <span class="badge bg-primary ms-1">Jadwal Anda</span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $j->matakuliah->sks }}</td>
                                        <td>
                                            @if($j->matakuliah->pengampu && $j->matakuliah->pengampu->isNotEmpty())
                                                <div class="d-flex flex-column gap-1">
                                                    @foreach($j->matakuliah->pengampu as $p)
                                                        <div class="small">
                                                            <i class="fas fa-user-tie text-primary me-1"></i> {{ $p->dosen->Nama }}
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-muted small">Belum ada dosen</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info">{{ $j->ruang->nama_ruang }}</span>
                                        </td>
                                        <td class="text-center">{{ $j->golongan->nama_Gol }}</td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                {{-- Tombol Presensi untuk Dosen --}}
                                                @if(auth()->user()->role == 'dosen' && $isMyJadwal)
                                                    <a href="{{ route('presensi.create', ['kode_mk' => $j->Kode_mk, 'gol' => $j->id_Gol]) }}" class="btn btn-sm btn-success">
                                                        Presensi
                                                    </a>
                                                @endif

                                                {{-- Mahasiswa bisa melihat riwayat presensi (opsional jika route sudah ada) --}}
                                                @if(auth()->user()->role == 'mahasiswa')
                                                    <span class="badge badge-soft-success">Terdaftar</span>
                                                @endif

                                                {{-- Tombol Hapus hanya untuk Admin --}}
                                                @if(auth()->user()->role == 'admin')
                                                    <form action="{{ route('jadwal.hapus', [$j->hari, $j->Kode_mk, $j->id_ruang, $j->id_Gol]) }}" method="POST">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus jadwal?')">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr style="background-color: #ffffff !important;">
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            Tidak ada jadwal kuliah yang tersedia.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table thead th {
        background-color: #f8f9fa !important;
        border-bottom: 1px solid #dee2e6 !important;
        color: #333;
    }
    
    .table tbody tr td {
        background-color: #ffffff !important;
    }

    .table-striped tbody tr:nth-of-type(odd) td {
        background-color: #fafafa !important;
    }
</style>
@endsection