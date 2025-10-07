@extends('layouts.app')

@section('title', 'Dashboard Guru BK')
@section('page-title', 'Dashboard Guru BK')

@section('sidebar')
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('guru_bk.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('guru_bk.penilaian') }}">
            <i class="bi bi-clipboard-data"></i> Input Penilaian
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('guru_bk.moora') }}">
            <i class="bi bi-calculator"></i> Proses MOORA
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('guru_bk.hasil') }}">
            <i class="bi bi-graph-up"></i> Hasil & Ranking
        </a>
    </li>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Siswa</h6>
                        <h2 class="mb-0">{{ $totalSiswa }}</h2>
                    </div>
                    <div class="text-success">
                        <i class="bi bi-person-badge" style="font-size: 2.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Kriteria</h6>
                        <h2 class="mb-0">{{ $totalKriteria }}</h2>
                    </div>
                    <div class="text-info">
                        <i class="bi bi-list-check" style="font-size: 2.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Penilaian Saya</h6>
                        <h2 class="mb-0">{{ $totalPenilaian }}</h2>
                    </div>
                    <div class="text-primary">
                        <i class="bi bi-clipboard-data" style="font-size: 2.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Hasil MOORA</h6>
                        <h2 class="mb-0">{{ $totalHasil }}</h2>
                    </div>
                    <div class="text-warning">
                        <i class="bi bi-graph-up" style="font-size: 2.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Selamat Datang, {{ Auth::user()->nama_lengkap }}</h5>
            </div>
            <div class="card-body">
                <p class="mb-0">Anda login sebagai <strong>Guru BK</strong>. Silakan kelola penilaian siswa dan proses perhitungan MOORA.</p>
                <hr>
                <h6>Alur Kerja:</h6>
                <ol>
                    <li>Input penilaian untuk setiap siswa berdasarkan kriteria yang tersedia</li>
                    <li>Jalankan proses perhitungan MOORA</li>
                    <li>Lihat hasil ranking dan rekomendasi jurusan untuk setiap siswa</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
