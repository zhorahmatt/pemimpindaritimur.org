<?php

namespace Tests\Feature;

use App\Models\InstagramPost;
use App\Models\User;
use Database\Seeders\ProfileTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class GalleryInstagramPostsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // The public pages read the foundation profile.
        $this->seed(ProfileTableSeeder::class);
    }

    public static function links(): array
    {
        return [
            'post' => ['https://www.instagram.com/p/DgxbtXMI3R1/', 'p', 'DgxbtXMI3R1'],
            'post with a carousel index' => ['https://www.instagram.com/p/DgxbtXMI3R1/?img_index=1', 'p', 'DgxbtXMI3R1'],
            'post without trailing slash' => ['https://instagram.com/p/DguSRBlRQu_', 'p', 'DguSRBlRQu_'],
            'post under an account name' => ['https://www.instagram.com/some.account/p/Dc5CctyzkZN/', 'p', 'Dc5CctyzkZN'],
            'reel' => ['https://www.instagram.com/reel/Cabc-123_x/', 'reel', 'Cabc-123_x'],
            'reels spelling' => ['https://www.instagram.com/reels/Cabc-123_x/', 'reel', 'Cabc-123_x'],
            'video' => ['http://m.instagram.com/tv/Bxyz/', 'tv', 'Bxyz'],
        ];
    }

    #[DataProvider('links')]
    public function test_a_post_link_is_read(string $link, string $kind, string $shortcode): void
    {
        $this->assertSame(['kind' => $kind, 'shortcode' => $shortcode], InstagramPost::parse($link));
    }

    public static function otherLinks(): array
    {
        return [
            'profile' => ['https://www.instagram.com/some.account/'],
            'another site' => ['https://example.com/p/DgxbtXMI3R1/'],
            'look-alike host' => ['https://www.instagram.com.example.com/p/DgxbtXMI3R1/'],
            'no scheme' => ['instagram.com/p/DgxbtXMI3R1/'],
            'plain text' => ['bukan tautan'],
        ];
    }

    #[DataProvider('otherLinks')]
    public function test_other_links_are_not_read(string $link): void
    {
        $this->assertNull(InstagramPost::parse($link));
    }

    public function test_several_links_are_added_at_once_and_the_first_line_is_listed_first(): void
    {
        $links = implode("\n", [
            'https://www.instagram.com/p/AAA111/?img_index=1',
            'https://www.instagram.com/p/BBB222/',
            'https://www.instagram.com/reel/CCC333/',
        ]);

        $this->actingAs(User::factory()->administrator()->create())
            ->post('/admin/galleries/instagram', ['links' => $links])
            ->assertRedirect('/admin/galleries');

        $this->assertSame(['AAA111', 'BBB222', 'CCC333'], InstagramPost::latest('id')->pluck('shortcode')->all());
        $this->assertSame('https://www.instagram.com/reel/CCC333/', InstagramPost::firstWhere('shortcode', 'CCC333')->url);
    }

    public function test_a_post_already_in_the_gallery_is_skipped(): void
    {
        InstagramPost::create(['kind' => 'p', 'shortcode' => 'AAA111']);

        $this->actingAs(User::factory()->administrator()->create())
            ->post('/admin/galleries/instagram', [
                'links' => "https://www.instagram.com/p/AAA111/\nhttps://www.instagram.com/p/BBB222/\nhttps://www.instagram.com/p/BBB222/?img_index=2",
            ])
            ->assertRedirect('/admin/galleries');

        $this->assertSame(['BBB222', 'AAA111'], InstagramPost::latest('id')->pluck('shortcode')->all());
    }

    public function test_only_known_posts_is_refused(): void
    {
        InstagramPost::create(['kind' => 'p', 'shortcode' => 'AAA111']);

        $this->actingAs(User::factory()->administrator()->create())
            ->post('/admin/galleries/instagram', ['links' => 'https://www.instagram.com/p/AAA111/'])
            ->assertSessionHasErrors(['links' => 'Tautan ini sudah ada di galeri.']);

        $this->assertSame(1, InstagramPost::count());
    }

    public function test_one_bad_line_refuses_the_whole_batch(): void
    {
        $this->actingAs(User::factory()->administrator()->create())
            ->post('/admin/galleries/instagram', [
                'links' => "https://www.instagram.com/p/AAA111/\nhttps://www.instagram.com/some.account/",
            ])
            ->assertSessionHasErrors(['links' => 'Ini bukan tautan posting Instagram: https://www.instagram.com/some.account/']);

        $this->assertSame(0, InstagramPost::count());
    }

    public function test_links_are_required_and_limited_per_request(): void
    {
        $admin = User::factory()->administrator()->create();

        $this->actingAs($admin)
            ->post('/admin/galleries/instagram', ['links' => '   '])
            ->assertSessionHasErrors('links');

        $tooMany = implode("\n", array_map(fn (int $n) => "https://www.instagram.com/p/CODE{$n}/", range(1, 21)));

        $this->actingAs($admin)
            ->post('/admin/galleries/instagram', ['links' => $tooMany])
            ->assertSessionHasErrors(['links' => 'Maksimal 20 tautan sekali tambah.']);

        $this->assertSame(0, InstagramPost::count());
    }

    public function test_a_post_is_removed(): void
    {
        $post = InstagramPost::create(['kind' => 'p', 'shortcode' => 'AAA111']);

        $this->actingAs(User::factory()->administrator()->create())
            ->delete("/admin/galleries/instagram/{$post->id}")
            ->assertRedirect('/admin/galleries');

        $this->assertSame(0, InstagramPost::count());
    }

    public function test_adding_and_removing_need_access_to_the_gallery_page(): void
    {
        $post = InstagramPost::create(['kind' => 'p', 'shortcode' => 'AAA111']);
        $link = ['links' => 'https://www.instagram.com/p/BBB222/'];

        $this->post('/admin/galleries/instagram', $link)->assertRedirect('/login');
        $this->delete("/admin/galleries/instagram/{$post->id}")->assertRedirect('/login');

        $blogger = User::factory()->withAccess(['blogs'])->create();
        $this->actingAs($blogger)->post('/admin/galleries/instagram', $link)->assertForbidden();
        $this->actingAs($blogger)->delete("/admin/galleries/instagram/{$post->id}")->assertForbidden();

        $this->assertSame(['AAA111'], InstagramPost::pluck('shortcode')->all());

        $this->actingAs(User::factory()->withAccess(['galleries'])->create())
            ->post('/admin/galleries/instagram', $link)
            ->assertRedirect('/admin/galleries');

        $this->assertSame(2, InstagramPost::count());
    }

    public function test_the_admin_and_public_gallery_pages_list_the_posts_newest_first(): void
    {
        InstagramPost::create(['kind' => 'p', 'shortcode' => 'AAA111']);
        InstagramPost::create(['kind' => 'reel', 'shortcode' => 'BBB222']);

        $this->actingAs(User::factory()->administrator()->create())
            ->get('/admin/galleries')
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Galleries/Index')
                ->has('instagramPosts', 2)
                ->where('instagramPosts.0.url', 'https://www.instagram.com/reel/BBB222/')
                ->where('instagramPosts.1.url', 'https://www.instagram.com/p/AAA111/'));

        $this->get('/galleries')
            ->assertInertia(fn (Assert $page) => $page
                ->component('User/Galleries/Index')
                ->has('instagramPosts', 2)
                ->where('instagramPosts.0.url', 'https://www.instagram.com/reel/BBB222/'));
    }
}
