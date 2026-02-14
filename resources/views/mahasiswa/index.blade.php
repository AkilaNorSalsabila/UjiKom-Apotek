@extends('layouts.app')

@section('content')
{{-- Header Biru: Polos tanpa teks, tinggi disesuaikan --}}
<div class="iq-navbar-header" style="height: 120px;">
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" alt="header" class="theme-color-default-img img-fluid w-100 h-100 animated-scaleX">
    </div>
</div>

{{-- Content: mt-n15 untuk menaikkan tabel ke area biru --}}
<div class="container-fluid content-inner mt-n15 py-0">
    <div class="row">
        <div class="col-sm-12">
            {{-- ALERT BERHASIL TAMBAH/EDIT/HAPUS --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">List Data Mahasiswa</h4>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('mahasiswa.cetak') }}" class="btn btn-danger btn-sm" target="_blank">
                             Cetak PDF
                        </a>
                        <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary btn-sm">
                             Tambah Mahasiswa
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable-mhs" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Semester</th>
                                    <th>No HP</th>
                                    <th>Golongan</th>
                                    <th style="min-width: 100px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data_mhs as $mhs)
                                <tr>
                                    <td>{{ $mhs->NIM }}</td>
                                    <td>{{ $mhs->Nama }}</td>
                                    <td>{{ $mhs->Semester }}</td>
                                    <td>{{ $mhs->Nohp }}</td>
                                    <td>{{ $mhs->id_Gol }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <a class="btn btn-sm btn-warning" href="{{ route('mahasiswa.edit', $mhs->NIM) }}">
                                                Edit
                                            </a>
                                            <form action="{{ route('mahasiswa.destroy', $mhs->NIM) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
    /* CSS Khusus agar card naik menutupi header biru polos */
    .mt-n15 {
        margin-top: -5rem !important;
    }
</style>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        if ($.fn.DataTable) {
            if (!$.fn.DataTable.isDataTable('#datatable-mhs')) {
                $('#datatable-mhs').DataTable({
                    "ordering": false, 
                    "destroy": true,   
                    "language": {
                        "search": "Cari Mahasiswa:",
                        "lengthMenu": "Tampilkan _MENU_ data",
                    }
                });
            }
        }
    });
</script>
@endpush