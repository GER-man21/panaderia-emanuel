<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('insumos', function (Blueprint $table) {
            $table->decimal('stock_actual', 12, 3)->default(0)->change();
            $table->decimal('stock_minimo', 12, 3)->default(0)->change();
        });

        Schema::table('movimientos_inventario', function (Blueprint $table) {
            $table->decimal('cantidad', 12, 3)->change();
            $table->decimal('stock_anterior', 12, 3)->change();
            $table->decimal('stock_resultante', 12, 3)->change();
        });
    }

    public function down(): void
    {
        Schema::table('movimientos_inventario', function (Blueprint $table) {
            $table->decimal('cantidad', 12, 2)->change();
            $table->decimal('stock_anterior', 12, 2)->change();
            $table->decimal('stock_resultante', 12, 2)->change();
        });

        Schema::table('insumos', function (Blueprint $table) {
            $table->decimal('stock_actual', 12, 2)->default(0)->change();
            $table->decimal('stock_minimo', 12, 2)->default(0)->change();
        });
    }
};
