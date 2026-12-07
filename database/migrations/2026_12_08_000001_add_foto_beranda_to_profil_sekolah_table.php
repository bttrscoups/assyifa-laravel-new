<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Foto halaman beranda (4 foto slider + 2 foto bagian profil) dikelola dari menu Profil Sekolah.
return new class extends Migration
{
    private array $kolom = ['foto_slide_1', 'foto_slide_2', 'foto_slide_3', 'foto_slide_4', 'foto_profil_1', 'foto_profil_2'];

    public function up(): void
    {
        Schema::table('profil_sekolah', function (Blueprint $table) {
            foreach ($this->kolom as $kolom) {
                $table->string($kolom)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('profil_sekolah', function (Blueprint $table) {
            $table->dropColumn($this->kolom);
        });
    }
};
