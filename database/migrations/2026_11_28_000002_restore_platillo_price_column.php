<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('platillos') || Schema::hasColumn('platillos', 'precio')) {
            return;
        }

        Schema::table('platillos', function (Blueprint $table): void {
            $table->decimal('precio', 10, 2)->default(0);
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('platillos') || ! Schema::hasColumn('platillos', 'precio')) {
            return;
        }

        Schema::table('platillos', function (Blueprint $table): void {
            $table->dropColumn('precio');
        });
    }
};
