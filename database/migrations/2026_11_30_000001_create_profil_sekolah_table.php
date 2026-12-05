<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel 3.2 Spesifikasi Tabel profil_sekolah
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_sekolah', function (Blueprint $table) {
            $table->id('id_profil');
            $table->foreignId('id_admin')->nullable()->constrained('users')->nullOnDelete();
            $table->text('sambutan_kepala_sekolah')->nullable();
            $table->string('nama_kepala_sekolah', 100);
            $table->string('foto_kepala_sekolah')->nullable();
            $table->text('sejarah')->nullable();
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->dateTime('tanggal_diperbarui')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_sekolah');
    }
};
