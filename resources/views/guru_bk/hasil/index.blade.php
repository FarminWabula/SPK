@extends('layouts.app')

@section('title', 'Hasil MOORA')
@section('page-title', 'Hasil & Ranking MOORA')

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
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Hasil Perhitungan MOORA & Ranking Siswa</h5>
    </div>
    <div class="card-body">
        @if($hasil->isEmpty())
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i> Belum ada hasil perhitungan. Silakan jalankan proses MOORA terlebih dahulu.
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
                            <th>Aksi</th>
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
                            <td>
                                <a href="{{ route('guru_bk.hasil.detail', $item->siswa_id) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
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
