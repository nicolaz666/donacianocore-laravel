<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    use PaginatesLikeDrf;

    public function index(Request $request)
    {
        return $this->paginated(Producto::with('categoria', 'imagenes'), ProductoResource::class, $request);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tipo' => ['required', 'string', 'max:255'],
            'modelo' => ['required', 'string', 'max:255'],
            'precio' => ['required', 'numeric'],
            'colorPrincipal' => ['required', 'string', 'max:255'],
            'colorTejido' => ['required', 'string', 'max:50'],
            'colorCordon1' => ['nullable', 'string', 'max:255'],
            'colorCordon2' => ['nullable', 'string', 'max:255'],
            'colorSogaRienda' => ['nullable', 'string', 'max:255'],
            'colorManzanos' => ['nullable', 'string', 'max:255'],
            'colorCoronas' => ['nullable', 'string', 'max:255'],
            'observaciones' => ['nullable', 'string'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
        ]);

        $producto = Producto::create([
            ...$data,
            'categoria_id' => $data['categoria_id'],
        ]);

        return new ProductoResource($producto->load('categoria', 'imagenes'));
    }

    public function show(Producto $producto)
    {
        return new ProductoResource($producto->load('categoria', 'imagenes'));
    }

    public function update(Request $request, Producto $producto)
    {
        $data = $request->validate([
            'tipo' => ['sometimes', 'required', 'string', 'max:255'],
            'modelo' => ['sometimes', 'required', 'string', 'max:255'],
            'precio' => ['sometimes', 'required', 'numeric'],
            'colorPrincipal' => ['sometimes', 'required', 'string', 'max:255'],
            'colorTejido' => ['sometimes', 'required', 'string', 'max:50'],
            'colorCordon1' => ['nullable', 'string', 'max:255'],
            'colorCordon2' => ['nullable', 'string', 'max:255'],
            'colorSogaRienda' => ['nullable', 'string', 'max:255'],
            'colorManzanos' => ['nullable', 'string', 'max:255'],
            'colorCoronas' => ['nullable', 'string', 'max:255'],
            'observaciones' => ['nullable', 'string'],
            'categoria_id' => ['sometimes', 'required', 'integer', 'exists:categorias,id'],
        ]);

        $producto->update($data);

        return new ProductoResource($producto->load('categoria', 'imagenes'));
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();

        return response()->noContent();
    }
}
