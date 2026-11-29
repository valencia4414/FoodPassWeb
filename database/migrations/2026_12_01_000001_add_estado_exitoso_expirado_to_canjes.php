<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE `canjes`
            MODIFY COLUMN `estado`
            ENUM('entregado','pendiente','rechazado','exitoso','expirado')
            COLLATE utf8mb4_unicode_ci
            NOT NULL DEFAULT 'entregado'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE `canjes`
            MODIFY COLUMN `estado`
            ENUM('entregado','pendiente','rechazado')
            COLLATE utf8mb4_unicode_ci
            NOT NULL DEFAULT 'entregado'
        ");
    }
};