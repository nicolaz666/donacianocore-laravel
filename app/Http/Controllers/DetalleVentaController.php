<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\DetalleVentaResource;
use App\Models\DetalleVenta;
use Illuminate\Http\Request;

class DetalleVentaController extends Controller
{
    use PaginatesLikeDrf;

    public function index(Request $request)
    {
        return $this->paginated(
            DetalleVenta::with('producto.categoria', 'producto.imagenes'),
            DetalleVentaResource::class,
            $request
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'venta' => ['required', 'integer', 'exists:ventas,id'],
            'producto_id' => ['required', 'integer', 'exists:productos,id'],
            'cantidad' => ['required', 'integer'],
            'unidad_id' => ['nullable', 'integer', 'exists:unidad_productos,id'],
        ]);

        $detalle = DetalleVenta::create([
            'venta_id' => $data['venta'],
            'producto_id' => $data['producto_id'],
            'cantidad' => $data['cantidad'],
            'unidad_id' => $data['unidad_id'] ?? null,
        ]);

        return new DetalleVentaResource($detalle->load('producto.categoria', 'producto.imagenes'));
    }

    public function show(DetalleVenta $detalleVenta)
    {
        return new DetalleVentaResource($detalleVenta->load('producto.categoria', 'producto.imagenes'));
    }

    public function update(Request $request, DetalleVenta $detalleVenta)
    {
        $data = $request->validate([
            'venta' => ['sometimes', 'required', 'integer', 'exists:ventas,id'],
            'producto_id' => ['sometimes', 'required', 'integer', 'exists:productos,id'],
            'cantidad' => ['sometimes', 'required', 'integer'],
            'unidad_id' => ['nullable', 'integer', 'exists:unidad_productos,id'],
        ]);

        if (array_key_exists('venta', $data)) {
            $data['venta_id'] = $data['venta'];
            unset($data['venta']);
        }

        $detalleVenta->update($data);

        return new DetalleVentaResource($detalleVenta->load('producto.categoria', 'producto.imagenes'));
    }

    public function destroy(DetalleVenta $detalleVenta)
    {
        $detalleVenta->delete();

        return response()->noContent();
    }
}
