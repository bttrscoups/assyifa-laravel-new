<?php

namespace App\Http\Controllers\Admin;

use App\Models\ProfilSekolah;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Use case: Mengelola Halaman Profil Sekolah (include Login)
class ProfilController extends CrudController
{
    protected function modelClass(): string
    {
        return ProfilSekolah::class;
    }

    protected function indexRoute(): string
    {
        return 'admin.profil.index';
    }

    protected function namaData(): string
    {
        return 'Data profil sekolah';
    }

    protected function fotoKolom(): string
    {
        return 'foto_kepala_sekolah';
    }

    protected function folderFoto(): string
    {
        return 'profil';
    }

    protected function fotoTambahan(): array
    {
        return array_keys(ProfilSekolah::FOTO_BERANDA);
    }

    protected function rules(): array
    {
        return [
            'nama_kepala_sekolah' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'sambutan_kepala_sekolah' => ['nullable', 'string'],
            'sejarah' => ['nullable', 'string'],
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'string'],
            'tujuan' => ['nullable', 'string'],
            'foto_kepala_sekolah' => ['nullable', 'image', 'max:2048'],
            ...array_fill_keys(array_keys(ProfilSekolah::FOTO_BERANDA), ['nullable', 'image', 'max:4096']),
        ];
    }

    protected function messages(): array
    {
        return [
            'nama_kepala_sekolah.required' => 'Nama kepala sekolah wajib diisi.',
            'foto_kepala_sekolah.image' => 'File harus berupa gambar.',
            'foto_kepala_sekolah.max' => 'Ukuran foto maksimal 2 MB.',
            ...collect(ProfilSekolah::FOTO_BERANDA)->flatMap(fn ($label, $kolom) => [
                "$kolom.image" => 'File harus berupa gambar.',
                "$kolom.max" => 'Ukuran foto beranda maksimal 4 MB.',
            ])->all(),
        ];
    }

    public function index(Request $request): View
    {
        return view('admin.profil.index', [
            'data' => ProfilSekolah::orderBy('id_profil')->get(),
            'edit' => $request->filled('ubah') ? ProfilSekolah::find($request->ubah) : null,
        ]);
    }
}
