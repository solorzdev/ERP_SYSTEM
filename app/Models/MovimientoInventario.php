<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo MovimientoInventario
 * 
 * Registra todos los movimientos de entrada y salida de productos.
 * Proporciona trazabilidad completa del inventario.
 * 
 * @property int $id
 * @property int $producto_id
 * @property string $tipo (entrada|salida)
 * @property float $cantidad
 * @property float $stock_anterior
 * @property float $stock_nuevo
 * @property string $motivo
 * @property string|null $observaciones
 * @property string|null $documento_referencia
 * @property int $user_id
 * @property \Carbon\Carbon $fecha_movimiento
 */
class MovimientoInventario extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla en la base de datos
     */
    protected $table = 'movimientos_inventario';

    /**
     * Atributos asignables en masa
     */
    protected $fillable = [
        'producto_id',
        'tipo',
        'cantidad',
        'stock_anterior',
        'stock_nuevo',
        'motivo',
        'observaciones',
        'documento_referencia',
        'user_id',
        'fecha_movimiento',
    ];

    /**
     * Atributos que deben ser casteados
     */
    protected function casts(): array
    {
        return [
            'cantidad' => 'decimal:2',
            'stock_anterior' => 'decimal:2',
            'stock_nuevo' => 'decimal:2',
            'fecha_movimiento' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Relación: Un movimiento pertenece a un producto
     */
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    /**
     * Relación: Un movimiento es realizado por un usuario
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope: Filtrar por tipo de movimiento
     */
    public function scopeTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    /**
     * Scope: Movimientos de un producto específico
     */
    public function scopeProducto($query, $productoId)
    {
        return $query->where('producto_id', $productoId);
    }

    /**
     * Scope: Movimientos en un rango de fechas
     */
    public function scopeEntreFechas($query, $fechaInicio, $fechaFin)
    {
        return $query->whereBetween('fecha_movimiento', [$fechaInicio, $fechaFin]);
    }

    /**
     * Accessor: Obtener el icono según el tipo de movimiento
     */
    public function getIconoAttribute()
    {
        return $this->tipo === 'entrada' 
            ? '<svg class="w-5 h-5 text-green-500">...</svg>' 
            : '<svg class="w-5 h-5 text-red-500">...</svg>';
    }
}