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
        Schema::create('table_follows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('follower_id')->constrained('table_users')->onDelete('cascade');
            $table->foreignId('following_id')->constrained('table_users')->onDelete("cascade");
            $table->timestamps();

            $table->unique(['follower_id', 'following_id'], 'unique_follower_following'); // evita duplicados
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_follows');
    }
};
