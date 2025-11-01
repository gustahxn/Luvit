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
        Schema::create('table_movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('poster')->nullable();
            $table->string('genre')->nullable();
            $table->date('release_date')->nullable();
            $table->decimal('rating', 3, 1)->nullable(); // Ex: 8.7 (até 10.0)          
            $table->integer('duration')->nullable(); // duração em minutos
            $table->string('language')->nullable();
            $table->string('director')->nullable();
            $table->text('cast')->nullable(); // JSON ou texto com os nomes dos atores
            $table->string('imdb_id')->nullable(); // ID do filme no IMDb
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_movies');
    }
};
