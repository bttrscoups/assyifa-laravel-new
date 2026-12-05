<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel 3.4 program_sekolah dan Tabel 3.5 tenaga_pengajar
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_sekolah', function (Blueprint $table) {
            $table->id('id_program');
            $table->foreignId('id_admin')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_program', 100);
            $table->text('deskripsi')->nullable();
            $table->text('metode_pembelajaran')->nullable();
            $table->string('foto')->nullable();
            $table->dateTime('tanggal_diperbarui')->nullable();
        });

        Schema::create('tenaga_pengajar', function (Blueprint $table) {
            $table->id('id_pengajar');
            $table->foreignId('id_admin')->nullable()->constrained('users')->nullOnDelete();
            $table->string('kelompok', 20); // Pre-kindy atau Kindy
            $table->string('nama_pengajar', 100);
            $table->string('jabatan', 50);  // guru kelas atau guru pendamping
            $table->string('foto')->nullable();
            $table->dateTime('tanggal_diperbarui')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenaga_pengajar');
        Schema::dropIfExists('program_sekolah');
    }
};
