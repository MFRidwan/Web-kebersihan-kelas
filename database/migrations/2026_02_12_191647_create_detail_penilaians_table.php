<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('detail_penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksi_penilaian')->onDelete('cascade');
            $table->foreignId('kriteria_id')->constrained('kriteria_penilaian')->onDelete('cascade');
            $table->integer('nilai');
            $table->decimal('skor_akhir', 8, 2)->default(0);
            $table->timestamps();

            $table->unique(['transaksi_id', 'kriteria_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('detail_penilaian');
    }
};
