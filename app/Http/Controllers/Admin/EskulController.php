<?php

namespace App\Http\Controllers\Admin;

use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

// Use case: Mengelola Halaman Ekstrakurikuler (include Login)
class EskulController extends CrudController
{
    protected function modelClass(): string
    {
        return Ekstrakurikuler::class;
    }

    protected function indexRoute(): string
    {
        return 'admin.eskul.index';
    }

    protected function namaData(): string
    {
        return 'Data ekstrakurikuler';
    }

    protected function rules(): array
    {
        return [
            'nama_eskul' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'jadwal' => ['nullable', 'string', 'max:100'],
            'ikon' => ['required', Rule::in(array_keys(Ekstrakurikuler::IKON))],
            'foto' => ['nullable', 'image', 'max:2048'],
        ];
    }

    protected function messages(): array
    {
        return [
            'nama_eskul.required' => 'Nama ekstrakurikuler wajib diisi.',
            'jadwal.max' => 'Jadwal maksimal 100 karakter.',
            'ikon.required' => 'Ikon wajib dipilih.',
            'ikon.in' => 'Ikon tidak tersedia.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'foto.uploaded' => 'Foto gagal diunggah karena ukurannya melebihi batas server.',
        ];
    }

    public function index(Request $request): View
    {
        return view('admin.eskul.index', [
            'data' => Ekstrakurikuler::orderBy('id_eskul')->get(),
            'edit' => $request->filled('ubah') ? Ekstrakurikuler::find($request->ubah) : null,
        ]);
    }
}
