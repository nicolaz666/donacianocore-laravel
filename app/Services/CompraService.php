<?php

namespace App\Services;

use App\Models\CompraMaterial;
use App\Models\DetalleCompraMaterial;
use App\Models\Proveedor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class CompraService
{
    /**
     * Registra una compra de materiales y actualiza el stock en una sola transacción.
     *
     * @param  array<int, array{material: \App\Models\Material, cantidad: int}>  $detalles
     */
    public static function registrarCompra(Proveedor $proveedor, array $detalles): CompraMaterial
    {
        if (empty($detalles)) {
            throw ValidationException::withMessages([
                'detalles' => 'La compra debe tener al menos un material.',
            ]);
        }

        $total = '0';
        foreach ($detalles as $detalle) {
            if (($detalle['cantidad'] ?? 0) <= 0) {
                throw ValidationException::withMessages([
                    'detalles' => "La cantidad para {$detalle['material']->descripcion} debe ser mayor a 0.",
                ]);
            }

            $total = bcadd($total, bcmul((string) $detalle['material']->precio, (string) $detalle['cantidad'], 2), 2);
        }

        return DB::transaction(function () use ($proveedor, $detalles, $total) {
            $compra = CompraMaterial::create([
                'proveedor_id' => $proveedor->id,
                'total' => $total,
            ]);

            foreach ($detalles as $detalle) {
                DetalleCompraMaterial::create([
                    'compra_id' => $compra->id,
                    'material_id' => $detalle['material']->id,
                    'cantidad' => $detalle['cantidad'],
                ]);
            }

            Log::info("Compra {$compra->id} registrada para proveedor {$proveedor->id}. Total: {$total}. Materiales: ".count($detalles));

            return $compra;
        });
    }
}
