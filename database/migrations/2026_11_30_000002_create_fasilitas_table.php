<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel 3.3 Spesifikasi Tabel fasilitas
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id('id_fasilitas');
            $table->foreignId('id_admin')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_fasilitas', 100);
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->dateTime('tanggal_diperbarui')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fasilitas');
    }
};
