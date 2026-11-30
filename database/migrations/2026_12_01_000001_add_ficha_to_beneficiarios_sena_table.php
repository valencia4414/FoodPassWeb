<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beneficiarios_sena', function (Blueprint $table): void {
            if (!Schema::hasColumn('beneficiarios_sena', 'ficha')) {
                $table->string('ficha', 20)->nullable()->after('numero_documento');
            }
            if (!Schema::hasColumn('beneficiarios_sena', 'programa')) {
                $table->string('programa', 150)->nullable()->after('ficha');
            }
            if (!Schema::hasColumn('beneficiarios_sena', 'centro_formacion')) {
                $table->string('centro_formacion', 150)->nullable()->after('programa');
            }
        });
    }

    public function down(): void
    {
        Schema::table('beneficiarios_sena', function (Blueprint $table): void {
            foreach (['ficha', 'programa', 'centro_formacion'] as $col) {
                if (Schema::hasColumn('beneficiarios_sena', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};