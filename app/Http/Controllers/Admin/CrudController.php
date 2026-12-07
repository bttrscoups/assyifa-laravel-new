<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// Dasar pengelolaan konten admin: tambah, ubah, hapus (use case "Mengelola Halaman ...").
// Semua route di sini sudah dilindungi middleware auth + admin (include Login).
// Aturan foto: diunggah saat tambah data, dan hanya bisa diganti (tidak dihapus) saat ubah data.
abstract class CrudController extends Controller
{
    /** @return class-string<Model> */
    abstract protected function modelClass(): string;

    abstract protected function rules(): array;

    abstract protected function indexRoute(): string;

    abstract protected function namaData(): string;

    protected function messages(): array
    {
        return [];
    }

    protected function fotoKolom(): string
    {
        return 'foto';
    }

    /** Kolom foto tambahan selain foto utama (boleh dikosongkan kembali lewat centang "hapus_foto[]"). */
    protected function fotoTambahan(): array
    {
        return [];
    }

    /** Simpan / ganti / hapus foto tambahan, lalu kembalikan data yang siap disimpan. */
    protected function prosesFotoTambahan(Request $request, array $data, ?Model $item = null): array
    {
        $hapus = (array) $request->input('hapus_foto', []);

        foreach ($this->fotoTambahan() as $kolom) {
            if ($request->hasFile($kolom)) {
                if ($item?->{$kolom}) {
                    Storage::disk('public')->delete($item->{$kolom});
                }
                $data[$kolom] = $request->file($kolom)->store($this->folderFoto(), 'public');
            } elseif ($item && in_array($kolom, $hapus, true)) {
                if ($item->{$kolom}) {
                    Storage::disk('public')->delete($item->{$kolom});
                }
                $data[$kolom] = null;
            } else {
                unset($data[$kolom]);
            }
        }

        return $data;
    }

    protected function folderFoto(): string
    {
        return (new ($this->modelClass()))->getTable();
    }

    protected function indexUrl(array $query = []): string
    {
        return route($this->indexRoute(), $query);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['id_admin'] = $request->user()->id;

        if ($request->hasFile($this->fotoKolom())) {
            $data[$this->fotoKolom()] = $request->file($this->fotoKolom())->store($this->folderFoto(), 'public');
        }

        $data = $this->prosesFotoTambahan($request, $data);
        $this->modelClass()::create($data);

        return redirect($this->indexUrl())->with('success', $this->namaData().' berhasil ditambahkan.');
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $item = $this->modelClass()::findOrFail($id);
        $data = $request->validate($this->rules(), $this->messages());
        $data['id_admin'] = $request->user()->id;
        $kolom = $this->fotoKolom();

        if ($request->hasFile($kolom)) {
            if ($item->{$kolom}) {
                Storage::disk('public')->delete($item->{$kolom});
            }
            $data[$kolom] = $request->file($kolom)->store($this->folderFoto(), 'public');
        } else {
            unset($data[$kolom]); // foto lama tetap dipakai bila tidak diganti
        }

        $data = $this->prosesFotoTambahan($request, $data, $item);
        $item->update($data);

        return redirect($this->indexUrl())->with('success', $this->namaData().' berhasil diperbarui.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $item = $this->modelClass()::findOrFail($id);
        $kolom = $this->fotoKolom();

        foreach ([$kolom, ...$this->fotoTambahan()] as $k) {
            if ($item->{$k} && ! str_starts_with($item->{$k}, 'assets/')) {
                Storage::disk('public')->delete($item->{$k});
            }
        }

        $item->delete();

        return redirect($this->indexUrl())->with('success', $this->namaData().' berhasil dihapus.');
    }
}
