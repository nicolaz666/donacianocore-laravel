<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\DireccionResource;
use App\Models\Direccion;
use Illuminate\Http\Request;

class DireccionController extends Controller
{
    use PaginatesLikeDrf;

    public function index(Request $request)
    {
        return $this->paginated(Direccion::query(), DireccionResource::class, $request);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cliente' => ['nullable', 'integer', 'exists:clientes,id'],
            'destinatario' => ['required', 'string', 'max:255'],
            'celular' => ['nullable', 'string', 'max:15'],
            'pais' => ['required', 'string', 'max:100'],
            'departamento' => ['required', 'string', 'max:100'],
            'ciudad' => ['required', 'string', 'max:100'],
            'nomenclatura' => ['required', 'string', 'max:255'],
        ]);

        if (array_key_exists('cliente', $data)) {
            $data['cliente_id'] = $data['cliente'];
            unset($data['cliente']);
        }

        $direccion = Direccion::create($data);

        return new DireccionResource($direccion);
    }

    public function show(Direccion $direccion)
    {
        return new DireccionResource($direccion);
    }

    public function update(Request $request, Direccion $direccion)
    {
        $data = $request->validate([
            'cliente' => ['nullable', 'integer', 'exists:clientes,id'],
            'destinatario' => ['sometimes', 'required', 'string', 'max:255'],
            'celular' => ['nullable', 'string', 'max:15'],
            'pais' => ['sometimes', 'required', 'string', 'max:100'],
            'departamento' => ['sometimes', 'required', 'string', 'max:100'],
            'ciudad' => ['sometimes', 'required', 'string', 'max:100'],
            'nomenclatura' => ['sometimes', 'required', 'string', 'max:255'],
        ]);

        if (array_key_exists('cliente', $data)) {
            $data['cliente_id'] = $data['cliente'];
            unset($data['cliente']);
        }

        $direccion->update($data);

        return new DireccionResource($direccion);
    }

    public function destroy(Direccion $direccion)
    {
        $direccion->delete();

        return response()->noContent();
    }
}
