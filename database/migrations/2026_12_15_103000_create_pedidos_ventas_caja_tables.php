<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->date('fecha_pedido');
            $table->date('fecha_entrega')->nullable();
            $table->string('estado', 30)->default('Pendiente');
            $table->decimal('total', 14, 2)->default(0);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        Schema::create('detalle_pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained('pedidos')->restrictOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->decimal('cantidad', 12, 2);
            $table->decimal('precio_unitario', 12, 2);
            $table->decimal('subtotal', 14, 2);
            $table->timestamps();
            $table->unique(['pedido_id', 'producto_id']);
        });

        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->unique()->constrained('pedidos')->restrictOnDelete();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->date('fecha_venta');
            $table->string('estado_pago', 20)->default('Pendiente');
            $table->decimal('total', 14, 2);
            $table->timestamps();
        });

        Schema::create('detalle_ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas')->restrictOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->decimal('cantidad', 12, 2);
            $table->decimal('precio_unitario', 12, 2);
            $table->decimal('subtotal', 14, 2);
            $table->timestamps();
            $table->unique(['venta_id', 'producto_id']);
        });

        Schema::create('cajas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_apertura_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('usuario_cierre_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('estado', 20)->default('Abierta');
            $table->decimal('monto_apertura', 14, 2);
            $table->decimal('monto_esperado', 14, 2)->nullable();
            $table->decimal('monto_real', 14, 2)->nullable();
            $table->decimal('diferencia', 14, 2)->nullable();
            $table->timestamp('abierta_en');
            $table->timestamp('cerrada_en')->nullable();
            $table->timestamps();
        });

        Schema::create('caja_control', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
            $table->foreignId('caja_id')->nullable()->constrained('cajas')->nullOnDelete();
            $table->timestamps();
        });

        DB::table('caja_control')->insert([
            'id' => 1,
            'caja_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas')->restrictOnDelete();
            $table->foreignId('caja_id')->constrained('cajas')->restrictOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->string('metodo', 20);
            $table->decimal('monto', 14, 2);
            $table->string('referencia', 100)->nullable();
            $table->timestamp('pagado_en');
            $table->timestamps();
        });

        Schema::create('movimientos_caja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caja_id')->constrained('cajas')->restrictOnDelete();
            $table->foreignId('pago_id')->constrained('pagos')->restrictOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->string('tipo', 20);
            $table->string('medio_pago', 20);
            $table->decimal('monto', 14, 2);
            $table->string('motivo', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_caja');
        Schema::dropIfExists('pagos');
        Schema::dropIfExists('caja_control');
        Schema::dropIfExists('cajas');
        Schema::dropIfExists('detalle_ventas');
        Schema::dropIfExists('ventas');
        Schema::dropIfExists('detalle_pedidos');
        Schema::dropIfExists('pedidos');
    }
};
