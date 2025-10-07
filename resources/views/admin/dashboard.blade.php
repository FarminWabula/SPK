@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('sidebar')
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.users') }}">
            <i class="bi bi-people"></i> Kelola Users
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.siswa') }}">
            <i class="bi bi-person-badge"></i> Kelola Siswa
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.kriteria') }}">
            <i class="bi bi-list-check"></i> Kelola Kriteria
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.hasil') }}">
            <i class="bi bi-graph-up"></i> Hasil MOORA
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
                        <h6 class="text-muted mb-2">Total Users</h6>
                        <h2 class="mb-0">{{ $totalUsers }}</h2>
                    </div>
                    <div class="text-primary">
                        <i class="bi bi-people" style="font-size: 2.5rem;"></i>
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
                <p class="mb-0">Anda login sebagai <strong>Administrator</strong>. Anda memiliki akses penuh untuk mengelola sistem SPK MOORA.</p>
                <hr>
                <h6>Fitur yang Tersedia:</h6>
                <ul>
                    <li>Kelola data users (Admin, Guru BK, Siswa)</li>
                    <li>Kelola data siswa dan biodata lengkap</li>
                    <li>Kelola kriteria penilaian dan bobotnya</li>
                    <li>Melihat hasil perhitungan MOORA</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
