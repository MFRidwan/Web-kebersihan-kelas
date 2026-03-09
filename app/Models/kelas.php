<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas', 'jurusan', 'wali_kelas', 'total_siswa'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function penilaians()
    {
        return $this->hasMany(TransaksiPenilaian::class);
    }

    public function pengumuman()
    {
        return $this->hasMany(Pengumuman::class);
    }

    public function getRataRataSkorAttribute()
    {
        return $this->penilaians()->avg('total_skor') ?? 0;
    }
}
