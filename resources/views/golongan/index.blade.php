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
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Data Golongan</h4>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('golongan.cetak') }}" class="btn btn-danger btn-sm" target="_blank">
                            Cetak PDF
                        </a>
                        <a href="{{ route('golongan.create') }}" class="btn btn-primary btn-sm">
                            Tambah Golongan
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable" class="table table-striped" data-toggle="data-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>ID Golongan</th>
                                    <th>Nama Golongan</th>
                                    <th style="min-width: 100px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($golongan as $index => $g)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $g->id_Gol }}</td>
                                    <td>{{ $g->nama_Gol }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <a class="btn btn-sm btn-warning" href="{{ route('golongan.edit', $g->id_Gol) }}">
                                                Edit
                                            </a>
                                            <form action="{{ route('golongan.destroy', $g->id_Gol) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
    /* CSS Khusus agar card naik menutupi header biru */
    .mt-n15 {
        margin-top: -5rem !important; /* Sesuaikan angka ini jika kurang naik/turun */
    }
</style>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#datatable')) {
            $('#datatable').DataTable();
        }
    });
</script>
@endpush