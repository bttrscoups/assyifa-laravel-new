<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Email admin bawaan (admin@assyifa.test) tidak bisa menerima email, jadi diganti ke email asli sekolah
// agar link lupa password sampai. Password tidak berubah. Bila email admin sudah pernah diganti, tidak ada yang diubah.
return new class extends Migration
{
    private const LAMA = 'admin@assyifa.test';

    private const BARU = 'paud.assyifa.kramatjati01@gmail.com';

    public function up(): void
    {
        if (DB::table('users')->where('email', self::BARU)->exists()) {
            return;
        }

        DB::table('users')->where('email', self::LAMA)->where('role', 'admin')->update(['email' => self::BARU]);
    }

    public function down(): void
    {
        DB::table('users')->where('email', self::BARU)->where('role', 'admin')->update(['email' => self::LAMA]);
    }
};
