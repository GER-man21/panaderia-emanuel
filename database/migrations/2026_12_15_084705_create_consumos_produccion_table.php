<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consumos_produccion', function (Blueprint $table) {
            $table->id();

            $table->foreignId('orden_produccion_id')
                ->constrained('ordenes_produccion')
                ->restrictOnDelete();

            $table->foreignId('insumo_id')
                ->constrained('insumos')
                ->restrictOnDelete();

            $table->foreignId('usuario_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->decimal('cantidad_utilizada', 12, 3);

            $table->string('unidad_medida', 30);

            $table->text('observaciones')->nullable();

            $table->timestamps();

            $table->index(['orden_produccion_id', 'insumo_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consumos_produccion');
    }
};
