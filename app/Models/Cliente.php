<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cliente extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'clientes';

    protected $fillable = [
        'codigo',
        'tipo',
        'nombre_completo',
        'razon_social',
        'nombre_comercial',
        'rfc',
        'curp',
        'email',
        'telefono',
        'celular',
        'sitio_web',
        'direccion',
        'ciudad',
        'estado_direccion',
        'codigo_postal',
        'pais',
        'limite_credito',
        'dias_credito',
        'descuento_general',
        'condicion_pago',
        'clasificacion',
        'vendedor_asignado',
        'zona',
        'estado',
        'notas',
        'fecha_registro',
        'saldo_pendiente',
        'total_compras',
        'total_ordenes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'limite_credito' => 'decimal:2',
        'descuento_general' => 'decimal:2',
        'saldo_pendiente' => 'decimal:2',
        'total_compras' => 'decimal:2',
        'fecha_registro' => 'date',
        'dias_credito' => 'integer',
        'total_ordenes' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($cliente) {
            if (!$cliente->codigo) {
                $cliente->codigo = static::generarCodigo();
            }
        });
    }

    public static function generarCodigo(): string
    {
        $ultimo = static::withTrashed()->latest('id')->first();
        $numero = $ultimo ? $ultimo->id + 1 : 1;
        return 'CLI-' . str_pad($numero, 5, '0', STR_PAD_LEFT);
    }

    // Relaciones
    public function cotizaciones(): HasMany
    {
        return $this->hasMany(Cotizacion::class);
    }

    public function ordenesVenta(): HasMany
    {
        return $this->hasMany(OrdenVenta::class);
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
    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorClasificacion($query, $clasificacion)
    {
        return $query->where('clasificacion', $clasificacion);
    }

    public function scopeBuscar($query, $busqueda)
    {
        return $query->where(function($q) use ($busqueda) {
            $q->where('codigo', 'like', "%{$busqueda}%")
              ->orWhere('nombre_completo', 'like', "%{$busqueda}%")
              ->orWhere('razon_social', 'like', "%{$busqueda}%")
              ->orWhere('email', 'like', "%{$busqueda}%")
              ->orWhere('rfc', 'like', "%{$busqueda}%");
        });
    }

    // Accessors
    public function getNombreDisplayAttribute(): string
    {
        return $this->tipo === 'empresa' 
            ? ($this->razon_social ?? $this->nombre_completo)
            : $this->nombre_completo;
    }

    public function getEstadoBadgeAttribute(): string
    {
        return match($this->estado) {
            'activo' => 'success',
            'inactivo' => 'secondary',
            'suspendido' => 'danger',
            default => 'secondary'
        };
    }

    public function getClasificacionColorAttribute(): string
    {
        return match($this->clasificacion) {
            'A' => 'success',
            'B' => 'primary',
            'C' => 'warning',
            'D' => 'danger',
            default => 'secondary'
        };
    }

    // Métodos de negocio
    public function tieneCreditoDisponible(float $monto): bool
    {
        $disponible = $this->limite_credito - $this->saldo_pendiente;
        return $disponible >= $monto;
    }

    public function actualizarSaldo(float $monto): void
    {
        $this->increment('saldo_pendiente', $monto);
    }

    public function registrarCompra(float $monto): void
    {
        $this->increment('total_compras', $monto);
        $this->increment('total_ordenes');
    }
}