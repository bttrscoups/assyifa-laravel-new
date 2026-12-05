<?php

namespace App\Http\Controllers\Admin;

use App\Models\ProgramSekolah;
use App\Models\TenagaPengajar;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Use case: Mengelola Halaman Program Sekolah (program + metode pembelajaran + tenaga pengajar), include Login
class ProgramController extends CrudController
{
    protected function modelClass(): string
    {
        return ProgramSekolah::class;
    }

    protected function indexRoute(): string
    {
        return 'admin.program.index';
    }

    protected function namaData(): string
    {
        return 'Data program sekolah';
    }

    protected function rules(): array
    {
        return [
            'nama_program' => ['required', 'string', 'max:100'],
            'usia' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string'],
            'metode_pembelajaran' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ];
    }

    protected function messages(): array
    {
        return [
            'nama_program.required' => 'Nama program wajib diisi.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }

    public function index(Request $request): View
    {
        // Admin memilih dulu data yang dikelola: program atau pengajar
        $tipe = $request->query('data', old('_tipe', 'program'));
        $tipe = in_array($tipe, ['program', 'pengajar'], true) ? $tipe : 'program';

        $editProgram = $tipe === 'program' && $request->filled('ubah') ? ProgramSekolah::find($request->ubah) : null;
        $editPengajar = $tipe === 'pengajar' && $request->filled('ubah') ? TenagaPengajar::find($request->ubah) : null;

        return view('admin.program.index', [
            'program' => ProgramSekolah::orderBy('id_program')->get(),
            'pengajar' => TenagaPengajar::orderBy('kelompok', 'desc')->orderBy('id_pengajar')->get(),
            'tipe' => $tipe,
            'editProgram' => $editProgram,
            'editPengajar' => $editPengajar,
        ]);
    }
}
