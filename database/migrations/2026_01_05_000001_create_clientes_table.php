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
            
            // Información Básica
            $table->string('codigo')->unique()->comment('Código único del cliente (CLI-00001)');
            $table->enum('tipo', ['persona', 'empresa'])->default('persona');
            $table->string('nombre_completo');
            $table->string('razon_social')->nullable();
            $table->string('nombre_comercial')->nullable();
            
            // Identificación Fiscal
            $table->string('rfc')->nullable()->unique();
            $table->string('curp')->nullable();
            
            // Contacto
            $table->string('email')->nullable();
            $table->string('telefono')->nullable();
            $table->string('celular')->nullable();
            $table->string('sitio_web')->nullable();
            
            // Dirección
            $table->text('direccion')->nullable();
            $table->string('ciudad')->nullable();
            $table->string('estado_direccion')->nullable(); // ← CAMBIADO AQUÍ
            $table->string('codigo_postal')->nullable();
            $table->string('pais')->default('México');
            
            // Información Comercial
            $table->decimal('limite_credito', 15, 2)->default(0);
            $table->integer('dias_credito')->default(0);
            $table->decimal('descuento_general', 5, 2)->default(0);
            $table->enum('condicion_pago', ['contado', 'credito', 'ambas'])->default('contado');
            
            // Clasificación
            $table->enum('clasificacion', ['A', 'B', 'C', 'D'])->default('C');
            $table->string('vendedor_asignado')->nullable();
            $table->string('zona')->nullable();
            
            // Estado y Seguimiento
            $table->enum('estado', ['activo', 'inactivo', 'suspendido'])->default('activo');
            $table->text('notas')->nullable();
            $table->date('fecha_registro')->default(now());
            $table->decimal('saldo_pendiente', 15, 2)->default(0);
            $table->decimal('total_compras', 15, 2)->default(0);
            $table->integer('total_ordenes')->default(0);
            
            // Auditoría
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            
            // Índices
            $table->index('estado');
            $table->index('clasificacion');
            $table->index('tipo');
            $table->index(['nombre_completo', 'razon_social']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};