<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->id();
            
            // Información Principal
            $table->string('numero')->unique()->comment('COT-00001');
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->date('fecha');
            $table->date('fecha_vencimiento');
            
            // Estado del Documento
            $table->enum('estado', [
                'borrador',
                'enviada',
                'aceptada',
                'rechazada',
                'vencida',
                'convertida'
            ])->default('borrador');
            
            // Montos
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('descuento', 15, 2)->default(0);
            $table->decimal('impuestos', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            
            // Información Adicional
            $table->string('vendedor')->nullable();
            $table->string('forma_pago')->nullable();
            $table->integer('dias_validez')->default(15);
            $table->text('terminos_condiciones')->nullable();
            $table->text('notas')->nullable();
            
            // Referencias
            $table->string('referencia_cliente')->nullable();
            $table->unsignedBigInteger('orden_venta_id')->nullable();
            
            // Auditoría
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            
            // Índices
            $table->index('estado');
            $table->index('fecha');
            $table->index('cliente_id');
        });
        
        // Tabla de Detalle de Cotizaciones
        Schema::create('cotizacion_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cotizacion_id')->constrained('cotizaciones')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
            
            $table->string('descripcion');
            $table->integer('cantidad');
            $table->decimal('precio_unitario', 15, 2);
            $table->decimal('descuento', 15, 2)->default(0);
            $table->decimal('impuesto', 5, 2)->default(0);
            $table->decimal('subtotal', 15, 2);
            $table->decimal('total', 15, 2);
            
            $table->timestamps();
            
            // Índices
            $table->index('cotizacion_id');
            $table->index('producto_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cotizacion_detalles');
        Schema::dropIfExists('cotizaciones');
    }
};