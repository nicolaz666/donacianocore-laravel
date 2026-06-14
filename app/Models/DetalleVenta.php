<?php

namespace App\Models;

use App\Observers\DetalleVentaObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy(DetalleVentaObserver::class)]
class DetalleVenta extends Model
{
    protected $table = 'detalle_ventas';

    public $timestamps = false;

    protected $fillable = ['venta_id', 'producto_id', 'cantidad', 'unidad_id'];

    protected $casts = [
        'cantidad' => 'integer',
    ];

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class);
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function unidad(): BelongsTo
    {
        return $this->belongsTo(UnidadProducto::class, 'unidad_id');
    }

    public function __toString(): string
    {
        return "Detalle de Venta {$this->id} - Producto: {$this->producto->tipo} - Cantidad: {$this->cantidad}";
    }
}
