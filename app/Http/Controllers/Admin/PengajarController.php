<?php

namespace App\Http\Controllers\Admin;

use App\Models\TenagaPengajar;
use Illuminate\Validation\Rule;

// Data tenaga pengajar dikelola lewat menu Program Sekolah (store/update/destroy; tampilannya di ProgramController)
class PengajarController extends CrudController
{
    protected function modelClass(): string
    {
        return TenagaPengajar::class;
    }

    protected function indexRoute(): string
    {
        return 'admin.program.index';
    }

    protected function indexUrl(array $query = []): string
    {
        return route('admin.program.index', $query);
    }

    protected function namaData(): string
    {
        return 'Data tenaga pengajar';
    }

    protected function folderFoto(): string
    {
        return 'pengajar';
    }

    protected function rules(): array
    {
        return [
            'kelompok' => ['required', Rule::in(['Pre-kindy', 'Kindy'])],
            'nama_pengajar' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', Rule::in(['Guru kelas', 'Guru pendamping', 'Guru Mata Pelajaran'])],
            'foto' => ['nullable', 'image', 'max:2048'],
        ];
    }

    protected function messages(): array
    {
        return [
            'kelompok.required' => 'Kelompok wajib dipilih.',
            'kelompok.in' => 'Kelompok harus Pre-kindy atau Kindy.',
            'nama_pengajar.required' => 'Nama pengajar wajib diisi.',
            'jabatan.required' => 'Jabatan wajib dipilih.',
            'jabatan.in' => 'Jabatan yang dipilih tidak valid.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
