<?php

namespace App\Models;

use App\Support\AdminAccess;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = [
        'name',
        'description',
        'permissions',
    ];

    protected function casts(): array
    {
        return [
            'permissions' => 'array',
            'is_system'   => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /** The built-in Administrator role. */
    public static function administrator(): self
    {
        return static::where('is_system', true)->firstOrFail();
    }

    /** Whether this role may open the admin page with the given AdminAccess key. */
    public function allows(string $page): bool
    {
        if ($this->is_system) {
            return true;
        }

        // Managing users and roles is never part of a custom role.
        if ($page === AdminAccess::USERS) {
            return false;
        }

        return in_array($page, $this->permissions ?? [], true);
    }
}
