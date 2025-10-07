<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasUuids, Notifiable;

    protected $fillable = [
        'username',
        'password',
        'role',
        'nama_lengkap',
        'email',
    ];

    protected $hidden = [
        'password',
    ];

    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'guru_id');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isGuruBK()
    {
        return $this->role === 'guru_bk';
    }

    public function isSiswa()
    {
        return $this->role === 'siswa';
    }
}
