<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración: Tabla de Movimientos de Inventario
 * 
 * Registra todos los movimientos de entrada y salida de productos.
 * Permite trazabilidad completa del inventario.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->onDelete('restrict');
            $table->enum('tipo', ['entrada', 'salida']); // Tipo de movimiento
            $table->decimal('cantidad', 10, 2);
            $table->decimal('stock_anterior', 10, 2); // Stock antes del movimiento
            $table->decimal('stock_nuevo', 10, 2); // Stock después del movimiento
            $table->string('motivo', 100); // Compra, Venta, Ajuste, Devolución, etc.
            $table->text('observaciones')->nullable();
            $table->string('documento_referencia', 50)->nullable(); // Número de factura, orden, etc.
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict'); // Usuario que realizó el movimiento
            $table->timestamp('fecha_movimiento');
            $table->timestamps();

            // Índices para optimizar búsquedas
            $table->index('producto_id');
            $table->index('tipo');
            $table->index('fecha_movimiento');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
    }
};