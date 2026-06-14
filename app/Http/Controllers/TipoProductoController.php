<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\TipoProductoResource;
use App\Models\TipoProducto;
use Illuminate\Http\Request;

class TipoProductoController extends Controller
{
    use PaginatesLikeDrf;

    public function index(Request $request)
    {
        return $this->paginated(TipoProducto::query()->orderBy('nombre'), TipoProductoResource::class, $request);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'unique:tipos_producto,nombre'],
        ]);

        $tipoProducto = TipoProducto::create($data);

        return new TipoProductoResource($tipoProducto);
    }

    public function show(TipoProducto $tipoProducto)
    {
        return new TipoProductoResource($tipoProducto);
    }
}
