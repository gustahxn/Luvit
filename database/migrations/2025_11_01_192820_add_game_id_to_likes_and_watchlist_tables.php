<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Adiciona game_id à tabela table_watchlist
        Schema::table('table_watchlist', function (Blueprint $table) {
            if (!Schema::hasColumn('table_watchlist', 'game_id')) {
                $table->unsignedBigInteger('game_id')->after('id')->nullable();
                $table->foreign('game_id')->references('id')->on('table_games')->onDelete('cascade');
            }
        });

        // Adiciona game_id à tabela table_likes
        Schema::table('table_likes', function (Blueprint $table) {
            if (!Schema::hasColumn('table_likes', 'game_id')) {
                $table->unsignedBigInteger('game_id')->after('id')->nullable();
                $table->foreign('game_id')->references('id')->on('table_games')->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        // Remove colunas e FKs no rollback
        Schema::table('table_watchlist', function (Blueprint $table) {
            if (Schema::hasColumn('table_watchlist', 'game_id')) {
                $table->dropForeign(['game_id']);
                $table->dropColumn('game_id');
            }
        });

        Schema::table('table_likes', function (Blueprint $table) {
            if (Schema::hasColumn('table_likes', 'game_id')) {
                $table->dropForeign(['game_id']);
                $table->dropColumn('game_id');
            }
        });
    }
};
