<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\VentaResource;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\UnidadProducto;
use App\Models\Venta;
use App\Services\VentaService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class VentaController extends Controller
{
    use PaginatesLikeDrf;

    public function index(Request $request)
    {
        return $this->paginated(
            Venta::with('cliente.direcciones', 'abonos', 'detalles.producto.categoria', 'detalles.producto.imagenes'),
            VentaResource::class,
            $request
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'fecha_entrega_estimada' => ['required', 'date'],
            'comentarios' => ['nullable', 'string'],
            'productos' => ['required', 'array', 'min:1'],
            'productos.*.producto_id' => ['required', 'integer', 'exists:productos,id'],
            'productos.*.cantidad' => ['required', 'integer'],
            'productos.*.unidad_id' => ['nullable', 'integer', 'exists:unidad_productos,id'],
        ]);

        $cliente = Cliente::findOrFail($data['cliente_id']);

        $detalles = [];
        foreach ($data['productos'] as $productoData) {
            $detalle = [
                'producto' => Producto::findOrFail($productoData['producto_id']),
                'cantidad' => $productoData['cantidad'],
            ];

            if (! empty($productoData['unidad_id'])) {
                $detalle['unidad'] = UnidadProducto::findOrFail($productoData['unidad_id']);
            }

            $detalles[] = $detalle;
        }

        $venta = VentaService::crearVenta(
            $cliente,
            $data['fecha_entrega_estimada'],
            $detalles,
            $data['comentarios'] ?? ''
        );

        return new VentaResource($venta->refresh()->load('cliente.direcciones', 'abonos', 'detalles.producto.categoria', 'detalles.producto.imagenes'));
    }

    public function show(Venta $venta)
    {
        return new VentaResource($venta->load('cliente.direcciones', 'abonos', 'detalles.producto.categoria', 'detalles.producto.imagenes'));
    }

    public function update(Request $request, Venta $venta)
    {
        $data = $request->validate([
            'cliente_id' => ['sometimes', 'required', 'integer', 'exists:clientes,id'],
            'total' => ['sometimes', 'required', 'numeric'],
            'fecha_venta' => ['sometimes', 'required', 'date'],
            'fecha_entrega_estimada' => ['sometimes', 'required', 'date'],
            'fecha_entrega_real' => ['nullable', 'date'],
            'estado' => ['sometimes', 'required', Rule::in(['pendiente', 'en_proceso', 'entregado', 'cancelado'])],
            'is_pagado' => ['sometimes', 'boolean'],
            'fecha_cancelacion' => ['nullable', 'date'],
            'motivo_cancelacion' => ['nullable', 'string'],
            'comentarios' => ['nullable', 'string'],
        ]);

        $venta->update($data);

        return new VentaResource($venta->load('cliente.direcciones', 'abonos', 'detalles.producto.categoria', 'detalles.producto.imagenes'));
    }

    public function destroy(Venta $venta)
    {
        $venta->delete();

        return response()->noContent();
    }
}
