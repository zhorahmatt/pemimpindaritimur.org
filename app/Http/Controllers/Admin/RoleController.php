<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Support\AdminAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Roles and the admin pages each one may open, for the Administrator role only
 * (routes use "access:users"). The built-in Administrator role is read-only.
 */
class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::query()
            ->withCount('users')
            ->orderByDesc('is_system')
            ->orderBy('name')
            ->get()
            ->map(fn (Role $role) => [
                'id'          => $role->id,
                'name'        => $role->name,
                'description' => $role->description,
                'permissions' => $role->is_system ? AdminAccess::keys() : array_values($role->permissions ?? []),
                'is_system'   => $role->is_system,
                'users_count' => $role->users_count,
            ]);

        return inertia('Admin/Roles/Index', [
            'roles'  => $roles,
            // [{ label, pages: [{ key, label, description }] }]
            'groups' => AdminAccess::GROUPS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Role::create($this->validated($request));

        return redirect()->route('admin.roles.index');
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $this->ensureEditable($role);

        $role->update($this->validated($request, $role));

        return redirect()->route('admin.roles.index');
    }

    public function destroy(Role $role): RedirectResponse
    {
        $this->ensureEditable($role);

        $users = $role->users()->count();
        if ($users > 0) {
            throw ValidationException::withMessages([
                'role' => "Peran ini masih dipakai {$users} pengguna. Pindahkan dulu ke peran lain.",
            ]);
        }

        $role->delete();

        return redirect()->route('admin.roles.index');
    }

    /**
     * @return array{name: string, description: string|null, permissions: list<string>}
     */
    private function validated(Request $request, ?Role $role = null): array
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:60', Rule::unique('roles', 'name')->ignore($role)],
            'description'   => ['nullable', 'string', 'max:255'],
            'permissions'   => ['required', 'array', 'min:1'],
            'permissions.*' => ['string', Rule::in(AdminAccess::keys())],
        ], [
            'name.required'        => 'Nama peran wajib diisi.',
            'name.max'             => 'Nama peran maksimal 60 karakter.',
            'name.unique'          => 'Nama peran sudah dipakai.',
            'description.max'      => 'Keterangan maksimal 255 karakter.',
            'permissions.required' => 'Pilih minimal satu halaman.',
            'permissions.min'      => 'Pilih minimal satu halaman.',
            'permissions.*.in'     => 'Ada halaman yang tidak dikenal.',
        ]);

        return [
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'permissions' => array_values(array_unique($data['permissions'])),
        ];
    }

    private function ensureEditable(Role $role): void
    {
        if ($role->is_system) {
            throw ValidationException::withMessages(['role' => 'Peran Administrator tidak bisa diubah atau dihapus.']);
        }
    }
}
