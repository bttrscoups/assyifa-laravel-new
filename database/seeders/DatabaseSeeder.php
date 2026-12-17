<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Sudah ada admin: jangan dibuat / diubah lagi, supaya password bawaan tidak pernah aktif kembali
        if (User::where('role', 'admin')->exists()) {
            return;
        }

        $admin = User::firstOrNew(['email' => 'paud.assyifa.kramatjati01@gmail.com']);

        $admin->forceFill([
            'name' => 'Admin As-Syifa',
            'password' => 'password', // otomatis di-hash oleh cast 'hashed'
            'role' => 'admin',
        ])->save();
    }
}
