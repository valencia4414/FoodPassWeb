<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('usuarios') && !Schema::hasColumn('usuarios', 'ficha')) {
            Schema::table('usuarios', function (Blueprint $table) {
                $table->string('ficha', 20)->nullable()->after('documento');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('usuarios') && Schema::hasColumn('usuarios', 'ficha')) {
            Schema::table('usuarios', function (Blueprint $table) {
                $table->dropColumn('ficha');
            });
        }
    }
};
