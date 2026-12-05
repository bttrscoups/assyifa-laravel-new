<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KontakLokasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Use case: Mengelola Halaman Kontak dan Lokasi (include Login)
// Data kontak hanya bisa diubah, tidak bisa ditambah atau dihapus, agar kontak & tombol WhatsApp selalu tersedia.
class KontakController extends Controller
{
    public function index(): View
    {
        $kontak = KontakLokasi::query()->first() ?? KontakLokasi::create([]);

        return view('admin.kontak.index', compact('kontak'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $kontak = KontakLokasi::findOrFail($id);

        $data = $request->validate([
            'jam_operasional' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'telepon' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'nomor_whatsapp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'email' => ['nullable', 'email', 'max:100'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'tautan_peta' => ['nullable', 'string', 'max:2000'],
        ], [
            'nomor_whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka (contoh: 628123456789).',
            'nomor_whatsapp.max' => 'Nomor WhatsApp maksimal 20 karakter.',
            'telepon.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, tanda + - ( ).',
            'email.email' => 'Format email tidak valid.',
        ]);

        $data['id_admin'] = $request->user()->id;
        $kontak->update($data);

        return redirect()->route('admin.kontak.index')->with('success', 'Data kontak dan lokasi berhasil diperbarui.');
    }
}
