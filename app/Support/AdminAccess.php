<?php

namespace App\Support;

use App\Models\User;

/**
 * The pages of the admin area that a role can be given access to.
 *
 * This is the single list: routes (middleware "access:<key>"), the role form and the
 * sidebar all read their keys from here. Everyone who is signed in can open the dashboard
 * and their own account; those two need no key.
 */
final class AdminAccess
{
    /**
     * Managing users and roles. Never part of a custom role: only the built-in
     * Administrator role has it, so access cannot be handed out by accident.
     */
    public const USERS = 'users';

    /** Pages a custom role can be given, grouped the way the role form shows them. */
    public const GROUPS = [
        [
            'label' => 'Publikasi',
            'pages' => [
                ['key' => 'galleries', 'label' => 'Galeri', 'description' => 'Mengunggah, mengedit, dan menghapus foto galeri.'],
                ['key' => 'activities', 'label' => 'Kegiatan Internal', 'description' => 'Menambah, mengedit, dan menghapus kegiatan.'],
                ['key' => 'programs', 'label' => 'Program Amal', 'description' => 'Menambah, mengedit, dan menghapus program.'],
                ['key' => 'blogs', 'label' => 'Blog', 'description' => 'Menulis, mengedit, dan menghapus tulisan blog.'],
                ['key' => 'testimonials', 'label' => 'Testimoni', 'description' => 'Menambah, mengedit, dan menghapus testimoni.'],
            ],
        ],
        [
            'label' => 'Lainnya',
            'pages' => [
                ['key' => 'partners', 'label' => 'Logo Partner', 'description' => 'Menambah, mengedit, dan menghapus logo mitra.'],
                ['key' => 'profile', 'label' => 'Profil Yayasan', 'description' => 'Mengubah identitas, rekening donasi, dan kontak yayasan.'],
                ['key' => 'hpi', 'label' => 'Pendaftar HPI', 'description' => 'Melihat, mengubah, menghapus, dan mengekspor data pendaftar HPI.'],
            ],
        ],
    ];

    /**
     * Keys a custom role may hold.
     *
     * @return list<string>
     */
    public static function keys(): array
    {
        return collect(self::GROUPS)->flatMap(fn (array $group) => array_column($group['pages'], 'key'))->all();
    }

    /**
     * What the signed-in user may open, for the frontend: [key => bool].
     *
     * @return array<string, bool>
     */
    public static function mapFor(?User $user): array
    {
        return collect([...self::keys(), self::USERS])
            ->mapWithKeys(fn (string $key) => [$key => (bool) $user?->canAccess($key)])
            ->all();
    }
}
