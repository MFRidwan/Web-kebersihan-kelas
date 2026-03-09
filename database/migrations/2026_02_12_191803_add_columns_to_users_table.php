<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'penilai', 'guru'])->default('guru');
            $table->string('nip')->nullable()->unique();
            $table->string('foto_profile')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nip', 'foto_profile', 'is_active', 'kelas_id']);
        });
    }
};
