@extends('layouts.app')

@section('title', 'Detail Hasil')
@section('page-title', 'Detail Hasil - ' . $siswa->nama)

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
        <a class="nav-link" href="{{ route('guru_bk.moora') }}">
            <i class="bi bi-calculator"></i> Proses MOORA
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('guru_bk.hasil') }}">
            <i class="bi bi-graph-up"></i> Hasil & Ranking
        </a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Data Siswa</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>NISN</strong></td>
                        <td>{{ $siswa->nisn }}</td>
                    </tr>
                    <tr>
                        <td><strong>Nama</strong></td>
                        <td>{{ $siswa->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>Kelas</strong></td>
                        <td>{{ $siswa->kelas }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-{{ $hasil->rekomendasi == 'IPA' ? 'primary' : 'success' }} text-white">
                <h5 class="mb-0">Hasil Akhir</h5>
            </div>
            <div class="card-body text-center">
                <h6 class="text-muted">Rekomendasi Jurusan</h6>
                <h1 class="display-3 text-{{ $hasil->rekomendasi == 'IPA' ? 'primary' : 'success' }}">
                    {{ $hasil->rekomendasi }}
                </h1>
                <hr>
                <p class="mb-1">Ranking: <strong>{{ $hasil->ranking }}</strong></p>
                <p class="mb-0">Nilai Optimasi: <strong>{{ number_format($hasil->nilai_optimasi, 4) }}</strong></p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Nilai Penilaian</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Kriteria</th>
                            <th>Bobot</th>
                            <th>Tipe</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kriteriaList as $kriteria)
                            @php
                                $penilaian = $penilaianList->firstWhere('kriteria_id', $kriteria->id);
                            @endphp
                            <tr>
                                <td><strong>{{ $kriteria->kode }}</strong></td>
                                <td>{{ $kriteria->nama }}</td>
                                <td>{{ $kriteria->bobot }}</td>
                                <td>
                                    <span class="badge bg-{{ $kriteria->tipe == 'benefit' ? 'success' : 'warning' }}">
                                        {{ ucfirst($kriteria->tipe) }}
                                    </span>
                                </td>
                                <td>
                                    @if($penilaian)
                                        <strong>{{ $penilaian->nilai }}</strong>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Nilai Normalisasi</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Kriteria</th>
                            <th>Nilai Normalisasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hasil->nilai_normalisasi as $kode => $nilai)
                            <tr>
                                <td><strong>{{ $kode }}</strong></td>
                                <td>{{ number_format($nilai, 4) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('guru_bk.hasil') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Hasil
            </a>
        </div>
    </div>
</div>
@endsection
