<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('table_games', function (Blueprint $table) {
            $table->id();
            $table->integer('rawg_id')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->date('released')->nullable();
            $table->text('background_image')->nullable();
            $table->decimal('rating', 3, 1)->nullable();
            $table->integer('metacritic')->nullable();
            $table->integer('playtime')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('table_games');
    }
};