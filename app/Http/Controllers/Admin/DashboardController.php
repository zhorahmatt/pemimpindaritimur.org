<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Blog;
use App\Models\Gallery;
use App\Models\Partner;
use App\Models\Program;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** How many recently edited items the dashboard lists. */
    private const RECENT_LIMIT = 6;

    public function __invoke(Request $request)
    {
        return inertia('Admin/Dashboard/Index', [
            'stats' => [
                'activities'   => $this->publishStats(Activity::class),
                'programs'     => $this->publishStats(Program::class),
                'blogs'        => $this->publishStats(Blog::class),
                'galleries'    => Gallery::count(),
                'testimonials' => Testimonial::count(),
                'partners'     => Partner::count(),
            ],
            'recent' => $this->recentlyEdited($request->user()),
        ]);
    }

    /**
     * @param  class-string<\Illuminate\Database\Eloquent\Model>  $model
     * @return array{total: int, published: int}
     */
    private function publishStats(string $model): array
    {
        return [
            'total'     => $model::count(),
            'published' => $model::where('status', 'published')->count(),
        ];
    }

    /**
     * The latest edited activities, programs and blog posts, newest first.
     */
    private function recentlyEdited(User $user): array
    {
        $sources = [
            ['type' => 'Kegiatan', 'page' => 'activities', 'path' => '/admin/activities', 'model' => Activity::class],
            ['type' => 'Program', 'page' => 'programs', 'path' => '/admin/programs', 'model' => Program::class],
            ['type' => 'Blog', 'page' => 'blogs', 'path' => '/admin/blogs', 'model' => Blog::class],
        ];

        return collect($sources)
            // Each row links to an edit page, so only list what this user may open.
            ->filter(fn (array $source) => $user->canAccess($source['page']))
            ->flatMap(fn (array $source) => $source['model']::query()
                ->latest('updated_at')
                ->take(self::RECENT_LIMIT)
                ->get(['id', 'title', 'status', 'updated_at'])
                ->map(fn ($item) => [
                    'key'        => "{$source['type']}-{$item->id}",
                    'type'       => $source['type'],
                    'title'      => $item->title,
                    'status'     => $item->status,
                    'updated_at' => $item->updated_at?->toIso8601String(),
                    'href'       => "{$source['path']}/{$item->id}/edit",
                ]))
            ->sortByDesc('updated_at')
            ->take(self::RECENT_LIMIT)
            ->values()
            ->all();
    }
}
