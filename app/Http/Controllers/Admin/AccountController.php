<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

/**
 * "Akun saya": the signed-in user's own name, email and password.
 * The role is shown but can only be changed by an Administrator (UserController).
 */
class AccountController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        return inertia('Admin/Account/Index', [
            'user' => $user->only(['id', 'name', 'email']),
            'role' => $user->role?->only(['name', 'description']),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'email'            => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'current_password' => ['nullable', 'required_with:password', 'string'],
            'password'         => ['nullable', 'string', 'confirmed', Password::min(8)],
        ], [
            'name.required'                  => 'Nama wajib diisi.',
            'email.required'                 => 'Alamat email wajib diisi.',
            'email.email'                    => 'Alamat email tidak valid.',
            'email.unique'                   => 'Alamat email sudah dipakai pengguna lain.',
            'current_password.required_with' => 'Kata sandi lama wajib diisi jika ingin mengganti kata sandi baru.',
            'password.confirmed'             => 'Konfirmasi kata sandi tidak cocok.',
            'password.min'                   => 'Kata sandi minimal 8 karakter.',
        ]);

        if (! empty($data['password']) && ! Hash::check($data['current_password'], $user->password)) {
            throw ValidationException::withMessages(['current_password' => 'Kata sandi lama tidak sesuai.']);
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return redirect()->route('admin.account.edit');
    }
}
