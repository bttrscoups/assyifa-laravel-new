<?php

namespace App\Models;

class KontakLokasi extends AdminModel
{
    protected $table = 'kontak_lokasi';

    protected $primaryKey = 'id_kontak';

    /** Nomor WhatsApp dalam format internasional (62...), atau null bila belum diisi. */
    public function waNumber(): ?string
    {
        $angka = preg_replace('/\D+/', '', (string) $this->nomor_whatsapp);

        if ($angka === '') {
            return null;
        }

        if (str_starts_with($angka, '0')) {
            return '62'.substr($angka, 1);
        }

        return str_starts_with($angka, '8') ? '62'.$angka : $angka;
    }

    public function waUrl(?string $pesan = null): ?string
    {
        $nomor = $this->waNumber();

        if (! $nomor) {
            return null;
        }

        return 'https://wa.me/'.$nomor.($pesan ? '?text='.rawurlencode($pesan) : '');
    }

    /** Nomor telepon untuk tautan tel: (format internasional, +62...), atau null bila kosong. */
    public function teleponUrl(): ?string
    {
        $angka = preg_replace('/\D+/', '', (string) $this->telepon);

        if ($angka === '') {
            return null;
        }

        return 'tel:+'.(str_starts_with($angka, '0') ? '62'.substr($angka, 1) : $angka);
    }

    /** Username Instagram tanpa "@" (admin boleh mengisi @username atau tautan lengkap). */
    public function instagramHandle(): ?string
    {
        $isi = trim((string) $this->instagram);

        if ($isi === '') {
            return null;
        }

        if (preg_match('~instagram\.com/([^/?#\s]+)~i', $isi, $m)) {
            $isi = $m[1];
        }

        return ltrim($isi, '@') ?: null;
    }

    public function instagramUrl(): ?string
    {
        $handle = $this->instagramHandle();

        return $handle ? 'https://www.instagram.com/'.$handle.'/' : null;
    }

    /**
     * URL untuk <iframe> peta. Menerima tautan embed, tautan maps.google.com/maps?q=...,
     * atau kode <iframe> hasil "Bagikan > Sematkan peta" dari Google Maps.
     * Tautan lain (misalnya link pendek) tidak bisa disematkan, jadi dipakai pencarian dari alamat.
     */
    public function petaEmbedUrl(): string
    {
        $cadangan = 'https://maps.google.com/maps?q='
            .urlencode($this->alamat ?: 'PAUD AS-SYIFA Kramat Jati Jakarta Timur').'&output=embed';

        $tautan = trim((string) $this->tautan_peta);

        if (preg_match('~src=["\']([^"\']+)["\']~i', $tautan, $m)) {
            $tautan = html_entity_decode($m[1]);
        }

        if (! preg_match('~^https://~i', $tautan)) {
            return $cadangan;
        }

        if (preg_match('~^https://(www|maps)\.google\.[a-z.]+/maps/embed|output=embed~i', $tautan)) {
            return $tautan;
        }

        if (preg_match('~^https://maps\.google\.[a-z.]+/maps\?~i', $tautan)) {
            return $tautan.'&output=embed';
        }

        return $cadangan;
    }
}
