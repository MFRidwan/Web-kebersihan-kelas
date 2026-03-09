<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPenilaian extends Model
{
    use HasFactory;

    protected $table = 'detail_penilaian';

    protected $fillable = [
        'transaksi_id', 'kriteria_id', 'nilai', 'skor_akhir'
    ];

    public function transaksi()
    {
        return $this->belongsTo(TransaksiPenilaian::class, 'transaksi_id');
    }

    public function kriteria()
    {
        return $this->belongsTo(KriteriaPenilaian::class, 'kriteria_id');
    }
}
