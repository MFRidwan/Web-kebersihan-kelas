<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('transaksi_penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal');
            $table->decimal('total_skor', 8, 2)->default(0);
            $table->string('foto_bukti')->nullable();
            $table->text('catatan')->nullable();
            $table->enum('status', ['draft', 'selesai'])->default('selesai');
            $table->timestamps();

            $table->unique(['kelas_id', 'tanggal']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('transaksi_penilaian');
    }
};
