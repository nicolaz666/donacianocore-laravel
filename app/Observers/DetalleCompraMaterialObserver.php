<?php

namespace App\Observers;

use App\Models\DetalleCompraMaterial;
use Illuminate\Support\Facades\Log;

class DetalleCompraMaterialObserver
{
    /**
     * Actualiza el stock del material cuando se crea un detalle de compra.
     */
    public function created(DetalleCompraMaterial $detalle): void
    {
        $detalle->material->increment('stock', $detalle->cantidad);

        Log::info("Stock actualizado: {$detalle->material->descripcion} (+{$detalle->cantidad})");
    }
}
