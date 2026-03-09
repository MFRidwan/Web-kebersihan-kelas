<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KriteriaPenilaian extends Model
{
    use HasFactory;

    protected $table = 'kriteria_penilaian';

    protected $fillable = [
        'nama_kriteria', 'deskripsi', 'bobot', 'tipe'
    ];

    public function detailPenilaians()
    {
        return $this->hasMany(DetailPenilaian::class, 'kriteria_id');
    }
}   
