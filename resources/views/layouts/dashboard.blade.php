@extends('layouts.app')

@section('header_custom')
{{-- Header Biru khusus Dashboard (Tinggi 215px + Teks Hello) --}}
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center" style="padding-top: 60px;">
                    <div class="text-white">
                        <h1 class="text-white mb-2" style="font-weight: 800;">Hello, {{ Auth::user()->nama_lengkap ?? Auth::user()->username }}! 👋</h1>
                        <p class="text-white opacity-75">Selamat datang di Sistem Informasi Akademik. Anda login sebagai <b>{{ Auth::user()->role }}</b>.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" alt="header" class="theme-color-default-img img-fluid w-100 h-100">
    </div>
</div>
@endsection

@section('content')
{{-- Gunakan mt-n10 agar card statistik naik ke area biru --}}
<div class="row mt-n10">
    {{-- Card Mahasiswa --}}
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 bg-white">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1 fw-bold text-secondary text-uppercase small">Mahasiswa</p>
                        <h2 class="mb-0 fw-bold text-dark">{{ number_format($total_mahasiswas ?? 0) }}</h2>
                    </div>
                    <div class="rounded-circle p-3" style="background: rgba(58, 87, 232, 0.1);">
                        <i class="fas fa-user-graduate fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Dosen --}}
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 bg-white">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1 fw-bold text-secondary text-uppercase small">Dosen</p>
                        <h2 class="mb-0 fw-bold text-dark">{{ number_format($total_dosen ?? 0) }}</h2>
                    </div>
                    <div class="rounded-circle p-3" style="background: rgba(8, 177, 186, 0.1);">
                        <i class="fas fa-chalkboard-teacher fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Mata Kuliah --}}
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 bg-white">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1 fw-bold text-secondary text-uppercase small">Mata Kuliah</p>
                        <h2 class="mb-0 fw-bold text-dark">{{ number_format($total_matakuliah ?? 0) }}</h2>
                    </div>
                    <div class="rounded-circle p-3" style="background: rgba(25, 135, 84, 0.1);">
                        <i class="fas fa-book fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Ruang --}}
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 bg-white">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1 fw-bold text-secondary text-uppercase small">Ruang</p>
                        <h2 class="mb-0 fw-bold text-dark">{{ number_format($total_ruang ?? 0) }}</h2>
                    </div>
                    <div class="rounded-circle p-3" style="background: rgba(192, 50, 33, 0.1);">
                        <i class="fas fa-building fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header border-0 bg-transparent pt-4 px-4">
                <h4 class="card-title fw-bold">Statistik Kehadiran Mahasiswa</h4>
            </div>
            <div class="card-body px-4 pb-4">
                <div id="chart-kehadiran"></div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4 bg-white">
            <img src="{{ asset('assets/images/avatars/01.png') }}" class="rounded-circle img-thumbnail mb-3 mx-auto" style="width: 100px; height: 100px; object-fit: cover;">
            <h5 class="fw-bold mb-0 text-dark">{{ Auth::user()->nama_lengkap ?? Auth::user()->username }}</h5>
            <p class="text-muted small text-capitalize">{{ Auth::user()->role }}</p>
            <hr>
            <p class="small text-muted">Sistem Informasi Akademik v2.0</p>
        </div>
    </div>
</div>

<style>
    .mt-n10 { margin-top: -4rem !important; }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var options = {
            series: [{{ $grafik_hadir ?? 0 }}, {{ $grafik_izin ?? 0 }}, {{ $grafik_sakit ?? 0 }}, {{ $grafik_alpa ?? 0 }}],
            chart: { type: 'donut', height: 350 },
            labels: ['Hadir', 'Izin', 'Sakit', 'Alpa'],
            colors: ['#3a57e8', '#08B1BA', '#f16a1b', '#c03221'],
            plotOptions: { pie: { donut: { size: '75%', labels: { show: true, total: { show: true, label: 'Total' } } } } },
            legend: { position: 'bottom' }
        };
        var chart = new ApexCharts(document.querySelector("#chart-kehadiran"), options);
        chart.render();
    });
</script>
@endpush