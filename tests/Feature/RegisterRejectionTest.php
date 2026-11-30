<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RegisterRejectionTest extends TestCase
{
    public function test_non_beneficiary_sees_the_rejection_modal(): void
    {
        Schema::create('beneficiarios_sena', function (Blueprint $table): void {
            $table->id();
            $table->string('numero_documento');
            $table->string('nombre_completo')->nullable();
            $table->string('email')->nullable();
            $table->boolean('activo')->default(true);
        });

        try {
            $this->from('/register')->post('/register', [
                'cedula' => '1234567890',
                'ficha' => '3173467',
                'name' => 'Usuario de Prueba',
                'email' => 'usuario@example.test',
                'password' => 'FoodPass2026',
                'password_confirmation' => 'FoodPass2026',
            ])->assertRedirect('/register')
                ->assertSessionHas('rechazo_beneficiario', true);

            $this->get('/register')
                ->assertOk()
                ->assertSee('beneficiary-rejection-modal')
                ->assertSee('No haces parte del beneficio')
                ->assertSee('Tu cédula no está registrada como beneficiario activo del SENA.');
        } finally {
            Schema::dropIfExists('beneficiarios_sena');
        }
    }
}
