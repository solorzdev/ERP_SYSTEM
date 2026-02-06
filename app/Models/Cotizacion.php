<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cotizacion extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cotizaciones';

    protected $fillable = [
        'numero',
        'cliente_id',
        'fecha',
        'fecha_vencimiento',
        'estado',
        'subtotal',
        'descuento',
        'impuestos',
        'total',
        'vendedor',
        'forma_pago',
        'dias_validez',
        'terminos_condiciones',
        'notas',
        'referencia_cliente',
        'orden_venta_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'fecha' => 'date',
        'fecha_vencimiento' => 'date',
        'subtotal' => 'decimal:2',
        'descuento' => 'decimal:2',
        'impuestos' => 'decimal:2',
        'total' => 'decimal:2',
        'dias_validez' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($cotizacion) {
            if (!$cotizacion->numero) {
                $cotizacion->numero = static::generarNumero();
            }
        });
    }

    public static function generarNumero(): string
    {
        $ultimo = static::withTrashed()->latest('id')->first();
        $numero = $ultimo ? $ultimo->id + 1 : 1;
        return 'COT-' . str_pad($numero, 5, '0', STR_PAD_LEFT);
    }

    // Relaciones
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(CotizacionDetalle::class);
    }

    public function ordenVenta(): BelongsTo
    {
        return $this->belongsTo(OrdenVenta::class);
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

    public function scopeVigentes($query)
    {
        return $query->where('fecha_vencimiento', '>=', now())
                     ->where('estado', 'enviada');
    }

    public function scopeVencidas($query)
    {
        return $query->where('fecha_vencimiento', '<', now())
                     ->where('estado', 'enviada');
    }

    // Accessors
    public function getEstadoBadgeAttribute(): string
    {
        return match($this->estado) {
            'borrador' => 'secondary',
            'enviada' => 'primary',
            'aceptada' => 'success',
            'rechazada' => 'danger',
            'vencida' => 'warning',
            'convertida' => 'info',
            default => 'secondary'
        };
    }

    public function estaVencida(): bool
    {
        return $this->fecha_vencimiento < now() && $this->estado === 'enviada';
    }

    // Métodos de negocio
    public function calcularTotales(): void
    {
        $this->subtotal = $this->detalles->sum('subtotal');
        $this->impuestos = $this->detalles->sum(function($detalle) {
            return $detalle->subtotal * ($detalle->impuesto / 100);
        });
        $this->total = $this->subtotal + $this->impuestos - $this->descuento;
        $this->save();
    }
}