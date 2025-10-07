<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Kriteria extends Model
{
    use HasUuids;

    protected $table = 'kriteria';

    protected $fillable = [
        'kode',
        'nama',
        'bobot',
        'tipe',
        'keterangan',
    ];

    protected $casts = [
        'bobot' => 'decimal:2',
    ];

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }

    public function isBenefit()
    {
        return $this->tipe === 'benefit';
    }

    public function isCost()
    {
        return $this->tipe === 'cost';
    }
}
