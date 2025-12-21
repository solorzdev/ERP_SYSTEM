<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración: Tabla de Productos
 * 
 * Almacena la información de productos en inventario.
 * Incluye control de stock, precios y relación con categorías.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 50)->unique();
            $table->string('nombre', 200);
            $table->text('descripcion')->nullable();
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('restrict');
            
            // Información de stock
            $table->decimal('stock_actual', 10, 2)->default(0);
            $table->decimal('stock_minimo', 10, 2)->default(0);
            $table->decimal('stock_maximo', 10, 2)->nullable();
            $table->string('unidad_medida', 20)->default('unidad'); // unidad, kg, litro, etc.
            
            // Información de precios
            $table->decimal('precio_compra', 10, 2)->default(0);
            $table->decimal('precio_venta', 10, 2)->default(0);
            
            // Información adicional
            $table->string('ubicacion', 100)->nullable(); // Ubicación física en almacén
            $table->date('fecha_vencimiento')->nullable();
            $table->boolean('activo')->default(true);
            
            // Auditoría
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            
            $table->timestamps();
            $table->softDeletes();

            // Índices para optimizar búsquedas
            $table->index('categoria_id');
            $table->index('activo');
            $table->index('nombre');
            $table->index(['stock_actual', 'stock_minimo']); // Para alertas de stock
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};