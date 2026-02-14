<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('poster_path')->nullable();
            $table->string('backdrop_path')->nullable();
            $table->text('overview')->nullable();
            $table->text('embed_url')->nullable();
            $table->integer('tmdb_id')->unique();
            $table->date('release_date')->nullable();
            $table->decimal('rating', 3, 1)->default(0);
            $table->integer('views')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
            
            $table->index('slug');
            $table->index('tmdb_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
