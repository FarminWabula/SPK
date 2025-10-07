<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class HasilMoora extends Model
{
    use HasUuids;

    protected $table = 'hasil_moora';

    protected $fillable = [
        'siswa_id',
        'nilai_normalisasi',
        'nilai_optimasi',
        'ranking',
        'rekomendasi',
        'periode',
    ];

    protected $casts = [
        'nilai_normalisasi' => 'array',
        'nilai_optimasi' => 'decimal:6',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
