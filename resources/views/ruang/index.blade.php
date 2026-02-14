@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 120px;">
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" alt="header" class="theme-color-default-img img-fluid w-100 h-100 animated-scaleX">
    </div>
</div>

<div class="container-fluid content-inner mt-n15 py-0">
    <div class="row">
        <div class="col-sm-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Data Ruang Kuliah</h4>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('ruang.cetak') }}" class="btn btn-danger btn-sm" target="_blank">Cetak PDF</a>
                        <a href="{{ route('ruang.create') }}" class="btn btn-primary btn-sm">Tambah Ruang</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable" class="table table-striped" data-toggle="data-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>ID Ruang</th>
                                    <th>Nama Ruang</th>
                                    <th style="min-width: 100px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data_ruang as $index => $r)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $r->id_ruang }}</td>
                                    <td>{{ $r->nama_ruang }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <a class="btn btn-sm btn-warning" href="{{ route('ruang.edit', $r->id_ruang) }}">Edit</a>
                                            <form action="{{ route('ruang.destroy', $r->id_ruang) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                                @csrf @method('DELETE')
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

<style>.mt-n15 { margin-top: -5rem !important; }</style>
@endsection