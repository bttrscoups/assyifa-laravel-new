<?php

namespace App\Support;

use App\Models\ProfilSekolah;

// Daftar halaman publik per kelompok menu. Dipakai bersama oleh navbar, footer, dan tab di halaman dalam,
// jadi menambah halaman cukup di sini (dan di routes/web.php).
class MenuSitus
{
    /** @return array<string, string> nama route => label */
    public static function profil(): array
    {
        $menu = ['profil' => 'Tentang Kami'];

        // Halaman sambutan baru muncul di menu setelah admin mengisi sambutan kepala sekolah
        if (ProfilSekolah::aktif()?->adaSambutan()) {
            $menu['profil.sambutan'] = 'Sambutan Kepala Sekolah';
        }

        $menu += [
            'profil.kenapa' => 'Kenapa As-Syifa',
            'profil.sejarah' => 'Sejarah',
            'profil.visimisi' => 'Visi & Misi',
            'profil.guru' => 'Guru',
        ];

        // Testimoni muncul di menu setelah diisi di config/sekolah.php
        if (config('sekolah.testimoni')) {
            $menu['profil.testimoni'] = 'Testimoni';
        }

        return $menu;
    }

    /** @return array<string, string> nama route => label */
    public static function program(): array
    {
        return [
            'program.kelas' => 'Kelas',
            'program.metode' => 'Metode Pembelajaran',
            'program.eskul' => 'Ekstrakurikuler',
        ];
    }
}
