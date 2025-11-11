<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anime', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('poster')->nullable();
            $table->string('banner')->nullable();
            $table->integer('total_episodes')->default(0);
            $table->enum('status', ['ongoing', 'completed', 'upcoming'])->default('ongoing');
            $table->year('release_year')->nullable();
            $table->string('studio')->nullable();
            $table->decimal('rating', 3, 1)->default(0.0);
            $table->integer('mal_id')->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anime');
    }
};