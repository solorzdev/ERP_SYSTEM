<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordenes_venta', function (Blueprint $table) {
            $table->id();
            
            // Información Principal
            $table->string('numero')->unique()->comment('OV-00001');
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->foreignId('cotizacion_id')->nullable()->constrained('cotizaciones')->nullOnDelete();
            $table->date('fecha');
            $table->date('fecha_entrega_estimada')->nullable();
            
            // Estado
            $table->enum('estado', [
                'borrador',
                'confirmada',
                'en_preparacion',
                'lista_envio',
                'enviada',
                'entregada',
                'facturada',
                'cancelada'
            ])->default('borrador');
            
            // Montos
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('descuento', 15, 2)->default(0);
            $table->decimal('impuestos', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            
            // Pago
            $table->enum('forma_pago', ['contado', 'credito', 'transferencia', 'tarjeta'])->default('contado');
            $table->enum('estado_pago', ['pendiente', 'parcial', 'pagado'])->default('pendiente');
            $table->decimal('monto_pagado', 15, 2)->default(0);
            
            // Envío
            $table->text('direccion_envio')->nullable();
            $table->string('metodo_envio')->nullable();
            $table->decimal('costo_envio', 10, 2)->default(0);
            $table->string('numero_rastreo')->nullable();
            
            // Información Adicional
            $table->string('vendedor')->nullable();
            $table->text('notas_internas')->nullable();
            $table->text('notas_cliente')->nullable();
            $table->string('referencia_cliente')->nullable();
            
            // Auditoría
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            
            // Índices
            $table->index('estado');
            $table->index('fecha');
            $table->index('cliente_id');
            $table->index('estado_pago');
        });
        
        // Tabla de Detalle de Órdenes de Venta
        Schema::create('orden_venta_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_venta_id')->constrained('ordenes_venta')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
            
            $table->string('descripcion');
            $table->integer('cantidad');
            $table->integer('cantidad_entregada')->default(0);
            $table->decimal('precio_unitario', 15, 2);
            $table->decimal('descuento', 15, 2)->default(0);
            $table->decimal('impuesto', 5, 2)->default(0);
            $table->decimal('subtotal', 15, 2);
            $table->decimal('total', 15, 2);
            
            $table->timestamps();
            
            // Índices
            $table->index('orden_venta_id');
            $table->index('producto_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orden_venta_detalles');
        Schema::dropIfExists('ordenes_venta');
    }
};