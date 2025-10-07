@extends('layouts.app')

@section('title', 'Input Penilaian')
@section('page-title', 'Input Penilaian Siswa')

@section('sidebar')
    <li class="nav-item">
        <a class="nav-link" href="{{ route('guru_bk.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" href="{{ route('guru_bk.penilaian') }}">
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
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Pilih Siswa untuk Dinilai</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NISN</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswaList as $index => $siswa)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $siswa->nisn }}</td>
                        <td>{{ $siswa->nama }}</td>
                        <td>{{ $siswa->kelas }}</td>
                        <td>
                            <a href="{{ route('guru_bk.penilaian.input', $siswa->id) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i> Input Nilai
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data siswa</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
