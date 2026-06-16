<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\UnidadProductoResource;
use App\Models\UnidadProducto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UnidadProductoController extends Controller
{
    use PaginatesLikeDrf;

    public function index(Request $request)
    {
        return $this->paginated(
            UnidadProducto::with('producto.categoria', 'producto.imagenes', 'venta.cliente'),
            UnidadProductoResource::class,
            $request
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'producto' => ['required', 'integer', 'exists:productos,id'],
            'venta' => ['nullable', 'integer', 'exists:ventas,id'],
            'estado' => ['required', Rule::in(['disponible', 'vendido', 'reparacion'])],
        ]);

        $unidad = UnidadProducto::create([
            'producto_id' => $data['producto'],
            'venta_id' => $data['venta'] ?? null,
            'estado' => $data['estado'],
        ]);

        return new UnidadProductoResource($unidad->load('producto.categoria', 'producto.imagenes', 'venta.cliente'));
    }

    public function show(UnidadProducto $unidadproducto)
    {
        return new UnidadProductoResource($unidadproducto->load('producto.categoria', 'producto.imagenes', 'venta.cliente'));
    }

    public function update(Request $request, UnidadProducto $unidadproducto)
    {
        $data = $request->validate([
            'producto' => ['sometimes', 'required', 'integer', 'exists:productos,id'],
            'venta' => ['nullable', 'integer', 'exists:ventas,id'],
            'estado' => ['sometimes', 'required', Rule::in(['disponible', 'vendido', 'reparacion'])],
        ]);

        if (array_key_exists('producto', $data)) {
            $unidadproducto->producto_id = $data['producto'];
        }
        if (array_key_exists('venta', $data)) {
            $unidadproducto->venta_id = $data['venta'];
        }
        if (array_key_exists('estado', $data)) {
            $unidadproducto->estado = $data['estado'];
        }

        $unidadproducto->save();

        return new UnidadProductoResource($unidadproducto->load('producto.categoria', 'producto.imagenes', 'venta.cliente'));
    }

    public function cambiarEstado(Request $request, UnidadProducto $unidadproducto)
    {
        $nuevoEstado = $request->input('estado');

        if ($nuevoEstado) {
            $unidadproducto->estado = $nuevoEstado;
            $unidadproducto->save();

            return new UnidadProductoResource($unidadproducto->load('producto.categoria', 'producto.imagenes', 'venta.cliente'));
        }

        return response()->json(['error' => 'Estado no proporcionado'], 400);
    }

    public function destroy(UnidadProducto $unidadproducto)
    {
        $unidadproducto->delete();

        return response()->noContent();
    }
}
