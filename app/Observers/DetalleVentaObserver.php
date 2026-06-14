<?php

namespace App\Observers;

use App\Models\DetalleVenta;
use App\Models\UnidadProducto;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DetalleVentaObserver
{
    /**
     * Maneja dos casos:
     * 1. Venta de unidad específica: actualiza la unidad existente a 'vendido'.
     * 2. Venta por plantilla: crea N unidades nuevas con estado 'vendido'.
     */
    public function created(DetalleVenta $detalle): void
    {
        if ($detalle->unidad_id) {
            $unidad = $detalle->unidad;
            $unidad->estado = 'vendido';
            $unidad->venta_id = $detalle->venta_id;
            $unidad->save();

            Log::info("Unidad {$unidad->numeroSerie} actualizada a 'vendido'");

            return;
        }

        $seriesCreadas = [];

        DB::transaction(function () use ($detalle, &$seriesCreadas) {
            for ($i = 0; $i < $detalle->cantidad; $i++) {
                $unidad = UnidadProducto::create([
                    'producto_id' => $detalle->producto_id,
                    'venta_id' => $detalle->venta_id,
                    'estado' => 'vendido',
                ]);
                $seriesCreadas[] = $unidad->numeroSerie;
            }
        });

        Log::info("Creadas {$detalle->cantidad} unidades para producto {$detalle->producto_id}. Series: ".implode(', ', $seriesCreadas));
    }

    /**
     * Elimina las UnidadProducto asociadas cuando se borra un DetalleVenta.
     */
    public function deleted(DetalleVenta $detalle): void
    {
        $unidades = UnidadProducto::where('producto_id', $detalle->producto_id)
            ->where('venta_id', $detalle->venta_id);

        $count = $unidades->count();
        $unidades->delete();

        Log::info("Eliminadas {$count} unidades para DetalleVenta {$detalle->id}");
    }
}
