<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Support\AdminAccess;
use Database\Seeders\ProfileTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Which admin pages a role lets a user open (middleware "access:<key>").
 */
class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        // The "Profil Yayasan" page edits the one profile row, which a live site always has.
        $this->seed(ProfileTableSeeder::class);
    }

    /** @return array<string, array{string, string}> page key => URL */
    public static function protectedPages(): array
    {
        return [
            'galleries'    => ['galleries', '/admin/galleries'],
            'activities'   => ['activities', '/admin/activities'],
            'programs'     => ['programs', '/admin/programs'],
            'blogs'        => ['blogs', '/admin/blogs'],
            'testimonials' => ['testimonials', '/admin/testimonials'],
            'partners'     => ['partners', '/admin/partners'],
            'profile'      => ['profile', '/admin/profile'],
            'hpi'          => ['hpi', '/hpi/dashboard'],
        ];
    }

    public function test_every_page_in_the_catalog_is_covered_by_this_test(): void
    {
        $this->assertEqualsCanonicalizing(AdminAccess::keys(), array_keys(self::protectedPages()));
    }

    public function test_the_migration_creates_the_administrator_and_editor_roles(): void
    {
        $this->assertTrue(Role::administrator()->is_system);
        $this->assertSame(
            ['galleries', 'activities', 'programs', 'blogs', 'testimonials', 'partners'],
            Role::where('name', 'Editor')->firstOrFail()->permissions,
        );
    }

    #[DataProvider('protectedPages')]
    public function test_a_guest_is_sent_to_the_login_page(string $page, string $url): void
    {
        $this->get($url)->assertRedirect('/login');
    }

    #[DataProvider('protectedPages')]
    public function test_an_administrator_can_open_the_page(string $page, string $url): void
    {
        $this->actingAs(User::factory()->administrator()->create())
            ->get($url)
            ->assertOk();
    }

    #[DataProvider('protectedPages')]
    public function test_a_role_that_lists_the_page_can_open_it(string $page, string $url): void
    {
        $this->actingAs(User::factory()->withAccess([$page])->create())
            ->get($url)
            ->assertOk();
    }

    #[DataProvider('protectedPages')]
    public function test_a_role_that_does_not_list_the_page_is_refused(string $page, string $url): void
    {
        $others = array_values(array_diff(AdminAccess::keys(), [$page]));

        $this->actingAs(User::factory()->withAccess($others)->create())
            ->get($url)
            ->assertForbidden()
            ->assertInertia(fn (Assert $inertia) => $inertia->component('Admin/Forbidden'));
    }

    #[DataProvider('protectedPages')]
    public function test_a_user_without_a_role_is_refused(string $page, string $url): void
    {
        $this->actingAs(User::factory()->create())
            ->get($url)
            ->assertForbidden();
    }

    public function test_writes_are_refused_too_not_only_page_views(): void
    {
        $user = User::factory()->withAccess(['blogs'])->create();

        $this->actingAs($user)->post('/admin/partners', ['name' => 'Mitra'])->assertForbidden();
        $this->actingAs($user)->delete('/admin/galleries/1')->assertForbidden();
        $this->assertDatabaseCount('partners', 0);
    }

    public function test_everyone_signed_in_can_open_the_dashboard_and_their_account(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/dashboard')->assertOk();
        $this->actingAs($user)->get('/admin/account')->assertOk();
    }

    public function test_only_the_administrator_role_manages_users_and_roles(): void
    {
        // Even a custom role holding every page key does not get user management.
        $editor = User::factory()->withAccess(AdminAccess::keys())->create();

        $this->actingAs($editor)->get('/admin/user')->assertForbidden();
        $this->actingAs($editor)->get('/admin/roles')->assertForbidden();
        $this->actingAs($editor)->post('/admin/user', [
            'name' => 'Penyusup', 'email' => 'penyusup@example.test', 'role_id' => Role::administrator()->id, 'password' => 'rahasia-123',
        ])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'penyusup@example.test']);

        $administrator = User::factory()->administrator()->create();
        $this->actingAs($administrator)->get('/admin/user')->assertOk();
        $this->actingAs($administrator)->get('/admin/roles')->assertOk();
    }

    public function test_the_frontend_receives_the_role_name_and_the_access_map(): void
    {
        $user = User::factory()->withAccess(['blogs', 'galleries'])->create();

        $this->actingAs($user)->get('/admin/dashboard')
            ->assertInertia(fn (Assert $inertia) => $inertia
                ->where('auth.role', $user->role->name)
                ->where('auth.can.blogs', true)
                ->where('auth.can.galleries', true)
                ->where('auth.can.partners', false)
                ->where('auth.can.hpi', false)
                ->where('auth.can.users', false));
    }
}
