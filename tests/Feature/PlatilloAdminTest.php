<?php

namespace Tests\Feature;

use App\Http\Controllers\PlatilloController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PlatilloAdminTest extends TestCase
{
    public function test_follow_up_migrations_restore_price_and_add_meal_moment(): void
    {
        Schema::create('platillos', function (Blueprint $table): void {
            $table->id();
            $table->decimal('precio', 10, 2)->default(0);
        });

        try {
            $removePricing = require base_path('database/migrations/2026_11_20_000003_remove_order_pricing_columns.php');
            $restorePrice = require base_path('database/migrations/2026_11_28_000002_restore_platillo_price_column.php');
            $addMealMoment = require base_path('database/migrations/2026_11_28_000001_add_momento_to_platillos_table.php');

            $removePricing->up();
            $addMealMoment->up();
            $restorePrice->up();

            $this->assertTrue(Schema::hasColumn('platillos', 'precio'));
            $this->assertTrue(Schema::hasColumn('platillos', 'momento'));
        } finally {
            Schema::dropIfExists('platillos');
        }
    }

    public function test_store_saves_the_required_price(): void
    {
        Schema::create('restaurantes', function (Blueprint $table): void {
            $table->id();
        });

        Schema::create('platillos', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('restaurante_id');
            $table->unsignedBigInteger('categoria_id');
            $table->string('momento');
            $table->string('nombre');
            $table->text('descripcion');
            $table->decimal('precio', 10, 2);
            $table->string('imagen')->nullable();
            $table->boolean('disponible');
            $table->integer('stock')->nullable();
            $table->timestamp('creado_en')->nullable();
            $table->timestamp('actualizado_en')->nullable();
        });

        try {
            DB::table('restaurantes')->insert(['id' => 1]);

            app(PlatilloController::class)->store(Request::create('/admin/platillos', 'POST', [
                'nombre' => 'Arepa de Prueba',
                'descripcion' => 'Platillo de prueba',
                'precio' => '8500',
                'momento' => 'desayuno',
                'disponible' => '1',
            ]));

            $this->assertSame(
                8500.0,
                (float) DB::table('platillos')->where('nombre', 'Arepa de Prueba')->value('precio')
            );
        } finally {
            Schema::dropIfExists('platillos');
            Schema::dropIfExists('restaurantes');
        }
    }
}
