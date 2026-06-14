<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\DetalleCompraMaterialResource;
use App\Models\DetalleCompraMaterial;
use Illuminate\Http\Request;

class DetalleCompraMaterialController extends Controller
{
    use PaginatesLikeDrf;

    public function index(Request $request)
    {
        return $this->paginated(DetalleCompraMaterial::query(), DetalleCompraMaterialResource::class, $request);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'material' => ['required', 'integer', 'exists:materiales,id'],
            'cantidad' => ['required', 'integer'],
            'compra' => ['required', 'integer', 'exists:compra_materiales,id'],
        ]);

        $detalle = DetalleCompraMaterial::create([
            'material_id' => $data['material'],
            'cantidad' => $data['cantidad'],
            'compra_id' => $data['compra'],
        ]);

        return new DetalleCompraMaterialResource($detalle);
    }

    public function show(DetalleCompraMaterial $detalleCompra)
    {
        return new DetalleCompraMaterialResource($detalleCompra);
    }

    public function update(Request $request, DetalleCompraMaterial $detalleCompra)
    {
        $data = $request->validate([
            'material' => ['sometimes', 'required', 'integer', 'exists:materiales,id'],
            'cantidad' => ['sometimes', 'required', 'integer'],
            'compra' => ['sometimes', 'required', 'integer', 'exists:compra_materiales,id'],
        ]);

        if (array_key_exists('material', $data)) {
            $data['material_id'] = $data['material'];
            unset($data['material']);
        }
        if (array_key_exists('compra', $data)) {
            $data['compra_id'] = $data['compra'];
            unset($data['compra']);
        }

        $detalleCompra->update($data);

        return new DetalleCompraMaterialResource($detalleCompra);
    }

    public function destroy(DetalleCompraMaterial $detalleCompra)
    {
        $detalleCompra->delete();

        return response()->noContent();
    }
}
