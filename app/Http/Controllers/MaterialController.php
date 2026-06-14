<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\MaterialResource;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    use PaginatesLikeDrf;

    public function index(Request $request)
    {
        return $this->paginated(Material::query(), MaterialResource::class, $request);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'descripcion' => ['required', 'string', 'max:255'],
            'color' => ['required', 'string', 'max:50'],
            'precio' => ['required', 'numeric'],
            'stock' => ['required', 'integer'],
            'categoria' => ['required', 'integer', 'exists:categorias,id'],
        ]);

        $material = Material::create([
            ...$data,
            'categoria_id' => $data['categoria'],
        ]);

        return new MaterialResource($material);
    }

    public function show(Material $material)
    {
        return new MaterialResource($material);
    }

    public function update(Request $request, Material $material)
    {
        $data = $request->validate([
            'descripcion' => ['sometimes', 'required', 'string', 'max:255'],
            'color' => ['sometimes', 'required', 'string', 'max:50'],
            'precio' => ['sometimes', 'required', 'numeric'],
            'stock' => ['sometimes', 'required', 'integer'],
            'categoria' => ['sometimes', 'required', 'integer', 'exists:categorias,id'],
        ]);

        if (array_key_exists('categoria', $data)) {
            $data['categoria_id'] = $data['categoria'];
            unset($data['categoria']);
        }

        $material->update($data);

        return new MaterialResource($material);
    }

    public function destroy(Material $material)
    {
        $material->delete();

        return response()->noContent();
    }
}
