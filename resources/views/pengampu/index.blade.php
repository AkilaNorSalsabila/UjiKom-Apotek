@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 120px;">
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" class="img-fluid w-100 h-100">
    </div>
</div>

<div class="container-fluid content-inner mt-n5 py-0">
    {{-- Tampilkan Pesan Sukses/Error --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4 class="card-title">Data Pengampu Mata Kuliah</h4>
            <div class="d-flex gap-2">
                <a href="{{ route('pengampu.cetak') }}" class="btn btn-danger btn-sm" target="_blank">
                    <i class="fas fa-file-pdf"></i> Cetak PDF
                </a>
                <a href="{{ route('pengampu.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Pengampu
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="datatable">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="35%">Mata Kuliah</th>
                            <th width="45%">Dosen Pengampu (Team Teaching)</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data_pengampu as $kode_mk => $items)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $items->first()->matakuliah->Nama_mk }}</strong><br>
                                <small class="text-muted">{{ $kode_mk }}</small>
                            </td>
                            <td>
                                <ul class="list-unstyled mb-0">
                                    @foreach($items as $p)
                                        <li class="d-flex justify-content-between align-items-center mb-1">
                                            <span><i class="bi bi-person-badge me-2"></i>{{ $p->dosen->Nama }}</span>
                                            
                                            {{-- Tombol hapus per dosen dalam tim --}}
                                            <form action="{{ route('pengampu.hapus', [$p->Kode_mk, $p->NIP]) }}" method="POST" onsubmit="return confirm('Hapus dosen ini dari tim pengampu?')">
                                                @csrf 
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger p-0 ms-2" title="Hapus Dosen dari Tim">
                                                    <i class="bi bi-x-circle-fill"></i>
                                                </button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>
                                {{-- Aksi untuk satu tim sekaligus jika diperlukan --}}
                                <div class="btn-group">
                                    <span class="badge bg-primary">Semester {{ $items->first()->matakuliah->semester }}</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection