<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Instagram posts shown as embeds on the gallery page. Only the link is kept:
     * the picture and caption stay on Instagram.
     */
    public function up(): void
    {
        Schema::create('instagram_posts', function (Blueprint $table) {
            $table->id();
            // Path segment of the post URL: p (photo post), reel or tv.
            $table->string('kind', 8)->default('p');
            $table->string('shortcode', 64)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instagram_posts');
    }
};
