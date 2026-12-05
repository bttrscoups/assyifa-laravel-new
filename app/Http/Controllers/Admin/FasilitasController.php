<?php

namespace App\Http\Controllers\Admin;

use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Use case: Mengelola Halaman Fasilitas Sekolah (include Login)
class FasilitasController extends CrudController
{
    protected function modelClass(): string
    {
        return Fasilitas::class;
    }

    protected function indexRoute(): string
    {
        return 'admin.fasilitas.index';
    }

    protected function namaData(): string
    {
        return 'Data fasilitas';
    }

    protected function rules(): array
    {
        return [
            'nama_fasilitas' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ];
    }

    protected function messages(): array
    {
        return [
            'nama_fasilitas.required' => 'Nama fasilitas wajib diisi.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }

    public function index(Request $request): View
    {
        return view('admin.fasilitas.index', [
            'data' => Fasilitas::orderBy('id_fasilitas')->get(),
            'edit' => $request->filled('ubah') ? Fasilitas::find($request->ubah) : null,
        ]);
    }
}
