@extends('layouts.app')

@section('content')
{{-- Header Biru: Polos tanpa teks, tinggi 120px --}}
<div class="iq-navbar-header" style="height: 120px;">
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" alt="header" class="theme-color-default-img img-fluid w-100 h-100 animated-scaleX">
    </div>
</div>

{{-- Content: mt-n15 agar card naik menutupi header biru --}}
<div class="container-fluid content-inner mt-n15 py-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Daftar Dosen Pengajar</h4>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('dosen.cetak') }}" class="btn btn-danger btn-sm" target="_blank">
                            Cetak PDF
                        </a>
                        <a href="{{ route('dosen.create') }}" class="btn btn-primary btn-sm">Tambah Dosen</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        {{-- Tetap menggunakan style asli table-striped --}}
                        <table id="datatable" class="table table-striped" data-toggle="data-table">
                            <thead>
                                <tr>
                                    <th>NIP</th>
                                    <th>Nama Dosen</th>
                                    <th>Alamat</th>
                                    <th>No HP</th>
                                    <th style="min-width: 100px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data_dosen as $dsn)
                                <tr>
                                    <td>{{ $dsn->NIP }}</td>
                                    <td>{{ $dsn->Nama }}</td>
                                    <td>{{ $dsn->Alamat }}</td>
                                    <td>{{ $dsn->Nohp }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            {{-- Tetap menggunakan style tombol asli --}}
                                            <a class="btn btn-sm btn-warning" href="{{ route('dosen.edit', $dsn->NIP) }}">
                                                Edit
                                            </a>
                                            <form action="{{ route('dosen.destroy', $dsn->NIP) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data dosen ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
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
    </div>
</div>

<style>
    /* CSS untuk menaikkan card ke area biru polos */
    .mt-n15 {
        margin-top: -5rem !important;
    }
</style>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Cek datatable agar tidak diinisialisasi dua kali
        if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#datatable')) {
            $('#datatable').DataTable();
        }
    });
</script>
@endpush