<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstagramPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InstagramPostController extends Controller
{
    private const MAX_PER_REQUEST = 20;

    /**
     * Adds one or more post links, one per line.
     */
    public function store(Request $request)
    {
        $request->validate([
            'links' => 'required|string|max:5000',
        ], [
            'links.required' => 'Tempel minimal satu tautan posting Instagram.',
            'links.max'      => 'Tautan terlalu panjang. Tambahkan sebagian dulu.',
        ]);

        $links = preg_split('/[\s,]+/', trim($request->links), -1, PREG_SPLIT_NO_EMPTY);

        if (count($links) > self::MAX_PER_REQUEST) {
            $this->refuse('Maksimal ' . self::MAX_PER_REQUEST . ' tautan sekali tambah.');
        }

        // Keyed by shortcode, so the same post pasted twice counts once.
        $posts = [];
        foreach ($links as $link) {
            $post = InstagramPost::parse($link);

            if (! $post) {
                $this->refuse('Ini bukan tautan posting Instagram: ' . Str::limit($link, 80));
            }

            $posts[$post['shortcode']] ??= $post;
        }

        $known = InstagramPost::whereIn('shortcode', array_column($posts, 'shortcode'))->pluck('shortcode')->all();
        $new = array_filter($posts, fn (array $post) => ! in_array($post['shortcode'], $known, true));

        if (! $new) {
            $this->refuse(count($posts) > 1 ? 'Semua tautan ini sudah ada di galeri.' : 'Tautan ini sudah ada di galeri.');
        }

        // The page lists the newest first, so the last line is saved first
        // and the first line ends up on top.
        foreach (array_reverse($new) as $post) {
            InstagramPost::create($post);
        }

        return redirect()->route('admin.galleries.index');
    }

    public function destroy(InstagramPost $instagramPost)
    {
        $instagramPost->delete();

        return redirect()->route('admin.galleries.index');
    }

    private function refuse(string $message): never
    {
        throw ValidationException::withMessages(['links' => $message]);
    }
}
