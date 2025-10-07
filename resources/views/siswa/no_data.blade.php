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
<div class="alert alert-warning">
    <h4><i class="bi bi-exclamation-triangle"></i> Data Siswa Tidak Ditemukan</h4>
    <p class="mb-0">Akun Anda belum terhubung dengan data siswa. Silakan hubungi Administrator untuk menghubungkan akun Anda dengan data siswa.</p>
</div>
@endsection
