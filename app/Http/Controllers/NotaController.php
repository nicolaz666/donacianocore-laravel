<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\NotaResource;
use App\Models\Nota;
use Illuminate\Http\Request;

class NotaController extends Controller
{
    use PaginatesLikeDrf;

    public function index(Request $request)
    {
        $query = Nota::with('imagenes')->orderByDesc('fecha_publicacion');

        if (! ($request->user('api'))) {
            $query->where('publicado', true);
        }

        return $this->paginated($query, NotaResource::class, $request);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'contenido' => ['required', 'string'],
            'publicado' => ['sometimes', 'boolean'],
            'fecha_publicacion' => ['nullable', 'date'],
        ]);

        if (! $request->has('publicado')) {
            unset($data['publicado']);
        }

        $nota = Nota::create($data);

        return new NotaResource($nota->refresh()->load('imagenes'));
    }

    public function show(Nota $nota)
    {
        return new NotaResource($nota->load('imagenes'));
    }

    public function update(Request $request, Nota $nota)
    {
        $data = $request->validate([
            'titulo' => ['sometimes', 'required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'contenido' => ['sometimes', 'required', 'string'],
            'publicado' => ['sometimes', 'boolean'],
            'fecha_publicacion' => ['sometimes', 'required', 'date'],
        ]);

        $nota->update($data);

        return new NotaResource($nota->load('imagenes'));
    }

    public function destroy(Nota $nota)
    {
        $nota->delete();

        return response()->noContent();
    }
}
