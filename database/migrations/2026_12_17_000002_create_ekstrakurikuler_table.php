<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Ekstrakurikuler sebelumnya ditulis di config/sekolah.php; sekarang disimpan di database agar bisa diubah admin.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ekstrakurikuler', function (Blueprint $table) {
            $table->id('id_eskul');
            $table->foreignId('id_admin')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_eskul', 100);
            $table->text('deskripsi')->nullable();
            $table->string('jadwal', 100)->nullable();
            $table->string('ikon', 20)->default('bintang');
            $table->string('foto')->nullable();
            $table->dateTime('tanggal_diperbarui')->nullable();
        });

        // Pindahkan data lama supaya halaman Ekstrakurikuler tidak kosong
        foreach (config('sekolah.eskul', []) as $e) {
            DB::table('ekstrakurikuler')->insert([
                'nama_eskul' => $e['nama'],
                'deskripsi' => $e['isi'] ?? null,
                'jadwal' => ($e['jadwal'] ?? '') ?: null,
                'ikon' => ($e['ikon'] ?? '') ?: 'bintang',
                'foto' => filled($e['foto'] ?? null) ? 'assets/'.$e['foto'] : null,
                'tanggal_diperbarui' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ekstrakurikuler');
    }
};
