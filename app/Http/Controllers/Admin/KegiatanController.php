<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Use case: Mengelola Halaman Galeri Kegiatan (include Login -> dilindungi middleware auth + admin)
// Foto diunggah saat tambah data dan hanya bisa diganti lewat ubah. Tampil otomatis di halaman Galeri website.
class KegiatanController extends CrudController
{
    protected function modelClass(): string
    {
        return Kegiatan::class;
    }

    protected function indexRoute(): string
    {
        return 'admin.kegiatan.index';
    }

    protected function namaData(): string
    {
        return 'Kegiatan';
    }

    protected function folderFoto(): string
    {
        return 'kegiatan';
    }

    protected function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'tanggal' => ['required', 'date'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ];
    }

    protected function messages(): array
    {
        return [
            'judul.required' => 'Nama kegiatan wajib diisi.',
            'tanggal.required' => 'Tanggal kegiatan wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }

    public function index(Request $request): View
    {
        $kegiatan = Kegiatan::query()
            ->when($request->filled('q'), fn ($q) => $q->where('judul', 'like', '%'.$request->q.'%'))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kegiatan.index', [
            'kegiatan' => $kegiatan,
            'edit' => $request->filled('ubah') ? Kegiatan::find($request->ubah) : null,
        ]);
    }
}
