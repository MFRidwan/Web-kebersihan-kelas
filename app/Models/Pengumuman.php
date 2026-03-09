<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    protected $fillable = [
        'kelas_id', 'judul', 'konten', 'tanggal_mulai', 'tanggal_selesai', 'status', 'minggu_ke', 'tahun'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

}
