<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Add fields to users table for role management and user features
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['admin', 'moderator', 'editor', 'user'])->default('user');
                $table->string('profile_image')->nullable();
                $table->enum('theme', ['light', 'dark'])->default('light');
                $table->timestamp('last_activity')->nullable();
            });
        }

        // Add fields to animes table for admin features
        if (!Schema::hasColumn('animes', 'status')) {
            Schema::table('animes', function (Blueprint $table) {
                $table->enum('status', ['published', 'unpublished', 'draft'])->default('published');
                $table->string('banner_image')->nullable();
                $table->json('jikan_data')->nullable();
                $table->boolean('allow_download')->default(false);
                $table->integer('sort_order')->default(0);
            });
        }

        // Add fields to episodes table for user features
        if (!Schema::hasColumn('episodes', 'intro_start')) {
            Schema::table('episodes', function (Blueprint $table) {
                $table->integer('intro_start')->default(0);
                $table->integer('intro_end')->default(40);
                $table->json('subtitles')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('auto_play_next')->default(true);
            });
        }
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'profile_image', 'theme', 'last_activity']);
        });
        
        Schema::table('animes', function (Blueprint $table) {
            $table->dropColumn(['status', 'banner_image', 'jikan_data', 'allow_download', 'sort_order']);
        });
        
        Schema::table('episodes', function (Blueprint $table) {
            $table->dropColumn(['intro_start', 'intro_end', 'subtitles', 'sort_order', 'auto_play_next']);
        });
    }
};