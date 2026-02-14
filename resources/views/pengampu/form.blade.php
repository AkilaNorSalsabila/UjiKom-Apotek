@extends('layouts.app')
@section('content')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" class="img-fluid w-100 h-100">
    </div>
</div>
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="card">
        <div class="card-header"><h4 class="card-title">Pilih Dosen & Mata Kuliah</h4></div>
        <div class="card-body">
            <form action="{{ route('pengampu.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mata Kuliah</label>
                        <select name="Kode_mk" class="form-select" required>
                            @foreach($matakuliah as $mk)
                                <option value="{{ $mk->Kode_mk }}">{{ $mk->Nama_mk }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Dosen</label>
                        <select name="NIP" class="form-select" required>
                            @foreach($dosen as $d)
                                <option value="{{ $d->NIP }}">{{ $d->Nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('pengampu.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection