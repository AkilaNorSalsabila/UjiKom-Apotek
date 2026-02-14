@extends('layouts.app')

@section('header_custom')
{{-- Menyesuaikan tinggi agar tetap proporsional --}}
<div class="iq-navbar-header" style="height: 240px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                {{-- Padding-top dikurangi dari 100px/80px menjadi 65px agar teks naik ke atas --}}
                <div class="flex-wrap d-flex justify-content-between align-items-center" style="padding-top: 15px;">
                    <div class="text-white">
                        <h1 class="text-white mb-2" style="font-weight: 800; letter-spacing: -1px;">Hello, {{ Auth::user()->nama_lengkap ?? Auth::user()->username }}! 👋</h1>
                        <p class="text-white mb-0 opacity-75 fw-light" style="font-size: 1.1rem;">
                            Selamat datang di <span class="fw-bold">Sistem Informasi Akademik</span>. Anda login sebagai <span class="badge rounded-pill bg-soft-light text-white">{{ Auth::user()->role }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" alt="header" class="theme-color-default-img img-fluid w-100 h-100" style="object-fit: cover; filter: brightness(0.85);">
    </div>
</div>
@endsection

@section('content')
{{-- Card Statistik Utama --}}
{{-- mt-n5 membuat card lebih turun ke bawah dibandingkan mt-n10 atau mt-n8 --}}
<div class="row mt-n5">
    @php
        $stats = [
            ['title' => 'Mahasiswa', 'count' => $total_mahasiswas ?? 0, 'icon' => 'fas fa-user-graduate', 'color' => '#3a57e8', 'bg' => 'rgba(58, 87, 232, 0.1)'],
            ['title' => 'Dosen', 'count' => $total_dosen ?? 0, 'icon' => 'fas fa-chalkboard-teacher', 'color' => '#08B1BA', 'bg' => 'rgba(8, 177, 186, 0.1)'],
            ['title' => 'Mata Kuliah', 'count' => $total_matakuliah ?? 0, 'icon' => 'fas fa-book-open', 'color' => '#198754', 'bg' => 'rgba(25, 135, 84, 0.1)'],
            ['title' => 'Ruang Kuliah', 'count' => $total_ruang ?? 0, 'icon' => 'fas fa-door-open', 'color' => '#c03221', 'bg' => 'rgba(192, 50, 33, 0.1)'],
        ];
    @endphp

    @foreach($stats as $stat)
    <div class="col-md-6 col-lg-3 mb-4">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100 transition-up">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between">
                    <div class="flex-grow-1">
                        <p class="mb-1 fw-bold text-muted text-uppercase tracking-wider" style="font-size: 0.75rem;">{{ $stat['title'] }}</p>
                        <h2 class="mb-0 fw-black text-dark tracking-tight">{{ number_format($stat['count']) }}</h2>
                    </div>
                    <div class="rounded-4 p-3 d-flex align-items-center justify-content-center" style="background: {{ $stat['bg'] }}; min-width: 60px; min-height: 60px;">
                        <i class="{{ $stat['icon'] }} fa-xl" style="color: {{ $stat['color'] }};"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress rounded-pill" style="height: 4px;">
                        <div class="progress-bar" role="progressbar" style="width: 70%; background-color: {{ $stat['color'] }};" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row mt-2">
    {{-- Grafik Kehadiran --}}
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-lg rounded-4 h-100">
            <div class="card-header border-0 bg-transparent pt-4 px-4 d-flex justify-content-between align-items-center">
                <h4 class="card-title fw-bold text-dark mb-0">Statistik Kehadiran Mahasiswa</h4>
                <div class="dropdown">
                    <button class="btn btn-soft-secondary btn-sm rounded-pill px-3" type="button">Tahun ini</button>
                </div>
            </div>
            <div class="card-body px-4 pb-4">
                <div id="chart-kehadiran"></div>
            </div>
        </div>
    </div>

    {{-- Profile Card Mini --}}
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-lg rounded-4 h-100 position-relative overflow-hidden">
            <div class="p-4 text-center">
                <div class="position-relative d-inline-block mb-3">
                    <img src="{{ asset('assets/images/avatars/01.png') }}" class="rounded-circle shadow-sm border border-4 border-white" style="width: 110px; height: 110px; object-fit: cover;">
                    <span class="position-absolute bottom-0 end-0 p-2 bg-success border border-2 border-white rounded-circle"></span>
                </div>
                <h5 class="fw-bold mb-1 text-dark">{{ Auth::user()->nama_lengkap ?? Auth::user()->username }}</h5>
                <p class="text-primary fw-medium small text-uppercase tracking-widest mb-3">{{ Auth::user()->role }}</p>
                
                <div class="d-flex justify-content-center gap-2 mb-4">
                    <span class="badge bg-soft-primary text-primary px-3 py-2 rounded-pill small">ID: #{{ Auth::user()->id }}</span>
                    <span class="badge bg-soft-info text-info px-3 py-2 rounded-pill small">Online</span>
                </div>
                
                <hr class="opacity-10">
                
                <div class="text-start mt-4">
                    <p class="small text-muted mb-1 fw-bold text-uppercase">Informasi Sistem</p>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary small text-nowrap">Versi Aplikasi</span>
                        <span class="fw-bold small text-dark">v2.4.0</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary small text-nowrap">Status Server</span>
                        <span class="text-success small fw-bold"><i class="fas fa-circle fa-xs me-1"></i> Stabil</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* mt-n5 memastikan card statistik berada di bawah area teks tapi tetap menggantung sedikit */
    .mt-n5 { margin-top: -3rem !important; } 
    .fw-black { font-weight: 850; }
    .tracking-wider { letter-spacing: 0.05em; }
    .tracking-tight { letter-spacing: -0.02em; }
    .bg-soft-light { background-color: rgba(255, 255, 255, 0.2); backdrop-filter: blur(5px); }
    .bg-soft-primary { background-color: rgba(58, 87, 232, 0.1); }
    .bg-soft-info { background-color: rgba(8, 177, 186, 0.1); }
    
    .transition-up { transition: all 0.3s ease; }
    .transition-up:hover { transform: translateY(-7px); }
    
    .card { backdrop-filter: blur(10px); }
    /* Box shadow diperbaiki agar lebih clean */
    .shadow-lg { box-shadow: 0 10px 30px rgba(0,0,0,0.07) !important; }

    @media (max-width: 768px) {
        .mt-n5 { margin-top: -1.5rem !important; }
        .iq-navbar-header { height: 280px !important; }
    }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var options = {
            series: [
                {{ $grafik_hadir ?? 0 }}, 
                {{ $grafik_izin ?? 0 }}, 
                {{ $grafik_sakit ?? 0 }}, 
                {{ $grafik_alpa ?? 0 }}
            ],
            chart: { 
                type: 'donut', 
                height: 380,
                fontFamily: 'Plus Jakarta Sans, sans-serif'
            },
            dataLabels: { enabled: false },
            stroke: { width: 0 },
            labels: ['Hadir', 'Izin', 'Sakit', 'Alpa'],
            colors: ['#3a57e8', '#08B1BA', '#f16a1b', '#c03221'],
            plotOptions: { 
                pie: { 
                    donut: { 
                        size: '80%', 
                        labels: { 
                            show: true, 
                            name: { fontSize: '14px', fontWeight: 600, color: '#8898aa', offsetY: -10 },
                            value: { fontSize: '32px', fontWeight: 800, color: '#111', offsetY: 10 },
                            total: { 
                                show: true, 
                                label: 'Total Data',
                                color: '#8898aa',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                                }
                            } 
                        } 
                    } 
                } 
            },
            legend: { 
                position: 'bottom',
                fontSize: '14px',
                fontWeight: 600,
                markers: { radius: 12, width: 10, height: 10 }
            }
        };

        var chart = new ApexCharts(document.querySelector("#chart-kehadiran"), options);
        chart.render();
    });
</script>
@endpush