<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_movies', function (Blueprint $table) {
            $table->unsignedBigInteger('tmdb_id')->nullable()->after('id');

            // índice único para evitar duplicados
            $table->unique('tmdb_id', 'unique_tmdb_id');
        });
    }

    public function down(): void
    {
        Schema::table('table_movies', function (Blueprint $table) {
            $table->dropUnique('unique_tmdb_id');
            $table->dropColumn('tmdb_id');
        });
    }
};
