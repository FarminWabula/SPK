@extends('layouts.app')

@section('title', 'Input Penilaian')
@section('page-title', 'Input Penilaian - ' . $siswa->nama)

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
<div class="row">
    <div class="col-md-4">
        <div class="card">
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
                    <tr>
                        <td><strong>Jenis Kelamin</strong></td>
                        <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Form Penilaian</h5>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('guru_bk.penilaian.store', $siswa->id) }}">
                    @csrf
                    @foreach($kriteriaList as $kriteria)
                        <div class="mb-3">
                            <label for="nilai_{{ $kriteria->id }}" class="form-label">
                                <strong>{{ $kriteria->kode }} - {{ $kriteria->nama }}</strong>
                                <span class="badge bg-info">Bobot: {{ $kriteria->bobot }}</span>
                                <span class="badge bg-{{ $kriteria->tipe == 'benefit' ? 'success' : 'warning' }}">
                                    {{ ucfirst($kriteria->tipe) }}
                                </span>
                            </label>
                            <small class="text-muted d-block mb-2">{{ $kriteria->keterangan }}</small>
                            <input
                                type="number"
                                class="form-control"
                                id="nilai_{{ $kriteria->id }}"
                                name="nilai_{{ $kriteria->id }}"
                                value="{{ $penilaianData[$kriteria->id] ?? old('nilai_' . $kriteria->id) }}"
                                min="0"
                                max="100"
                                step="0.01"
                                required
                            >
                        </div>
                    @endforeach

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('guru_bk.penilaian') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan Penilaian
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
