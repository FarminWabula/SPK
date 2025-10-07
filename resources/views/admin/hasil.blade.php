@extends('layouts.app')

@section('title', 'Hasil MOORA')
@section('page-title', 'Hasil Perhitungan MOORA')

@section('sidebar')
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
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
        <a class="nav-link active" href="{{ route('admin.hasil') }}">
            <i class="bi bi-graph-up"></i> Hasil MOORA
        </a>
    </li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Hasil Perhitungan MOORA & Ranking Siswa</h5>
    </div>
    <div class="card-body">
        @if($hasil->isEmpty())
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i> Belum ada hasil perhitungan. Guru BK perlu menjalankan proses MOORA terlebih dahulu.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Ranking</th>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Nilai Optimasi</th>
                            <th>Rekomendasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hasil as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->ranking }}</strong>
                                @if($item->ranking <= 3)
                                    <i class="bi bi-trophy-fill text-warning"></i>
                                @endif
                            </td>
                            <td>{{ $item->siswa->nisn }}</td>
                            <td>{{ $item->siswa->nama }}</td>
                            <td>{{ $item->siswa->kelas }}</td>
                            <td>{{ number_format($item->nilai_optimasi, 4) }}</td>
                            <td>
                                <span class="badge bg-{{ $item->rekomendasi == 'IPA' ? 'primary' : 'success' }}">
                                    {{ $item->rekomendasi }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
