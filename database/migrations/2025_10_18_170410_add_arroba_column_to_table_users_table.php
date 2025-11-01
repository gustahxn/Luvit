<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_users', function (Blueprint $table) {
            // Adiciona a coluna "arroba" se ainda não existir
            if (!Schema::hasColumn('table_users', 'arroba')) {
                $table->string('arroba')->nullable()->after('bio');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_users', function (Blueprint $table) {
            if (Schema::hasColumn('table_users', 'arroba')) {
                $table->dropColumn('arroba');
            }
        });
  
    }
};
