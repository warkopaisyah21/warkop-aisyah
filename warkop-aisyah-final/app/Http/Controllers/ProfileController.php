<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('admin.profile', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => [Rule::requiredIf($request->input('email') !== $user->email || $request->filled('password')), 'current_password'],
            'password' => ['nullable', Password::min(12)->mixedCase()->numbers()->symbols(), 'confirmed'],
        ], [
            'email.unique' => 'Alamat email ini sudah digunakan akun lain.',
            'current_password.required' => 'Masukkan kata sandi saat ini untuk mengubah email atau kata sandi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak cocok.',
            'password.min' => 'Kata sandi baru harus berisi minimal 12 karakter.',
            'password.mixed' => 'Kata sandi baru harus memiliki huruf besar dan huruf kecil.',
            'password.numbers' => 'Kata sandi baru harus memiliki minimal satu angka.',
            'password.symbols' => 'Kata sandi baru harus memiliki minimal satu simbol.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sama.',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}