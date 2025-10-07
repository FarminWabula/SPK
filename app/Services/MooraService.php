<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\HasilMoora;
use Illuminate\Support\Facades\DB;

class MooraService
{
    public function hitungMoora($periode = null)
    {
        if (!$periode) {
            $periode = date('Y-m');
        }

        $siswaList = Siswa::all();
        $kriteriaList = Kriteria::orderBy('kode')->get();

        if ($siswaList->isEmpty() || $kriteriaList->isEmpty()) {
            return [
                'success' => false,
                'message' => 'Data siswa atau kriteria tidak tersedia'
            ];
        }

        $matrixKeputusan = [];
        foreach ($siswaList as $siswa) {
            $row = [];
            foreach ($kriteriaList as $kriteria) {
                $penilaian = Penilaian::where('siswa_id', $siswa->id)
                    ->where('kriteria_id', $kriteria->id)
                    ->first();

                $row[] = $penilaian ? (float) $penilaian->nilai : 0;
            }
            $matrixKeputusan[$siswa->id] = $row;
        }

        $matrixNormalisasi = $this->normalisasi($matrixKeputusan);

        $hasilOptimasi = $this->optimasi($matrixNormalisasi, $kriteriaList, $siswaList);

        arsort($hasilOptimasi);

        $ranking = 1;
        $totalSiswa = count($hasilOptimasi);
        $batasIPA = ceil($totalSiswa * 0.5);

        HasilMoora::where('periode', $periode)->delete();

        foreach ($hasilOptimasi as $siswaId => $nilaiOptimasi) {
            $rekomendasi = ($ranking <= $batasIPA) ? 'IPA' : 'IPS';

            $normalisasiSiswa = [];
            foreach ($kriteriaList as $index => $kriteria) {
                $normalisasiSiswa[$kriteria->kode] = $matrixNormalisasi[$siswaId][$index];
            }

            HasilMoora::create([
                'siswa_id' => $siswaId,
                'nilai_normalisasi' => $normalisasiSiswa,
                'nilai_optimasi' => $nilaiOptimasi,
                'ranking' => $ranking,
                'rekomendasi' => $rekomendasi,
                'periode' => $periode,
            ]);

            $ranking++;
        }

        return [
            'success' => true,
            'message' => 'Perhitungan MOORA berhasil dilakukan',
            'total_siswa' => $totalSiswa
        ];
    }

    private function normalisasi($matrix)
    {
        $jumlahKriteria = count(reset($matrix));
        $normalized = [];

        for ($j = 0; $j < $jumlahKriteria; $j++) {
            $sumSquare = 0;
            foreach ($matrix as $row) {
                $sumSquare += pow($row[$j], 2);
            }
            $sqrtSum = sqrt($sumSquare);

            foreach ($matrix as $siswaId => $row) {
                $normalized[$siswaId][$j] = $sqrtSum > 0 ? $row[$j] / $sqrtSum : 0;
            }
        }

        return $normalized;
    }

    private function optimasi($matrixNormalisasi, $kriteriaList, $siswaList)
    {
        $hasil = [];

        foreach ($siswaList as $siswa) {
            $nilaiOptimasi = 0;

            foreach ($kriteriaList as $index => $kriteria) {
                $nilaiNormal = $matrixNormalisasi[$siswa->id][$index];
                $bobot = (float) $kriteria->bobot;

                if ($kriteria->isBenefit()) {
                    $nilaiOptimasi += ($nilaiNormal * $bobot);
                } else {
                    $nilaiOptimasi -= ($nilaiNormal * $bobot);
                }
            }

            $hasil[$siswa->id] = $nilaiOptimasi;
        }

        return $hasil;
    }

    public function getHasil($periode = null)
    {
        if (!$periode) {
            $periode = date('Y-m');
        }

        return HasilMoora::with('siswa')
            ->where('periode', $periode)
            ->orderBy('ranking')
            ->get();
    }

    public function getHasilBySiswa($siswaId, $periode = null)
    {
        if (!$periode) {
            $periode = date('Y-m');
        }

        return HasilMoora::with(['siswa'])
            ->where('siswa_id', $siswaId)
            ->where('periode', $periode)
            ->first();
    }
}
