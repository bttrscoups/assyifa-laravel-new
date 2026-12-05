<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Tabel 3.7 Spesifikasi Tabel kontak_lokasi
// Data kontak hanya bisa diubah (tidak ditambah / dihapus), jadi satu baris awal dibuat di sini.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kontak_lokasi', function (Blueprint $table) {
            $table->id('id_kontak');
            $table->foreignId('id_admin')->nullable()->constrained('users')->nullOnDelete();
            $table->string('jam_operasional', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->string('nomor_whatsapp', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('instagram', 100)->nullable();
            $table->text('tautan_peta')->nullable();
            $table->dateTime('tanggal_diperbarui')->nullable();
        });

        DB::table('kontak_lokasi')->insert([
            'jam_operasional' => null,
            'alamat' => 'Jl. Raya Bogor KM 20 No 38 RT.017/011, Kel./Kec. Kramatjati, Jakarta Timur 13510',
            'nomor_whatsapp' => null,
            'email' => 'paud.assyifa.kramatjati@gmail.com',
            'instagram' => '@paud_assyifa.kramat',
            'tautan_peta' => 'https://maps.google.com/maps?q=Jl.+Raya+Bogor+KM+20+No+38+Kramat+Jati+Jakarta+Timur',
            'tanggal_diperbarui' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('kontak_lokasi');
    }
};
