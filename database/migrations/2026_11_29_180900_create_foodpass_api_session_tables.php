<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesiones_activas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            $table->string('token_id', 48)->unique();
            $table->string('plataforma', 20);
            $table->string('dispositivo')->nullable();
            $table->string('sistema_operativo')->nullable();
            $table->string('navegador')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->index(['usuario_id', 'activo']);
        });

        Schema::create('historial_inicios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            $table->string('dispositivo')->nullable();
            $table->string('plataforma', 20);
            $table->timestamp('fecha_inicio')->useCurrent();
            $table->index(['usuario_id', 'fecha_inicio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_inicios');
        Schema::dropIfExists('sesiones_activas');
    }
};
