@extends('layouts.app')
@section('content')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" class="img-fluid w-100 h-100">
    </div>
</div>
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <form action="{{ route('jadwal.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Hari</label>
                        <select name="hari" class="form-select" required>
                            @foreach($hari_list as $h) <option value="{{ $h }}">{{ $h }}</option> @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Mata Kuliah</label>
                        <select name="Kode_mk" class="form-select" required>
                            @foreach($matakuliah as $mk) <option value="{{ $mk->Kode_mk }}">{{ $mk->Nama_mk }}</option> @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Ruangan</label>
                        <select name="id_ruang" class="form-select" required>
                            @foreach($ruang as $r) <option value="{{ $r->id_ruang }}">{{ $r->nama_ruang }}</option> @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Golongan</label>
                        <select name="id_Gol" class="form-select" required>
                            @foreach($golongan as $g) <option value="{{ $g->id_Gol }}">{{ $g->nama_Gol }}</option> @endforeach
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection