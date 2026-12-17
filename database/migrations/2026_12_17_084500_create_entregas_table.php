<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entregas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->unique()->constrained('ventas')->restrictOnDelete();
            $table->foreignId('direccion_cliente_id')
                ->nullable()
                ->constrained('direcciones_cliente')
                ->nullOnDelete();
            $table->foreignId('repartidor_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('usuario_asignacion_id')->constrained('users')->restrictOnDelete();
            $table->string('direccion_entrega', 255);
            $table->text('referencia')->nullable();
            $table->date('fecha_programada')->nullable();
            $table->string('estado', 30)->default('Pendiente');
            $table->timestamp('salida_en')->nullable();
            $table->timestamp('entregada_en')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->index(['repartidor_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entregas');
    }
};
