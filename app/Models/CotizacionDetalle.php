<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CotizacionDetalle extends Model
{
    use HasFactory;

    protected $table = 'cotizacion_detalles';

    protected $fillable = [
        'cotizacion_id',
        'producto_id',
        'descripcion',
        'cantidad',
        'precio_unitario',
        'descuento',
        'impuesto',
        'subtotal',
        'total',
    ];

    protected $casts = [
        'cantidad' => 'integer',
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
            $detalle->cotizacion->calcularTotales();
        });

        static::deleted(function ($detalle) {
            $detalle->cotizacion->calcularTotales();
        });
    }

    // Relaciones
    public function cotizacion(): BelongsTo
    {
        return $this->belongsTo(Cotizacion::class);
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

    public function getPrecioConDescuentoAttribute(): float
    {
        return $this->precio_unitario - ($this->descuento / $this->cantidad);
    }
}