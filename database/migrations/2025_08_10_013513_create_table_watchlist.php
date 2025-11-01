<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('table_watchlist', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('table_users')->onDelete('cascade');
            $table->foreignId('movie_id')->constrained('table_movies')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['user_id', 'movie_id'], 'unique_user_movie_watchlist'); // evita duplicados
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_watchlist');
    }
};
