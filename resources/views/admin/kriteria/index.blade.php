@extends('layouts.app')

@section('title', 'Kelola Kriteria')
@section('page-title', 'Kelola Kriteria Penilaian')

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
        <a class="nav-link active" href="{{ route('admin.kriteria') }}">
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
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Kriteria</h5>
        <a href="{{ route('admin.kriteria.create') }}" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Kriteria
        </a>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> <strong>Catatan:</strong> Total bobot semua kriteria harus = 1
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Bobot</th>
                        <th>Tipe</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalBobot = 0; @endphp
                    @forelse($kriteriaList as $kriteria)
                    @php $totalBobot += $kriteria->bobot; @endphp
                    <tr>
                        <td><strong>{{ $kriteria->kode }}</strong></td>
                        <td>{{ $kriteria->nama }}</td>
                        <td>{{ $kriteria->bobot }}</td>
                        <td>
                            <span class="badge bg-{{ $kriteria->tipe == 'benefit' ? 'success' : 'warning' }}">
                                {{ ucfirst($kriteria->tipe) }}
                            </span>
                        </td>
                        <td>{{ $kriteria->keterangan }}</td>
                        <td>
                            <a href="{{ route('admin.kriteria.edit', $kriteria->id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.kriteria.delete', $kriteria->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus kriteria ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data</td>
                    </tr>
                    @endforelse
                    @if(!$kriteriaList->isEmpty())
                    <tr class="table-active">
                        <td colspan="2" class="text-end"><strong>Total Bobot:</strong></td>
                        <td><strong>{{ number_format($totalBobot, 2) }}</strong></td>
                        <td colspan="3">
                            @if(abs($totalBobot - 1) < 0.01)
                                <span class="badge bg-success">Valid</span>
                            @else
                                <span class="badge bg-danger">Harus = 1</span>
                            @endif
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
