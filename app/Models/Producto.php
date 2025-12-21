<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Modelo Producto
 * 
 * Representa un producto en el inventario con control de stock,
 * precios y relación con categorías.
 * 
 * @property int $id
 * @property string $codigo
 * @property string $nombre
 * @property string|null $descripcion
 * @property int $categoria_id
 * @property float $stock_actual
 * @property float $stock_minimo
 * @property float $stock_maximo
 * @property string $unidad_medida
 * @property float $precio_compra
 * @property float $precio_venta
 * @property string|null $ubicacion
 * @property \Carbon\Carbon|null $fecha_vencimiento
 * @property bool $activo
 */
class Producto extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nombre de la tabla en la base de datos
     */
    protected $table = 'productos';

    /**
     * Atributos asignables en masa
     */
    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'categoria_id',
        'stock_actual',
        'stock_minimo',
        'stock_maximo',
        'unidad_medida',
        'precio_compra',
        'precio_venta',
        'ubicacion',
        'fecha_vencimiento',
        'activo',
        'created_by',
        'updated_by',
    ];

    /**
     * Atributos que deben ser casteados
     */
    protected function casts(): array
    {
        return [
            'stock_actual' => 'decimal:2',
            'stock_minimo' => 'decimal:2',
            'stock_maximo' => 'decimal:2',
            'precio_compra' => 'decimal:2',
            'precio_venta' => 'decimal:2',
            'fecha_vencimiento' => 'date',
            'activo' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Relación: Un producto pertenece a una categoría
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    /**
     * Relación: Un producto tiene muchos movimientos
     */
    public function movimientos()
    {
        return $this->hasMany(MovimientoInventario::class, 'producto_id');
    }

    /**
     * Relación: Usuario que creó el producto
     */
    public function creador()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relación: Usuario que actualizó el producto
     */
    public function actualizador()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope: Filtrar solo productos activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Scope: Productos con stock bajo (menor al mínimo)
     */
    public function scopeStockBajo($query)
    {
        return $query->whereRaw('stock_actual < stock_minimo');
    }

    /**
     * Scope: Productos con stock crítico (menor o igual al 50% del mínimo)
     */
    public function scopeStockCritico($query)
    {
        return $query->whereRaw('stock_actual <= (stock_minimo * 0.5)');
    }

    /**
     * Scope: Buscar por nombre, código o descripción
     */
    public function scopeBuscar($query, $termino)
    {
        return $query->where(function($q) use ($termino) {
            $q->where('nombre', 'like', "%{$termino}%")
              ->orWhere('codigo', 'like', "%{$termino}%")
              ->orWhere('descripcion', 'like', "%{$termino}%");
        });
    }

    /**
     * Scope: Filtrar por categoría
     */
    public function scopePorCategoria($query, $categoriaId)
    {
        return $query->where('categoria_id', $categoriaId);
    }

    /**
     * Accessor: Verificar si el stock está bajo
     */
    public function getStockBajoAttribute()
    {
        return $this->stock_actual < $this->stock_minimo;
    }

    /**
     * Accessor: Verificar si el stock está crítico
     */
    public function getStockCriticoAttribute()
    {
        return $this->stock_actual <= ($this->stock_minimo * 0.5);
    }

    /**
     * Accessor: Calcular el margen de ganancia
     */
    public function getMargenGananciaAttribute()
    {
        if ($this->precio_compra == 0) return 0;
        return (($this->precio_venta - $this->precio_compra) / $this->precio_compra) * 100;
    }

    /**
     * Accessor: Obtener el estado del stock
     */
    public function getEstadoStockAttribute()
    {
        if ($this->stock_critico) {
            return ['estado' => 'critico', 'clase' => 'danger', 'texto' => 'Crítico'];
        } elseif ($this->stock_bajo) {
            return ['estado' => 'bajo', 'clase' => 'warning', 'texto' => 'Bajo'];
        } else {
            return ['estado' => 'normal', 'clase' => 'success', 'texto' => 'Normal'];
        }
    }

    /**
     * Accessor: Valor total del inventario de este producto
     */
    public function getValorInventarioAttribute()
    {
        return $this->stock_actual * $this->precio_compra;
    }
}