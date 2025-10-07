<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\HasilMoora;
use App\Services\MooraService;

class GuruBKController extends Controller
{
    protected $mooraService;

    public function __construct(MooraService $mooraService)
    {
        $this->mooraService = $mooraService;
    }

    public function dashboard()
    {
        $totalSiswa = Siswa::count();
        $totalKriteria = Kriteria::count();
        $totalPenilaian = Penilaian::where('guru_id', Auth::id())->count();
        $totalHasil = HasilMoora::count();

        return view('guru_bk.dashboard', compact('totalSiswa', 'totalKriteria', 'totalPenilaian', 'totalHasil'));
    }

    public function penilaian()
    {
        $siswaList = Siswa::orderBy('nama')->get();
        return view('guru_bk.penilaian.index', compact('siswaList'));
    }

    public function inputPenilaian($siswaId)
    {
        $siswa = Siswa::findOrFail($siswaId);
        $kriteriaList = Kriteria::orderBy('kode')->get();

        $penilaianData = [];
        foreach ($kriteriaList as $kriteria) {
            $penilaian = Penilaian::where('siswa_id', $siswaId)
                ->where('kriteria_id', $kriteria->id)
                ->first();
            $penilaianData[$kriteria->id] = $penilaian ? $penilaian->nilai : '';
        }

        return view('guru_bk.penilaian.input', compact('siswa', 'kriteriaList', 'penilaianData'));
    }

    public function storePenilaian(Request $request, $siswaId)
    {
        $siswa = Siswa::findOrFail($siswaId);
        $kriteriaList = Kriteria::all();

        $rules = [];
        foreach ($kriteriaList as $kriteria) {
            $rules['nilai_' . $kriteria->id] = 'required|numeric|min:0|max:100';
        }

        $request->validate($rules);

        foreach ($kriteriaList as $kriteria) {
            $nilaiKey = 'nilai_' . $kriteria->id;

            Penilaian::updateOrCreate(
                [
                    'siswa_id' => $siswaId,
                    'kriteria_id' => $kriteria->id,
                ],
                [
                    'nilai' => $request->$nilaiKey,
                    'guru_id' => Auth::id(),
                ]
            );
        }

        return redirect()->route('guru_bk.penilaian')->with('success', 'Penilaian berhasil disimpan');
    }

    public function prosesMoora()
    {
        return view('guru_bk.moora.proses');
    }

    public function hitungMoora(Request $request)
    {
        $periode = $request->input('periode', date('Y-m'));

        $result = $this->mooraService->hitungMoora($periode);

        if ($result['success']) {
            return redirect()->route('guru_bk.hasil')->with('success', $result['message']);
        }

        return back()->with('error', $result['message']);
    }

    public function hasil()
    {
        $hasil = $this->mooraService->getHasil();
        return view('guru_bk.hasil.index', compact('hasil'));
    }

    public function detailHasil($siswaId)
    {
        $hasil = $this->mooraService->getHasilBySiswa($siswaId);

        if (!$hasil) {
            return redirect()->route('guru_bk.hasil')->with('error', 'Data hasil tidak ditemukan');
        }

        $siswa = $hasil->siswa;
        $kriteriaList = Kriteria::orderBy('kode')->get();
        $penilaianList = Penilaian::where('siswa_id', $siswaId)
            ->with('kriteria')
            ->get();

        return view('guru_bk.hasil.detail', compact('hasil', 'siswa', 'kriteriaList', 'penilaianList'));
    }
}
