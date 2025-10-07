@extends('layouts.app')

@section('title', 'Proses MOORA')
@section('page-title', 'Proses Perhitungan MOORA')

@section('sidebar')
    <li class="nav-item">
        <a class="nav-link" href="{{ route('guru_bk.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('guru_bk.penilaian') }}">
            <i class="bi bi-clipboard-data"></i> Input Penilaian
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('guru_bk.moora') }}">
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
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Proses Perhitungan MOORA</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h6><i class="bi bi-info-circle"></i> Informasi</h6>
                    <p class="mb-0">Pastikan semua siswa sudah dinilai sebelum menjalankan proses MOORA. Sistem akan:</p>
                    <ol class="mt-2 mb-0">
                        <li>Melakukan normalisasi nilai</li>
                        <li>Menghitung optimasi berdasarkan bobot kriteria</li>
                        <li>Menentukan ranking siswa</li>
                        <li>Memberikan rekomendasi jurusan (IPA/IPS)</li>
                    </ol>
                </div>

                <form method="POST" action="{{ route('guru_bk.moora.hitung') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="periode" class="form-label">Periode</label>
                        <input type="month" class="form-control" id="periode" name="periode" value="{{ date('Y-m') }}" required>
                        <small class="text-muted">Format: Tahun-Bulan (contoh: 2025-10)</small>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg" onclick="return confirm('Yakin ingin memproses perhitungan MOORA?')">
                            <i class="bi bi-calculator"></i> Proses Perhitungan MOORA
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Perhatian</h5>
            </div>
            <div class="card-body">
                <p class="mb-0">Proses ini akan menghapus hasil perhitungan sebelumnya pada periode yang sama dan membuat perhitungan baru berdasarkan data penilaian terkini.</p>
            </div>
        </div>
    </div>
</div>
@endsection
