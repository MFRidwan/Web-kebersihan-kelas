<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiPenilaian extends Model
{
    use HasFactory;

    protected $table = 'transaksi_penilaian';

    protected $fillable = [
        'kelas_id',
        'user_id',
        'tanggal',
        'total_skor',
        'foto_bukti',
        'catatan',
        'status'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'total_skor' => 'float'
    ];

    // Relasi ke Kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    // Relasi ke User (Penilai) - NAMA METHOD INI PENTING!
    public function penilai()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Detail Penilaian
    public function details()
    {
        return $this->hasMany(DetailPenilaian::class, 'transaksi_id');
    }
}
