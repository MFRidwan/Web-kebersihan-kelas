<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kelas;
use App\Models\KriteriaPenilaian;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sipekel.sch.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'nip' => 'ADM001',
            'is_active' => true
        ]);

        // Create Kelas
        $kelas = [
            ['nama_kelas' => 'X', 'jurusan' => 'RPL 1', 'wali_kelas' => 'Budi Santoso, S.Kom'],
            ['nama_kelas' => 'X', 'jurusan' => 'RPL 2', 'wali_kelas' => 'Dewi Lestari, S.Kom'],
            ['nama_kelas' => 'XI', 'jurusan' => 'RPL 1', 'wali_kelas' => 'Ahmad Fauzi, M.Kom'],
            ['nama_kelas' => 'XI', 'jurusan' => 'RPL 2All', 'wali_kelas' => 'Siti Aminah, S.Pd'],
            ['nama_kelas' => 'XII', 'jurusan' => 'RPL 1', 'wali_kelas' => 'Joko Widodo, S.T'],
            ['nama_kelas' => 'XII', 'jurusan' => 'RPL 2', 'wali_kelas' => 'Sri Rahayu, S.Pd'],
        ];

        foreach ($kelas as $k) {
            Kelas::create($k);
        }

        // Create Kriteria Penilaian
        $kriterias = [
            [
                'nama_kriteria' => 'Kebersihan Lantai',
                'deskripsi' => 'Kondisi lantai kelas, bebas dari debu, sampah, dan noda',
                'bobot' => 20,
                'tipe' => 'lantai'
            ],
            [
                'nama_kriteria' => 'Kerapihan Meja & Kursi',
                'deskripsi' => 'Meja dan kursi tersusun rapi, tidak ada coretan',
                'bobot' => 15,
                'tipe' => 'meja'
            ],
            [
                'nama_kriteria' => 'Kebersihan Jendela',
                'deskripsi' => 'Jendela bersih, tidak berdebu, dan dapat dibuka dengan baik',
                'bobot' => 15,
                'tipe' => 'jendela'
            ],
            [
                'nama_kriteria' => 'Papan Tulis',
                'deskripsi' => 'Papan tulis bersih, tidak ada bekas kapur/spidol',
                'bobot' => 10,
                'tipe' => 'papan_tulis'
            ],
            [
                'nama_kriteria' => 'Lemari & Rak',
                'deskripsi' => 'Lemari dan rak tertata rapi, bersih dari debu',
                'bobot' => 10,
                'tipe' => 'lemari'
            ],
            [
                'nama_kriteria' => 'Sirkulasi Udara',
                'deskripsi' => 'Sirkulasi udara baik, tidak lembab, dan tidak pengap',
                'bobot' => 15,
                'tipe' => 'kebersihan_umum'
            ],
            [
                'nama_kriteria' => 'Kebersihan Perlengkapan',
                'deskripsi' => 'Sapu, pel, tempat sampah dalam kondisi bersih dan tertata',
                'bobot' => 15,
                'tipe' => 'kebersihan_umum'
            ],
        ];

        foreach ($kriterias as $kriteria) {
            KriteriaPenilaian::create($kriteria);
        }

        // Create Penilai
        User::create([
            'name' => 'Tim Penilai OSIS',
            'email' => 'penilai@sipekel.sch.id',
            'password' => Hash::make('penilai123'),
            'role' => 'penilai',
            'nip' => 'PNL001',
            'is_active' => true
        ]);

        // Create Guru
        $guruData = [
            [
                'name' => 'Budi Santoso, S.Kom',
                'email' => 'budi@sipekel.sch.id',
                'kelas_id' => 1
            ],
            [
                'name' => 'Dewi Lestari, S.Kom',
                'email' => 'dewi@sipekel.sch.id',
                'kelas_id' => 2
            ],
            [
                'name' => 'Ahmad Fauzi, M.Kom',
                'email' => 'ahmad@sipekel.sch.id',
                'kelas_id' => 3
            ],
        ];

        foreach ($guruData as $guru) {
            User::create([
                'name' => $guru['name'],
                'email' => $guru['email'],
                'password' => Hash::make('guru123'),
                'role' => 'guru',
                'nip' => 'GRU' . str_pad($guru['kelas_id'], 3, '0', STR_PAD_LEFT),
                'kelas_id' => $guru['kelas_id'],
                'is_active' => true
            ]);
        }
    }
}
