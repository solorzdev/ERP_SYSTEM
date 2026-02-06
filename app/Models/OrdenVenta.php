<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrdenVenta extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ordenes_venta';

    protected $fillable = [
        'numero',
        'cliente_id',
        'cotizacion_id',
        'fecha',
        'fecha_entrega_estimada',
        'estado',
        'subtotal',
        'descuento',
        'impuestos',
        'total',
        'forma_pago',
        'estado_pago',
        'monto_pagado',
        'direccion_envio',
        'metodo_envio',
        'costo_envio',
        'numero_rastreo',
        'vendedor',
        'notas_internas',
        'notas_cliente',
        'referencia_cliente',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'fecha' => 'date',
        'fecha_entrega_estimada' => 'date',
        'subtotal' => 'decimal:2',
        'descuento' => 'decimal:2',
        'impuestos' => 'decimal:2',
        'total' => 'decimal:2',
        'monto_pagado' => 'decimal:2',
        'costo_envio' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($orden) {
            if (!$orden->numero) {
                $orden->numero = static::generarNumero();
            }
        });
    }

    public static function generarNumero(): string
    {
        $ultimo = static::withTrashed()->latest('id')->first();
        $numero = $ultimo ? $ultimo->id + 1 : 1;
        return 'OV-' . str_pad($numero, 5, '0', STR_PAD_LEFT);
    }

    // Relaciones
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function cotizacion(): BelongsTo
    {
        return $this->belongsTo(Cotizacion::class);
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(OrdenVentaDetalle::class);
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function actualizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Scopes
    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    public function scopePorEstadoPago($query, $estadoPago)
    {
        return $query->where('estado_pago', $estadoPago);
    }

    public function scopePendientes($query)
    {
        return $query->whereIn('estado', ['confirmada', 'en_preparacion', 'lista_envio']);
    }

    // Accessors
    public function getEstadoBadgeAttribute(): string
    {
        return match($this->estado) {
            'borrador' => 'secondary',
            'confirmada' => 'primary',
            'en_preparacion' => 'info',
            'lista_envio' => 'warning',
            'enviada' => 'purple',
            'entregada' => 'success',
            'facturada' => 'success',
            'cancelada' => 'danger',
            default => 'secondary'
        };
    }

    public function getEstadoPagoBadgeAttribute(): string
    {
        return match($this->estado_pago) {
            'pendiente' => 'danger',
            'parcial' => 'warning',
            'pagado' => 'success',
            default => 'secondary'
        };
    }

    public function getSaldoPendienteAttribute(): float
    {
        return $this->total - $this->monto_pagado;
    }

    // Métodos de negocio
    public function calcularTotales(): void
    {
        $this->subtotal = $this->detalles->sum('subtotal');
        $this->impuestos = $this->detalles->sum(function($detalle) {
            return $detalle->subtotal * ($detalle->impuesto / 100);
        });
        $this->total = $this->subtotal + $this->impuestos + $this->costo_envio - $this->descuento;
        $this->save();
    }

    public function registrarPago(float $monto): void
    {
        $this->increment('monto_pagado', $monto);
        
        if ($this->monto_pagado >= $this->total) {
            $this->estado_pago = 'pagado';
        } elseif ($this->monto_pagado > 0) {
            $this->estado_pago = 'parcial';
        }
        
        $this->save();
    }

    public function confirmar(): void
    {
        $this->estado = 'confirmada';
        $this->save();
    }
}