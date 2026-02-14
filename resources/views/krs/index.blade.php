@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 120px;">
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" class="img-fluid w-100 h-100">
    </div>
</div>

<div class="container-fluid content-inner mt-n5 py-0">
    @if(session('success'))
        <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
    @endif

    {{-- 1. TAMPILAN KHUSUS MAHASISWA (FORM INPUT & RINGKASAN) --}}
    @if(auth()->user()->role == 'mahasiswa')
        @php
            $totalData = $data_krs->count();
            $pendingCount = $data_krs->where('status', 'Pending')->count();
            $rejectedCount = $data_krs->where('status', 'Ditolak')->count();
            $approvedCount = $data_krs->where('status', 'Disetujui')->count();
        @endphp

        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body d-flex justify-content-between align-items-center py-3">
                        <div>
                            <h5 class="mb-1">Status KRS Anda</h5>
                            <p class="text-muted small mb-0">Ringkasan pengajuan rencana studi semester ini.</p>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge bg-success p-2">{{ $approvedCount }} Disetujui</span>
                            <span class="badge bg-warning text-dark p-2">{{ $pendingCount }} Pending</span>
                            <span class="badge bg-danger p-2">{{ $rejectedCount }} Ditolak</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Input: Hanya muncul jika tidak ada yang Pending --}}
        @if($pendingCount == 0)
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary py-3">
                    <h5 class="card-title text-white mb-0"><i class="fas fa-edit me-2"></i>Tambah Mata Kuliah KRS</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('krs.store') }}" method="POST">
                        @csrf
                        <div class="table-responsive" style="max-height: 350px;">
                            <table class="table table-hover table-bordered mb-0">
                                <thead class="bg-light sticky-top">
                                    <tr>
                                        <th width="50" class="text-center">Pilih</th>
                                        <th>Kode</th>
                                        <th>Nama Mata Kuliah</th>
                                        <th class="text-center">SKS</th>
                                        <th class="text-center">Smstr</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($matakuliah_tersedia as $mk)
                                        @if(!$data_krs->contains('Kode_mk', $mk->Kode_mk))
                                        <tr>
                                            <td class="text-center">
                                                <input type="checkbox" name="selected_mk[]" value="{{ $mk->Kode_mk }}" class="form-check-input">
                                            </td>
                                            <td><span class="badge bg-soft-primary text-primary">{{ $mk->Kode_mk }}</span></td>
                                            <td>{{ $mk->Nama_mk }}</td>
                                            <td class="text-center">{{ $mk->sks }}</td>
                                            <td class="text-center">{{ $mk->semester }}</td>
                                        </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-grid mt-3">
                            <button type="submit" class="btn btn-primary btn-lg">Ajukan KRS Sekarang</button>
                        </div>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center mb-4">
                <i class="fas fa-info-circle me-3 fa-2x"></i>
                <div>
                    <strong>Pendaftaran Terkunci!</strong><br>
                    Anda memiliki {{ $pendingCount }} mata kuliah yang sedang ditinjau. Tunggu persetujuan Admin untuk menambah mata kuliah baru.
                </div>
            </div>
        @endif
    @endif

    {{-- 2. TABEL UTAMA DAFTAR & VERIFIKASI KRS --}}
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
            <h4 class="card-title mb-0">{{ auth()->user()->role == 'admin' ? 'Verifikasi KRS Mahasiswa' : 'Rincian KRS Saya' }}</h4>
            <div class="d-flex gap-2">
                @if(auth()->user()->role == 'admin')
                    <a href="{{ route('krs.create') }}" class="btn btn-primary btn-sm shadow-sm"><i class="fas fa-plus"></i> Input Manual</a>
                @endif
                <a href="{{ route('krs.cetak') }}" class="btn btn-danger btn-sm shadow-sm" target="_blank"><i class="fas fa-file-pdf"></i> Cetak PDF</a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0 align-middle">
                    <thead class="bg-light text-center">
                        <tr>
                            <th width="50">No</th>
                            @if(auth()->user()->role == 'admin') <th>Mahasiswa</th> @endif
                            <th>Mata Kuliah & SKS</th>
                            <th width="120">Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data_krs->groupBy('NIM') as $nim => $items)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            @if(auth()->user()->role == 'admin')
                            <td class="ps-3">
                                <div class="fw-bold text-primary">{{ $nim }}</div>
                                <div class="text-muted small text-uppercase">{{ optional($items->first()->mahasiswa)->Nama }}</div>
                                
                                @if($items->where('status', 'Pending')->count() > 0)
                                    <form action="{{ route('krs.approveAll', $nim) }}" method="POST" class="mt-2">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-xs py-1 px-2 w-100" style="font-size: 0.65rem;">
                                            <i class="fas fa-check-double"></i> SETUJUI SEMUA
                                        </button>
                                    </form>
                                @endif
                            </td>
                            @endif

                            <td class="p-0">
                                <table class="table table-sm mb-0 table-borderless">
                                    @foreach($items as $k)
                                    <tr style="{{ !$loop->last ? 'border-bottom: 1px solid #f1f1f1;' : '' }}">
                                        <td class="ps-3 py-2">
                                            {{ optional($k->matakuliah)->Nama_mk }} 
                                            <span class="text-muted small">({{ optional($k->matakuliah)->sks }} SKS)</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </table>
                            </td>

                            <td class="p-0">
                                <table class="table table-sm mb-0 table-borderless text-center">
                                    @foreach($items as $k)
                                    <tr style="{{ !$loop->last ? 'border-bottom: 1px solid #f1f1f1;' : '' }}">
                                        <td class="py-2">
                                            @php
                                                $badge = $k->status == 'Disetujui' ? 'bg-success' : ($k->status == 'Ditolak' ? 'bg-danger' : 'bg-warning');
                                            @endphp
                                            <span class="badge {{ $badge }} px-2" style="font-size: 0.7rem; min-width: 70px;">{{ $k->status }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </table>
                            </td>

                            <td class="p-0">
                                <table class="table table-sm mb-0 table-borderless text-center">
                                    @foreach($items as $k)
                                    <tr style="{{ !$loop->last ? 'border-bottom: 1px solid #f1f1f1;' : '' }}">
                                        <td class="py-2">
                                            <div class="d-flex justify-content-center gap-1">
                                                @if(auth()->user()->role == 'admin' && $k->status == 'Pending')
                                                    <form action="{{ route('krs.updateStatus', [$k->NIM, $k->Kode_mk]) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="Disetujui">
                                                        <button class="btn btn-soft-success btn-xs px-2 py-0" title="Setujui"><i class="fas fa-check"></i></button>
                                                    </form>
                                                    <form action="{{ route('krs.updateStatus', [$k->NIM, $k->Kode_mk]) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="Ditolak">
                                                        <button class="btn btn-soft-danger btn-xs px-2 py-0" title="Tolak"><i class="fas fa-times"></i></button>
                                                    </form>
                                                @endif

                                                @if(auth()->user()->role == 'admin' || $k->status == 'Pending' || $k->status == 'Ditolak')
                                                    <form action="{{ route('krs.destroy', [$k->NIM, $k->Kode_mk]) }}" method="POST" onsubmit="return confirm('Hapus MK ini?')">
                                                        @csrf @method('DELETE')
                                                        <button class="btn btn-soft-secondary btn-xs px-2 py-0" title="Hapus"><i class="fas fa-trash"></i></button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </table>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada data KRS yang diajukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection