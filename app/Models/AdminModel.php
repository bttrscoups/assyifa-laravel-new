<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Dasar untuk tabel konten yang dikelola admin (sesuai spesifikasi di laporan KP):
// kolom tanggal_diperbarui dipakai sebagai penanda waktu data terakhir diubah.
abstract class AdminModel extends Model
{
    const CREATED_AT = null;

    const UPDATED_AT = 'tanggal_diperbarui';

    protected $guarded = [];

    protected string $fotoKolom = 'foto';

    public function fotoUrl(): ?string
    {
        $file = $this->{$this->fotoKolom};

        if (! $file) {
            return null;
        }

        // Foto bawaan website disimpan sebagai public/assets/..., unggahan admin di storage.
        return str_starts_with($file, 'assets/') ? asset($file) : asset('storage/'.$file);
    }

    public function diperbaruiIndo(): string
    {
        return $this->tanggal_diperbarui
            ? $this->tanggal_diperbarui->locale('id')->translatedFormat('d M Y H:i')
            : '-';
    }

    protected function casts(): array
    {
        return ['tanggal_diperbarui' => 'datetime'];
    }
}
