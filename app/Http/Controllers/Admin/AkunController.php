<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

// Use case: Mengelola Akun Admin — admin mengubah nama, email, dan password miliknya sendiri.
// Setiap perubahan wajib memasukkan password saat ini agar akun tidak bisa diubah orang lain.
class AkunController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.akun.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'password_lama' => ['required', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'password_lama.required' => 'Masukkan password saat ini untuk menyimpan perubahan.',
            'password_lama.current_password' => 'Password saat ini salah.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

        $gantiPassword = filled($data['password'] ?? null);
        if ($gantiPassword) {
            $user->password = $data['password'];
            // Login "Ingat saya" di perangkat lain otomatis tidak berlaku lagi
            $user->remember_token = Str::random(60);
        }

        $user->save();

        return redirect()->route('admin.akun.edit')
            ->with('success', $gantiPassword ? 'Akun dan password berhasil diperbarui.' : 'Data akun berhasil diperbarui.');
    }
}
