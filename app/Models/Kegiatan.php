<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['id_admin', 'judul', 'deskripsi', 'tanggal', 'lokasi', 'foto'])]
class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    public function fotoUrl(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }

    public function tanggalIndo(): string
    {
        return $this->tanggal->locale('id')->translatedFormat('d F Y');
    }

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }
}
