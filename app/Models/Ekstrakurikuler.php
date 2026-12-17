<?php

namespace App\Models;

class Ekstrakurikuler extends AdminModel
{
    /** Gambar yang tampil di kartu selama fotonya belum diunggah: kode => label di form admin. */
    public const IKON = [
        'bintang' => 'Bintang (umum)',
        'bahasa' => 'Bahasa',
        'sempoa' => 'Sempoa',
        'lukis' => 'Melukis',
    ];

    protected $table = 'ekstrakurikuler';

    protected $primaryKey = 'id_eskul';
}
