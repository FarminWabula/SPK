@extends('layouts.app')

@section('title', 'Dashboard Siswa')
@section('page-title', 'Dashboard Siswa')

@section('sidebar')
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('siswa.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Profil Siswa</h5>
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
                    <tr>
                        <td><strong>Jenis Kelamin</strong></td>
                        <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Lahir</strong></td>
                        <td>{{ $siswa->tanggal_lahir->format('d/m/Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        @if($hasil)
        <div class="card">
            <div class="card-header bg-{{ $hasil->rekomendasi == 'IPA' ? 'primary' : 'success' }} text-white">
                <h5 class="mb-0">Rekomendasi Jurusan</h5>
            </div>
            <div class="card-body text-center">
                <h1 class="display-3 text-{{ $hasil->rekomendasi == 'IPA' ? 'primary' : 'success' }}">
                    {{ $hasil->rekomendasi }}
                </h1>
                <p class="mb-2">Ranking: <strong>{{ $hasil->ranking }}</strong></p>
                <p class="mb-0">Nilai Optimasi: <strong>{{ number_format($hasil->nilai_optimasi, 4) }}</strong></p>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-8">
        <div class="card mb-4">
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
                            <th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kriteriaList as $kriteria)
                        <tr>
                            <td>{{ $kriteria->kode }}</td>
                            <td>{{ $kriteria->nama }}</td>
                            <td>{{ $kriteria->bobot }}</td>
                            <td>
                                @if(isset($penilaianList[$kriteria->id]))
                                    <span class="badge bg-success">{{ $penilaianList[$kriteria->id]->nilai }}</span>
                                @else
                                    <span class="badge bg-secondary">Belum dinilai</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if(!$hasil)
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Hasil perhitungan MOORA belum tersedia. Silakan tunggu hingga Guru BK melakukan proses perhitungan.
        </div>
        @endif
    </div>
</div>
@endsection
