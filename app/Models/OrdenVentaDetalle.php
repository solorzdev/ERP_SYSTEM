<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdenVentaDetalle extends Model
{
    use HasFactory;

    protected $table = 'orden_venta_detalles';

    protected $fillable = [
        'orden_venta_id',
        'producto_id',
        'descripcion',
        'cantidad',
        'cantidad_entregada',
        'precio_unitario',
        'descuento',
        'impuesto',
        'subtotal',
        'total',
    ];

    protected $casts = [
        'cantidad' => 'integer',
        'cantidad_entregada' => 'integer',
        'precio_unitario' => 'decimal:2',
        'descuento' => 'decimal:2',
        'impuesto' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($detalle) {
            $detalle->calcularTotales();
        });

        static::saved(function ($detalle) {
            $detalle->ordenVenta->calcularTotales();
        });

        static::deleted(function ($detalle) {
            $detalle->ordenVenta->calcularTotales();
        });
    }

    // Relaciones
    public function ordenVenta(): BelongsTo
    {
        return $this->belongsTo(OrdenVenta::class);
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    // Métodos de negocio
    public function calcularTotales(): void
    {
        $this->subtotal = ($this->cantidad * $this->precio_unitario) - $this->descuento;
        $montoImpuesto = $this->subtotal * ($this->impuesto / 100);
        $this->total = $this->subtotal + $montoImpuesto;
    }

    public function getCantidadPendienteAttribute(): int
    {
        return $this->cantidad - $this->cantidad_entregada;
    }

    public function getPorcentajeEntregadoAttribute(): float
    {
        if ($this->cantidad == 0) return 0;
        return ($this->cantidad_entregada / $this->cantidad) * 100;
    }

    public function estaCompletamenteEntregado(): bool
    {
        return $this->cantidad_entregada >= $this->cantidad;
    }
}