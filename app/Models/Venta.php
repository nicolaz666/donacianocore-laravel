<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Log;

class Venta extends Model
{
    protected $table = 'ventas';

    public $timestamps = false;

    protected $fillable = [
        'total', 'fecha_venta', 'fecha_entrega_estimada', 'fecha_entrega_real',
        'estado', 'is_pagado', 'fecha_cancelacion', 'motivo_cancelacion',
        'comentarios', 'cliente_id',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'fecha_venta' => 'datetime',
        'fecha_entrega_estimada' => 'datetime',
        'fecha_entrega_real' => 'datetime',
        'fecha_cancelacion' => 'datetime',
        'is_pagado' => 'boolean',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function abonos(): HasMany
    {
        return $this->hasMany(Abono::class);
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleVenta::class);
    }

    public function unidades(): HasMany
    {
        return $this->hasMany(UnidadProducto::class, 'venta_id');
    }

    /**
     * Calcula el total abonado con una sola query SQL (suma agregada).
     */
    public function totalAbonado(): string
    {
        return (string) ($this->abonos()->sum('monto_abonado') ?: 0);
    }

    public function getDebeAttribute(): string
    {
        $debe = bcsub((string) $this->total, $this->totalAbonado(), 2);

        return bccomp($debe, '0', 2) === -1 ? '0.00' : $debe;
    }

    /**
     * Actualiza is_pagado según el total de abonos.
     * NO modifica el estado del flujo de la venta.
     */
    public function marcarPagado(): void
    {
        $totalAbonado = $this->totalAbonado();
        $nuevoIsPagado = bccomp($totalAbonado, (string) $this->total, 2) >= 0
            && bccomp($totalAbonado, '0', 2) === 1;

        if ($this->is_pagado !== $nuevoIsPagado) {
            $this->is_pagado = $nuevoIsPagado;
            $this->save();

            Log::info("Venta {$this->id}: is_pagado actualizado a {$nuevoIsPagado} (abonado: {$totalAbonado} / total: {$this->total})");
        }
    }

    /**
     * Cancela la venta y almacena la fecha y el motivo de cancelación.
     */
    public function cancelarVenta(string $motivo): void
    {
        $this->estado = 'cancelado';
        $this->fecha_cancelacion = now();
        $this->motivo_cancelacion = $motivo;
        $this->save();

        Log::info("Venta {$this->id} cancelada. Motivo: {$motivo}");
    }
}
