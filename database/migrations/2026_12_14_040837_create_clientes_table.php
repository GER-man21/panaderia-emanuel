<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tipo_cliente_id')
                ->constrained('tipos_cliente')
                ->restrictOnDelete();

            $table->string('nombre', 150);
            $table->string('tipo_documento', 20)->nullable();
            $table->string('numero_documento', 20)->nullable()->unique();
            $table->string('telefono', 20);
            $table->string('telefono_secundario', 20)->nullable();
            $table->string('correo', 150)->nullable();
            $table->text('observaciones')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};