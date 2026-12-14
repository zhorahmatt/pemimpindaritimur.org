<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

/**
 * User management, for the Administrator role only (routes use "access:users").
 * A user's own name, email and password are edited in AccountController.
 */
class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $roleId = Role::whereKey($request->query('role'))->value('id');

        $users = User::query()
            ->with('role:id,name,is_system')
            ->when($search !== '', fn ($query) => $query->where(fn ($inner) => $inner
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->when($roleId, fn ($query) => $query->where('role_id', $roleId))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (User $user) => [
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'role'       => $user->role?->only(['id', 'name', 'is_system']),
                'created_at' => $user->created_at?->toIso8601String(),
                'is_self'    => $user->is($request->user()),
            ]);

        return inertia('Admin/User/Index', [
            'users'   => $users,
            'roles'   => Role::withCount('users')->orderByDesc('is_system')->orderBy('name')->get()
                ->map(fn (Role $role) => $role->only(['id', 'name', 'description', 'is_system', 'users_count'])),
            'total'   => User::count(),
            'filters' => ['q' => $search, 'role' => $roleId],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $user = new User([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
        ]);
        // Set outside mass assignment on purpose: a role is never taken from a generic payload.
        $user->role_id = $data['role_id'];
        $user->email_verified_at = now();
        $user->save();

        return redirect()->route('admin.user.index');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);
        $roleChanges = (int) $data['role_id'] !== (int) $user->role_id;

        if ($roleChanges && $user->is($request->user())) {
            throw ValidationException::withMessages(['role_id' => 'Anda tidak bisa mengubah peran Anda sendiri.']);
        }

        if ($roleChanges && $this->isLastAdministrator($user)) {
            throw ValidationException::withMessages(['role_id' => 'Harus ada minimal satu Administrator.']);
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role_id = $data['role_id'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return redirect()->route('admin.user.index');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            throw ValidationException::withMessages(['user' => 'Anda tidak bisa menghapus akun Anda sendiri.']);
        }

        if ($this->isLastAdministrator($user)) {
            throw ValidationException::withMessages(['user' => 'Harus ada minimal satu Administrator.']);
        }

        $user->delete();

        return redirect()->route('admin.user.index');
    }

    /**
     * Validate the add / edit form. The password is required for a new user and
     * optional (a reset) for an existing one.
     *
     * @return array{name: string, email: string, role_id: int|string, password?: string|null}
     */
    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'role_id'  => ['required', Rule::exists('roles', 'id')],
            'password' => [$user ? 'nullable' : 'required', 'string', Password::min(8)],
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'email.required'    => 'Alamat email wajib diisi.',
            'email.email'       => 'Alamat email tidak valid.',
            'email.unique'      => 'Alamat email sudah dipakai pengguna lain.',
            'role_id.required'  => 'Peran wajib dipilih.',
            'role_id.exists'    => 'Peran tidak ditemukan.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min'      => 'Kata sandi minimal 8 karakter.',
        ]);
    }

    /** True when this user is the only one left with the Administrator role. */
    private function isLastAdministrator(User $user): bool
    {
        return $user->isAdministrator()
            && User::where('role_id', $user->role_id)->count() === 1;
    }
}
