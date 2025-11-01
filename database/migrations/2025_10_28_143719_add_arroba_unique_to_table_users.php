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
    if (!Schema::hasColumn('table_users', 'arroba')) {
        Schema::table('table_users', function (Blueprint $table) {
            $table->string('arroba')->unique()->after('bio');
        });
    }
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    if (Schema::hasColumn('table_users', 'arroba')) {
        Schema::table('table_users', function (Blueprint $table) {
            $table->dropColumn('arroba');
        });
    }
}

};
