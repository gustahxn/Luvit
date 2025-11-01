<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Verifica e dropa as tabelas se existirem
        Schema::dropIfExists('table_game_watchlist');
        Schema::dropIfExists('table_game_likes');
    }

    public function down(): void
    {
        // Recria as tabelas caso o rollback seja executado

        Schema::create('table_game_likes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('game_id');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('table_users')->onDelete('cascade');
            $table->foreign('game_id')->references('id')->on('table_games')->onDelete('cascade');
        });

        Schema::create('table_game_watchlist', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('game_id');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('table_users')->onDelete('cascade');
            $table->foreign('game_id')->references('id')->on('table_games')->onDelete('cascade');
        });
    }
};
