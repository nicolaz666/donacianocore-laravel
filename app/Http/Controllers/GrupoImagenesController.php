<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\NormalizesBooleanInput;
use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\GrupoImagenesResource;
use App\Models\GrupoImagenes;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;

class GrupoImagenesController extends Controller
{
    use PaginatesLikeDrf, NormalizesBooleanInput;

    public function __construct(protected CloudinaryService $cloudinary)
    {
    }

    public function index(Request $request)
    {
        $query = GrupoImagenes::query();

        if ($productoId = $request->query('producto_id')) {
            $query->where('producto_id', $productoId);
        }

        return $this->paginated($query, GrupoImagenesResource::class, $request);
    }

    public function store(Request $request)
    {
        $this->normalizeBooleanInput($request, 'es_principal');

        $data = $request->validate([
            'producto' => ['required', 'integer', 'exists:productos,id'],
            'imagen' => ['required', 'file', 'image'],
            'es_principal' => ['sometimes', 'boolean'],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ]);

        $imagenUrl = $this->cloudinary->upload($request->file('imagen'), 'productos');

        $grupoImagen = GrupoImagenes::create([
            'producto_id' => $data['producto'],
            'imagen' => $imagenUrl,
            'es_principal' => $data['es_principal'] ?? false,
            'descripcion' => $data['descripcion'] ?? null,
        ]);

        return new GrupoImagenesResource($grupoImagen);
    }

    public function show(GrupoImagenes $grupoImagen)
    {
        return new GrupoImagenesResource($grupoImagen);
    }

    public function update(Request $request, GrupoImagenes $grupoImagen)
    {
        $this->normalizeBooleanInput($request, 'es_principal');

        $data = $request->validate([
            'producto' => ['sometimes', 'required', 'integer', 'exists:productos,id'],
            'imagen' => ['sometimes', 'file', 'image'],
            'es_principal' => ['sometimes', 'boolean'],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ]);

        if (array_key_exists('producto', $data)) {
            $grupoImagen->producto_id = $data['producto'];
            unset($data['producto']);
        }

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $this->cloudinary->upload($request->file('imagen'), 'productos');
        }

        $grupoImagen->fill($data);
        $grupoImagen->save();

        return new GrupoImagenesResource($grupoImagen);
    }

    public function marcarPrincipal(GrupoImagenes $grupoImagen)
    {
        $grupoImagen->es_principal = true;
        $grupoImagen->save();

        return new GrupoImagenesResource($grupoImagen);
    }

    public function destroy(GrupoImagenes $grupoImagen)
    {
        $grupoImagen->delete();

        return response()->noContent();
    }
}
