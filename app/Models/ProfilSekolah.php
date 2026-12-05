<?php

namespace App\Models;

class ProfilSekolah extends AdminModel
{
    protected $table = 'profil_sekolah';

    protected $primaryKey = 'id_profil';

    protected string $fotoKolom = 'foto_kepala_sekolah';

    /** Profil yang tampil di website: data yang terakhir diperbarui admin. */
    public static function aktif(): ?self
    {
        return static::query()
            ->orderByDesc('tanggal_diperbarui')
            ->orderByDesc('id_profil')
            ->first();
    }

    /** Pecah teks bebas menjadi paragraf (satu baris = satu paragraf). */
    public static function paragraf(?string $teks): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\R+/', (string) $teks)),
            fn ($baris) => $baris !== ''
        ));
    }

    /** Sejarah: tiap baris "Tahun | isi" menjadi judul + isi; baris tanpa "|" hanya berisi teks. */
    public static function linimasa(?string $teks): array
    {
        return array_map(function (string $baris) {
            if (preg_match('/^(.{1,30}?)\s*\|\s*(.+)$/u', $baris, $m)) {
                return ['judul' => $m[1], 'isi' => $m[2]];
            }

            return ['judul' => null, 'isi' => $baris];
        }, static::paragraf($teks));
    }

    /** Pecah teks menjadi butir daftar; penomoran/tanda "-" di awal baris dibuang agar tidak dobel. */
    public static function daftar(?string $teks): array
    {
        return array_values(array_filter(
            array_map(
                fn ($baris) => trim(preg_replace('/^\s*(\d+[.)]|[-*•])\s+/u', '', $baris)),
                static::paragraf($teks)
            ),
            fn ($baris) => $baris !== ''
        ));
    }
}
