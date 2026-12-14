<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * The Administrator's user and role screens, and the "Akun saya" page of every user.
 */
class AdminUserAndRoleManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->admin = User::factory()->administrator()->create();
    }

    private function editorRole(): Role
    {
        return Role::where('name', 'Editor')->firstOrFail();
    }

    // Users

    public function test_the_user_list_shows_users_with_their_role(): void
    {
        User::factory()->create(['name' => 'Budi Editor', 'role_id' => $this->editorRole()->id]);

        $this->actingAs($this->admin)->get('/admin/user?q=Budi')
            ->assertInertia(fn (Assert $inertia) => $inertia
                ->component('Admin/User/Index')
                ->where('total', 2)
                ->has('users.data', 1)
                ->where('users.data.0.name', 'Budi Editor')
                ->where('users.data.0.role.name', 'Editor')
                ->where('users.data.0.is_self', false)
                ->missing('users.data.0.password'));
    }

    public function test_an_administrator_can_add_a_user_with_a_role(): void
    {
        $this->actingAs($this->admin)->post('/admin/user', [
            'name'     => 'Siti Penulis',
            'email'    => 'siti@example.test',
            'role_id'  => $this->editorRole()->id,
            'password' => 'kata-sandi-awal',
        ])->assertRedirect('/admin/user')->assertSessionHasNoErrors();

        $user = User::where('email', 'siti@example.test')->firstOrFail();
        $this->assertSame('Editor', $user->role->name);
        $this->assertTrue(Hash::check('kata-sandi-awal', $user->password));
        $this->assertTrue($user->canAccess('blogs'));
        $this->assertFalse($user->canAccess('profile'));
    }

    public function test_adding_a_user_validates_the_form(): void
    {
        $this->actingAs($this->admin)->post('/admin/user', [
            'name'     => '',
            'email'    => $this->admin->email,
            'role_id'  => 9999,
            'password' => 'pendek',
        ])->assertSessionHasErrors([
            'name'     => 'Nama wajib diisi.',
            'email'    => 'Alamat email sudah dipakai pengguna lain.',
            'role_id'  => 'Peran tidak ditemukan.',
            'password' => 'Kata sandi minimal 8 karakter.',
        ]);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_an_administrator_can_change_a_users_role_and_reset_the_password(): void
    {
        $user = User::factory()->create(['role_id' => $this->editorRole()->id]);
        $oldPassword = $user->password;

        // Without a password the old one stays.
        $this->actingAs($this->admin)->put("/admin/user/{$user->id}", [
            'name' => 'Nama Baru', 'email' => $user->email, 'role_id' => Role::administrator()->id, 'password' => '',
        ])->assertRedirect('/admin/user')->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertTrue($user->isAdministrator());
        $this->assertSame($oldPassword, $user->password);

        $this->actingAs($this->admin)->put("/admin/user/{$user->id}", [
            'name' => 'Nama Baru', 'email' => $user->email, 'role_id' => $user->role_id, 'password' => 'sandi-baru-123',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('sandi-baru-123', $user->refresh()->password));
    }

    public function test_an_administrator_cannot_change_their_own_role(): void
    {
        User::factory()->administrator()->create();

        $this->actingAs($this->admin)->put("/admin/user/{$this->admin->id}", [
            'name' => $this->admin->name, 'email' => $this->admin->email, 'role_id' => $this->editorRole()->id, 'password' => '',
        ])->assertSessionHasErrors(['role_id' => 'Anda tidak bisa mengubah peran Anda sendiri.']);

        $this->assertTrue($this->admin->refresh()->isAdministrator());
    }

    public function test_an_administrator_cannot_delete_their_own_account(): void
    {
        $this->actingAs($this->admin)->delete("/admin/user/{$this->admin->id}")
            ->assertSessionHasErrors(['user' => 'Anda tidak bisa menghapus akun Anda sendiri.']);

        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_the_last_administrator_cannot_be_deleted_or_demoted(): void
    {
        // $this->admin is the only administrator; another administrator session is needed to try.
        $second = User::factory()->administrator()->create();
        $this->actingAs($second)->delete("/admin/user/{$this->admin->id}")->assertSessionHasNoErrors();

        // Now $second is the last one. The acting user must still be an administrator to reach
        // the route, so demoting or deleting the last one always means acting on oneself.
        $this->actingAs($second)->delete("/admin/user/{$second->id}")->assertSessionHasErrors('user');
        $this->actingAs($second)->put("/admin/user/{$second->id}", [
            'name' => $second->name, 'email' => $second->email, 'role_id' => $this->editorRole()->id, 'password' => '',
        ])->assertSessionHasErrors('role_id');

        $this->assertTrue($second->refresh()->isAdministrator());
    }

    public function test_an_administrator_can_delete_another_user(): void
    {
        $user = User::factory()->create(['role_id' => $this->editorRole()->id]);

        $this->actingAs($this->admin)->delete("/admin/user/{$user->id}")
            ->assertRedirect('/admin/user')->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    // Roles

    public function test_an_administrator_can_add_and_edit_a_role(): void
    {
        $this->actingAs($this->admin)->post('/admin/roles', [
            'name' => 'Penulis blog', 'description' => 'Hanya blog', 'permissions' => ['blogs'],
        ])->assertRedirect('/admin/roles')->assertSessionHasNoErrors();

        $role = Role::where('name', 'Penulis blog')->firstOrFail();
        $this->assertSame(['blogs'], $role->permissions);
        $this->assertFalse($role->is_system);

        $this->actingAs($this->admin)->put("/admin/roles/{$role->id}", [
            'name' => 'Penulis', 'description' => '', 'permissions' => ['blogs', 'galleries'],
        ])->assertSessionHasNoErrors();

        $role->refresh();
        $this->assertSame('Penulis', $role->name);
        $this->assertSame(['blogs', 'galleries'], $role->permissions);
    }

    public function test_a_role_needs_a_unique_name_and_known_pages(): void
    {
        $this->actingAs($this->admin)->post('/admin/roles', [
            'name' => 'Editor', 'permissions' => [],
        ])->assertSessionHasErrors(['name' => 'Nama peran sudah dipakai.', 'permissions' => 'Pilih minimal satu halaman.']);

        // "users" (user management) can never be put into a custom role.
        $this->actingAs($this->admin)->post('/admin/roles', [
            'name' => 'Licik', 'permissions' => ['blogs', 'users'],
        ])->assertSessionHasErrors('permissions.1');

        $this->assertDatabaseMissing('roles', ['name' => 'Licik']);
    }

    public function test_the_administrator_role_cannot_be_edited_or_deleted(): void
    {
        $role = Role::administrator();

        $this->actingAs($this->admin)->put("/admin/roles/{$role->id}", [
            'name' => 'Bukan admin', 'permissions' => ['blogs'],
        ])->assertSessionHasErrors('role');
        $this->actingAs($this->admin)->delete("/admin/roles/{$role->id}")->assertSessionHasErrors('role');

        $role->refresh();
        $this->assertSame('Administrator', $role->name);
        $this->assertTrue($role->is_system);
    }

    public function test_a_role_that_is_still_in_use_cannot_be_deleted(): void
    {
        $role = $this->editorRole();
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($this->admin)->delete("/admin/roles/{$role->id}")
            ->assertSessionHasErrors(['role' => 'Peran ini masih dipakai 1 pengguna. Pindahkan dulu ke peran lain.']);
        $this->assertDatabaseHas('roles', ['id' => $role->id]);

        $user->delete();
        $this->actingAs($this->admin)->delete("/admin/roles/{$role->id}")->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('roles', ['id' => $role->id]);
    }

    // Akun saya

    public function test_a_user_can_update_their_own_account_but_not_their_role(): void
    {
        $user = User::factory()->create(['role_id' => $this->editorRole()->id, 'password' => 'sandi-lama-123']);

        $this->actingAs($user)->put('/admin/account', [
            'name'                  => 'Nama Sendiri',
            'email'                 => 'sendiri@example.test',
            'role_id'               => Role::administrator()->id,
            'current_password'      => 'sandi-lama-123',
            'password'              => 'sandi-baru-456',
            'password_confirmation' => 'sandi-baru-456',
        ])->assertRedirect('/admin/account')->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('Nama Sendiri', $user->name);
        $this->assertSame('sendiri@example.test', $user->email);
        $this->assertTrue(Hash::check('sandi-baru-456', $user->password));
        $this->assertSame('Editor', $user->role->name);
    }

    public function test_changing_ones_password_needs_the_current_one(): void
    {
        $user = User::factory()->create(['password' => 'sandi-lama-123']);

        $this->actingAs($user)->put('/admin/account', [
            'name' => $user->name, 'email' => $user->email,
            'current_password' => 'salah-total', 'password' => 'sandi-baru-456', 'password_confirmation' => 'sandi-baru-456',
        ])->assertSessionHasErrors(['current_password' => 'Kata sandi lama tidak sesuai.']);

        $this->assertTrue(Hash::check('sandi-lama-123', $user->refresh()->password));
    }
}
