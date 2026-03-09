<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kriteria_penilaian', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kriteria');
            $table->text('deskripsi')->nullable();
            $table->integer('bobot');
            $table->enum('tipe', ['lantai', 'meja', 'jendela', 'papan_tulis', 'lemari', 'kebersihan_umum'])->default('kebersihan_umum');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kriteria_penilaian');
    }
};
