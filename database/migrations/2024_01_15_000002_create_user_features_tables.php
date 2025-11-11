<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Watchlist table
        Schema::create('watchlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('anime_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->unique(['user_id', 'anime_id']);
        });

        // Watch progress table
        Schema::create('watch_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('episode_id')->constrained()->onDelete('cascade');
            $table->integer('watch_time')->default(0); // seconds
            $table->integer('total_time')->default(0); // seconds
            $table->boolean('completed')->default(false);
            $table->timestamps();
            $table->unique(['user_id', 'episode_id']);
        });

        // Broken video reports table
        Schema::create('broken_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('episode_id')->constrained()->onDelete('cascade');
            $table->text('description')->nullable();
            $table->enum('status', ['pending', 'fixed', 'completed'])->default('pending');
            $table->timestamps();
        });

        // System backups table
        Schema::create('system_backups', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->string('type'); // database, storage, full
            $table->integer('size'); // bytes
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('system_backups');
        Schema::dropIfExists('broken_reports');
        Schema::dropIfExists('watch_progress');
        Schema::dropIfExists('watchlists');
    }
};