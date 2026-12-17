<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

// Use case: Mengelola Akun Admin — admin mengubah nama, email, dan password miliknya sendiri.
// Form-nya popup layar penuh di layout admin (admin/partials/akun.blade.php).
// Setiap perubahan wajib memasukkan password saat ini agar akun tidak bisa diubah orang lain.
class AkunController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Kantong error 'akun' dan awalan akun_ dipisah supaya tidak tercampur dengan form lain di halaman yang sama
        $data = $request->validateWithBag('akun', [
            'akun_nama' => ['required', 'string', 'max:100'],
            'akun_email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['required', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ], [
            'akun_nama.required' => 'Nama wajib diisi.',
            'akun_email.required' => 'Email wajib diisi.',
            'akun_email.email' => 'Format email tidak valid.',
            'akun_email.unique' => 'Email ini sudah dipakai akun lain.',
            'current_password.required' => 'Masukkan password saat ini untuk menyimpan perubahan.',
            'current_password.current_password' => 'Password saat ini salah.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $user->name = $data['akun_nama'];
        $user->email = $data['akun_email'];

        $gantiPassword = filled($data['password'] ?? null);
        if ($gantiPassword) {
            $user->password = $data['password'];
            // Login "Ingat saya" di perangkat lain otomatis tidak berlaku lagi
            $user->remember_token = Str::random(60);
        }

        $user->save();

        return back()
            ->with('success', $gantiPassword ? 'Akun dan password berhasil diperbarui.' : 'Data akun berhasil diperbarui.');
    }
}
