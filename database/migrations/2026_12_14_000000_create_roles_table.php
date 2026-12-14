<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description')->nullable();
            // Page keys from App\Support\AdminAccess. Ignored for the system role.
            $table->json('permissions');
            // The built-in Administrator role: full access, cannot be edited or deleted.
            $table->boolean('is_system')->default(false);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            // A user without a role can only open the dashboard and their own account.
            $table->foreignId('role_id')->nullable()->after('email')->constrained('roles')->nullOnDelete();
        });

        $now = now();

        $administratorId = DB::table('roles')->insertGetId([
            'name'        => 'Administrator',
            'description' => 'Akses penuh, termasuk mengatur pengguna dan peran.',
            'permissions' => json_encode([]),
            'is_system'   => true,
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);

        DB::table('roles')->insert([
            'name'        => 'Editor',
            'description' => 'Mengelola isi situs: galeri, kegiatan, program, blog, testimoni, dan partner.',
            'permissions' => json_encode(['galleries', 'activities', 'programs', 'blogs', 'testimonials', 'partners']),
            'is_system'   => false,
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);

        // Everyone who could sign in before roles existed had full access; keep it that way.
        DB::table('users')->update(['role_id' => $administratorId]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
        });

        Schema::dropIfExists('roles');
    }
};
