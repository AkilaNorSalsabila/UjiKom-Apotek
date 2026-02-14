@extends('layouts.app')

@section('content')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center text-white">
                    <div>
                        <h1>{{ $presensi->exists ? 'Edit Data Presensi' : 'Tambah Data Presensi' }}</h1>
                        <p>Silakan lengkapi formulir di bawah ini dengan benar sesuai data kehadiran mahasiswa.</p>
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
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">{{ $presensi->exists ? 'Edit' : 'Tambah' }} Presensi Mahasiswa</h4>
                    </div>
                    <a href="{{ route('presensi.index') }}" class="btn btn-danger btn-sm">Kembali</a>
                </div>

                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                            <span><i class="fas fa-exclamation-triangle me-2"></i><strong>Gagal!</strong> {{ session('error') }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ $presensi->exists ? route('presensi.update', $presensi->id_presensi) : route('presensi.store') }}" method="POST">
                        @csrf
                        @if($presensi->exists)
                            @method('PUT')
                        @endif

                        <div class="row">
                            {{-- Input Tanggal --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tanggal</label>
                                <input type="date" name="tanggal" id="tanggal" class="form-control" 
                                    value="{{ old('tanggal', $presensi->tanggal ?? date('Y-m-d')) }}" required>
                            </div>

                            {{-- Dropdown Hari (Senin-Jumat) --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Hari</label>
                                <select name="hari" id="hari" class="form-select border-primary" required>
                                    <option value="">-- Pilih Hari --</option>
                                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $h)
                                        <option value="{{ $h }}" {{ old('hari', $presensi->hari) == $h ? 'selected' : '' }}>
                                            {{ $h }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-primary">*Otomatis terpilih saat tanggal diisi.</small>
                            </div>

                            {{-- Dropdown Mata Kuliah --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Mata Kuliah</label>
                                <select name="Kode_mk" id="kode_mk_select" class="form-select @error('Kode_mk') is-invalid @enderror" required>
                                    <option value="" data-dosen="--">-- Pilih Mata Kuliah --</option>
                                    @foreach($matakuliah as $mk)
                                        <option value="{{ $mk->Kode_mk }}" 
                                            data-dosen="{{ $mk->dosen->Nama ?? 'Dosen Tidak Ditemukan' }}"
                                            {{ (old('Kode_mk', $presensi->Kode_mk ?? ($selected_mk->Kode_mk ?? '')) == $mk->Kode_mk) ? 'selected' : '' }}>
                                            {{ $mk->Nama_mk }} (Semester {{ $mk->semester }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Info Dosen Pengampu --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-primary fw-bold">Dosen Pengampu</label>
                                <input type="text" id="dosen_pengampu" class="form-control bg-soft-primary" 
                                    value="{{ $selected_mk->dosen->Nama ?? ($presensi->matakuliah->dosen->Nama ?? '-') }}" readonly>
                            </div>

                            {{-- Dropdown Mahasiswa --}}
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Mahasiswa</label>
                                <select name="NIM" id="nim_select" class="form-select @error('NIM') is-invalid @enderror" required>
                                    <option value="">-- Pilih Mahasiswa --</option>
                                    @foreach($mahasiswa as $m)
                                        <option value="{{ $m->NIM }}" {{ (old('NIM', $presensi->NIM) == $m->NIM) ? 'selected' : '' }}>
                                            {{ $m->NIM }} - {{ $m->Nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Status Kehadiran --}}
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Status Kehadiran</label>
                                <div class="d-flex gap-4 p-3 border rounded bg-light">
                                    @foreach(['Hadir', 'Izin', 'Sakit', 'Alpa'] as $status)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status_kehadiran" value="{{ $status }}" 
                                            id="{{ $status }}" {{ old('status_kehadiran', $presensi->status_kehadiran ?? 'Hadir') == $status ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="{{ $status }}">{{ $status }}</label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary shadow">
                                <i class="fas fa-save me-1"></i> Simpan Data Presensi
                            </button>
                            <a href="{{ route('presensi.index') }}" class="btn btn-soft-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tanggalInput = document.getElementById('tanggal');
        const hariSelect = document.getElementById('hari');
        const mkSelect = document.getElementById('kode_mk_select');
        const dosenInput = document.getElementById('dosen_pengampu');
        const nimSelect = document.getElementById('nim_select');

        // FUNGSI UTAMA: Mengubah tanggal menjadi Nama Hari Indonesia
        function updateHariOtomatis() {
            if(tanggalInput.value) {
                const date = new Date(tanggalInput.value);
                // Array hari sesuai index getDay() (0=Minggu, 1=Senin, dst)
                const hariArr = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                const namaHariIndonesia = hariArr[date.getDay()];
                
                // Cek apakah hari tersebut ada dalam dropdown (Senin-Jumat)
                const exists = Array.from(hariSelect.options).some(option => option.value === namaHariIndonesia);
                
                if(exists) {
                    hariSelect.value = namaHariIndonesia;
                } else {
                    hariSelect.value = ""; // Kosongkan jika Sabtu/Minggu
                    alert("Perhatian: Anda memilih hari " + namaHariIndonesia + ". Presensi hanya tersedia Senin - Jumat.");
                }
            }
        }

        // Jalankan fungsi saat tanggal diganti
        tanggalInput.addEventListener('change', updateHariOtomatis);

        // Jalankan fungsi saat halaman pertama kali dimuat (untuk mode Edit)
        if(!hariSelect.value) {
            updateHariOtomatis();
        }

        // Logic Update Dosen & AJAX Mahasiswa
        mkSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            dosenInput.value = selectedOption.getAttribute('data-dosen') || '--';

            const kodeMk = this.value;
            if (!kodeMk) return;

            fetch(`/api/mahasiswa-by-mk/${kodeMk}`)
                .then(response => response.json())
                .then(data => {
                    nimSelect.innerHTML = '<option value="">-- Pilih Mahasiswa --</option>';
                    data.forEach(mhs => {
                        nimSelect.innerHTML += `<option value="${mhs.NIM}">${mhs.NIM} - ${mhs.Nama}</option>`;
                    });
                });
        });
    });
</script>
@endsection