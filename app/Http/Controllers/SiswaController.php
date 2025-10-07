<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Services\MooraService;

class SiswaController extends Controller
{
    protected $mooraService;

    public function __construct(MooraService $mooraService)
    {
        $this->mooraService = $mooraService;
    }

    public function dashboard()
    {
        $user = Auth::user();
        $siswa = $user->siswa;

        if (!$siswa) {
            return view('siswa.no_data');
        }

        $kriteriaList = Kriteria::orderBy('kode')->get();
        $penilaianList = Penilaian::where('siswa_id', $siswa->id)
            ->with('kriteria')
            ->get()
            ->keyBy('kriteria_id');

        $hasil = $this->mooraService->getHasilBySiswa($siswa->id);

        return view('siswa.dashboard', compact('siswa', 'kriteriaList', 'penilaianList', 'hasil'));
    }
}
