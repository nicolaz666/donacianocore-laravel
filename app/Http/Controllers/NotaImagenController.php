<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\NormalizesBooleanInput;
use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\NotaImagenResource;
use App\Models\Nota;
use App\Models\NotaImagen;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class NotaImagenController extends Controller
{
    use PaginatesLikeDrf, NormalizesBooleanInput;

    public function __construct(protected CloudinaryService $cloudinary)
    {
    }

    public function index(Request $request)
    {
        $query = NotaImagen::query();

        if ($notaId = $request->query('nota_id')) {
            $query->where('nota_id', $notaId);
        }

        return $this->paginated($query, NotaImagenResource::class, $request);
    }

    public function store(Request $request)
    {
        $this->normalizeBooleanInput($request, 'es_principal');

        $data = $request->validate([
            'nota' => ['required', 'integer', 'exists:notas,id'],
            'imagen' => ['required', 'file', 'image'],
            'es_principal' => ['sometimes', 'boolean'],
            'orden' => ['sometimes', 'integer', 'min:0'],
        ]);

        $nota = Nota::findOrFail($data['nota']);

        if ($nota->imagenes()->count() >= 3) {
            throw ValidationException::withMessages([
                'nota' => 'Una nota admite máximo 3 imágenes.',
            ]);
        }

        $imagenUrl = $this->cloudinary->upload($request->file('imagen'), 'notas');

        $notaImagen = NotaImagen::create([
            'nota_id' => $nota->id,
            'imagen' => $imagenUrl,
            'es_principal' => $data['es_principal'] ?? false,
            'orden' => $data['orden'] ?? 0,
        ]);

        return new NotaImagenResource($notaImagen);
    }

    public function show(NotaImagen $notaImagen)
    {
        return new NotaImagenResource($notaImagen);
    }

    public function update(Request $request, NotaImagen $notaImagen)
    {
        $this->normalizeBooleanInput($request, 'es_principal');

        $data = $request->validate([
            'nota' => ['sometimes', 'required', 'integer', 'exists:notas,id'],
            'imagen' => ['sometimes', 'file', 'image'],
            'es_principal' => ['sometimes', 'boolean'],
            'orden' => ['sometimes', 'integer', 'min:0'],
        ]);

        if (array_key_exists('nota', $data)) {
            $notaImagen->nota_id = $data['nota'];
            unset($data['nota']);
        }

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $this->cloudinary->upload($request->file('imagen'), 'notas');
        }

        $notaImagen->fill($data);
        $notaImagen->save();

        return new NotaImagenResource($notaImagen);
    }

    public function marcarPrincipal(NotaImagen $notaImagen)
    {
        $notaImagen->es_principal = true;
        $notaImagen->save();

        return new NotaImagenResource($notaImagen);
    }

    public function destroy(NotaImagen $notaImagen)
    {
        $notaImagen->delete();

        return response()->noContent();
    }
}
