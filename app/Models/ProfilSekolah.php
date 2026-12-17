<?php

namespace App\Models;

class ProfilSekolah extends AdminModel
{
    protected $table = 'profil_sekolah';

    protected $primaryKey = 'id_profil';

    protected string $fotoKolom = 'foto_kepala_sekolah';

    /** Foto slider di bagian paling atas beranda (kolom => keterangan). */
    public const FOTO_SLIDER = [
        'foto_slide_1' => 'Slide 1 – Selamat datang',
        'foto_slide_2' => 'Slide 2 – Guru yang peduli',
        'foto_slide_3' => 'Slide 3 – Bermain sambil belajar',
        'foto_slide_4' => 'Slide 4 – Hadir di Kramat Jati',
    ];

    /** Dua foto di samping teks bagian "Profil Sekolah" di beranda. */
    public const FOTO_PROFIL = [
        'foto_profil_1' => 'Foto 1 (atas)',
        'foto_profil_2' => 'Foto 2 (bawah)',
    ];

    /** Semua foto beranda yang dikelola dari menu Profil Sekolah. */
    public const FOTO_BERANDA = self::FOTO_SLIDER + self::FOTO_PROFIL;

    public function fotoBerandaUrl(string $kolom): ?string
    {
        $file = $this->{$kolom};

        if (! $file) {
            return null;
        }

        return str_starts_with($file, 'assets/') ? asset($file) : asset('storage/'.$file);
    }

    /** Profil yang tampil di website: data yang terakhir diperbarui admin. */
    public static function aktif(): ?self
    {
        return static::query()
            ->orderByDesc('tanggal_diperbarui')
            ->orderByDesc('id_profil')
            ->first();
    }

    /** Halaman Sambutan Kepala Sekolah hanya dibuka bila teks atau fotonya sudah diisi admin. */
    public function adaSambutan(): bool
    {
        return filled($this->sambutan_kepala_sekolah) || $this->fotoUrl() !== null;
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
