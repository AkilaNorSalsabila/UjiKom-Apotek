@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 120px;">
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" class="img-fluid w-100 h-100">
    </div>
</div>

<div class="container-fluid content-inner mt-n5 py-0">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4 class="card-title">
                {{ auth()->user()->role == 'mahasiswa' ? 'Riwayat Kehadiran Saya' : 'Data Presensi Mahasiswa' }}
            </h4>
            <div class="d-flex gap-2">
                <a href="{{ route('presensi.cetak') }}" class="btn btn-danger btn-sm" target="_blank">
                    <i class="fas fa-file-pdf"></i> Cetak PDF
                </a>
                
                @if(auth()->user()->role == 'admin')
                <a href="{{ route('presensi.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Input Presensi
                </a>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="datatable" class="table table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>NIM - Nama</th>
                            <th>Mata Kuliah</th>
                            {{-- Kolom baru: Dosen Pengampu --}}
                            <th>Dosen Pengampu</th>
                            <th>Status</th>
                            @if(auth()->user()->role == 'admin')
                            <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data_presensi as $p)
                        <tr>
                            <td>
                                <strong>{{ $p->hari }}</strong>, <br>
                                <small>{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</small>
                            </td>
                            <td>
                                <span class="fw-bold">{{ $p->NIM }}</span> <br>
                                {{ optional($p->mahasiswa)->Nama }}
                            </td>
                            <td>{{ optional($p->matakuliah)->Nama_mk }}</td>
                            
                            {{-- Menampilkan Dosen Pengampu melalui relasi hasOneThrough --}}
                            <td>
                                @if($p->matakuliah && $p->matakuliah->dosen)
                                    <span class="text-primary">{{ $p->matakuliah->dosen->Nama }}</span>
                                @else
                                    <span class="text-muted small"><em>Belum diatur</em></span>
                                @endif
                            </td>

                            <td>
                                <span class="badge {{ $p->status_kehadiran == 'Hadir' ? 'bg-success' : ($p->status_kehadiran == 'Alpa' ? 'bg-danger' : 'bg-warning') }}">
                                    {{ $p->status_kehadiran }}
                                </span>
                            </td>
                            
                            @if(auth()->user()->role == 'admin')
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('presensi.edit', $p->id_presensi) }}" class="btn btn-sm btn-icon btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('presensi.destroy', $p->id_presensi) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data presensi ini?')">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-icon btn-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection