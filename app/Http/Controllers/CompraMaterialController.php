<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\CompraMaterialResource;
use App\Models\CompraMaterial;
use Illuminate\Http\Request;

class CompraMaterialController extends Controller
{
    use PaginatesLikeDrf;

    public function index(Request $request)
    {
        return $this->paginated(CompraMaterial::with('proveedor'), CompraMaterialResource::class, $request);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'total' => ['required', 'numeric'],
            'fecha' => ['nullable', 'date'],
            'proveedor' => ['required', 'integer', 'exists:proveedores,id'],
        ]);

        $compra = CompraMaterial::create([
            'total' => $data['total'],
            'fecha' => $data['fecha'] ?? now(),
            'proveedor_id' => $data['proveedor'],
        ]);

        return new CompraMaterialResource($compra->load('proveedor'));
    }

    public function show(CompraMaterial $compra)
    {
        return new CompraMaterialResource($compra->load('proveedor'));
    }

    public function update(Request $request, CompraMaterial $compra)
    {
        $data = $request->validate([
            'total' => ['sometimes', 'required', 'numeric'],
            'fecha' => ['sometimes', 'required', 'date'],
            'proveedor' => ['sometimes', 'required', 'integer', 'exists:proveedores,id'],
        ]);

        if (array_key_exists('proveedor', $data)) {
            $data['proveedor_id'] = $data['proveedor'];
            unset($data['proveedor']);
        }

        $compra->update($data);

        return new CompraMaterialResource($compra->load('proveedor'));
    }

    public function destroy(CompraMaterial $compra)
    {
        $compra->delete();

        return response()->noContent();
    }
}
