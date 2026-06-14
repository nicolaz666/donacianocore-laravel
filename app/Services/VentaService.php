<?php

namespace App\Services;

use App\Models\Cliente;
use App\Models\DetalleVenta;
use App\Models\UnidadProducto;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class VentaService
{
    /**
     * Crea una venta completa con sus detalles en una sola transacción.
     *
     * @param  array<int, array{producto: \App\Models\Producto, cantidad: int, unidad?: ?UnidadProducto}>  $detalles
     */
    public static function crearVenta(Cliente $cliente, $fechaEntregaEstimada, array $detalles, string $comentarios = ''): Venta
    {
        if (empty($detalles)) {
            throw ValidationException::withMessages([
                'detalles' => 'La venta debe tener al menos un detalle.',
            ]);
        }

        $total = '0';
        foreach ($detalles as $detalle) {
            $cantidad = $detalle['cantidad'] ?? 0;
            if ($cantidad <= 0) {
                throw ValidationException::withMessages([
                    'detalles' => "La cantidad para {$detalle['producto']->tipo} debe ser mayor a 0.",
                ]);
            }

            $unidad = $detalle['unidad'] ?? null;
            if ($unidad && $unidad->estado !== 'disponible') {
                throw ValidationException::withMessages([
                    'detalles' => "La unidad {$unidad->numeroSerie} no está disponible (estado actual: {$unidad->estado}).",
                ]);
            }

            $total = bcadd($total, bcmul((string) $detalle['producto']->precio, (string) $cantidad, 2), 2);
        }

        return DB::transaction(function () use ($cliente, $fechaEntregaEstimada, $detalles, $comentarios, $total) {
            $venta = Venta::create([
                'cliente_id' => $cliente->id,
                'total' => $total,
                'fecha_entrega_estimada' => $fechaEntregaEstimada,
                'comentarios' => $comentarios,
            ]);

            foreach ($detalles as $detalle) {
                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $detalle['producto']->id,
                    'cantidad' => $detalle['cantidad'],
                    'unidad_id' => $detalle['unidad']->id ?? null,
                ]);
            }

            Log::info("Venta {$venta->id} creada para cliente {$cliente->id}. Total: {$total}. Líneas: ".count($detalles));

            return $venta;
        });
    }

    /**
     * Registra un abono sobre una venta y actualiza su estado de pago.
     */
    public static function registrarAbono(Venta $venta, string $monto, string $metodoPago = '', string $comentario = '')
    {
        if (bccomp($monto, '0', 2) <= 0) {
            throw ValidationException::withMessages([
                'monto_abonado' => 'El monto del abono debe ser mayor a 0.',
            ]);
        }

        if ($venta->estado === 'cancelado') {
            throw ValidationException::withMessages([
                'venta' => "No se puede abonar a la venta {$venta->id} porque está cancelada.",
            ]);
        }

        return DB::transaction(function () use ($venta, $monto, $metodoPago, $comentario) {
            $abono = $venta->abonos()->create([
                'monto_abonado' => $monto,
                'metodo_pago' => $metodoPago,
                'comentario' => $comentario,
            ]);

            $venta->marcarPagado();

            Log::info("Abono {$abono->id} registrado en venta {$venta->id}. Monto: {$monto}. Método: {$metodoPago}. Pagado: ".($venta->is_pagado ? 'true' : 'false'));

            return $abono;
        });
    }

    /**
     * Cancela una venta y libera las unidades de producto asociadas.
     */
    public static function cancelarVenta(Venta $venta, string $motivo): Venta
    {
        if (in_array($venta->estado, ['cancelado', 'entregado'], true)) {
            throw ValidationException::withMessages([
                'estado' => "No se puede cancelar una venta en estado '{$venta->estado}'.",
            ]);
        }

        return DB::transaction(function () use ($venta, $motivo) {
            $unidadesLiberadas = UnidadProducto::where('venta_id', $venta->id)->where('estado', 'vendido');
            $countLiberadas = $unidadesLiberadas->count();
            $unidadesLiberadas->update(['estado' => 'disponible', 'venta_id' => null]);

            $venta->cancelarVenta($motivo);

            Log::info("Venta {$venta->id} cancelada. Motivo: {$motivo}. Unidades liberadas: {$countLiberadas}");

            return $venta;
        });
    }
}
