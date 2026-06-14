<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\ModeloProductoResource;
use App\Models\ModeloProducto;
use Illuminate\Http\Request;

class ModeloProductoController extends Controller
{
    use PaginatesLikeDrf;

    public function index(Request $request)
    {
        return $this->paginated(ModeloProducto::query()->orderBy('nombre'), ModeloProductoResource::class, $request);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'unique:modelos_producto,nombre'],
        ]);

        $modeloProducto = ModeloProducto::create($data);

        return new ModeloProductoResource($modeloProducto);
    }

    public function show(ModeloProducto $modeloProducto)
    {
        return new ModeloProductoResource($modeloProducto);
    }
}
