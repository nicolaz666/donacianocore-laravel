<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\ClienteResource;
use App\Models\Cliente;
use App\Models\Direccion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ClienteController extends Controller
{
    use PaginatesLikeDrf;

    public function index(Request $request)
    {
        return $this->paginated(Cliente::with('direcciones'), ClienteResource::class, $request);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'identificacion' => ['nullable', 'string', 'max:15'],
            'direcciones' => ['sometimes', 'array'],
            'direcciones.*.destinatario' => ['required_with:direcciones', 'string', 'max:255'],
            'direcciones.*.celular' => ['nullable', 'string', 'max:15'],
            'direcciones.*.pais' => ['required_with:direcciones', 'string', 'max:100'],
            'direcciones.*.departamento' => ['required_with:direcciones', 'string', 'max:100'],
            'direcciones.*.ciudad' => ['required_with:direcciones', 'string', 'max:100'],
            'direcciones.*.nomenclatura' => ['required_with:direcciones', 'string', 'max:255'],
        ]);

        $data['identificacion'] = $this->normalizeIdentificacion($data['identificacion'] ?? null);

        $cliente = DB::transaction(function () use ($data) {
            $cliente = Cliente::create([
                'nombre' => $data['nombre'],
                'apellido' => $data['apellido'],
                'identificacion' => $data['identificacion'],
            ]);

            foreach ($data['direcciones'] ?? [] as $direccionData) {
                Direccion::create([
                    ...$direccionData,
                    'cliente_id' => $cliente->id,
                ]);
            }

            return $cliente;
        });

        return new ClienteResource($cliente->load('direcciones'));
    }

    public function show(Cliente $cliente)
    {
        return new ClienteResource($cliente->load('direcciones'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $data = $request->validate([
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'apellido' => ['sometimes', 'required', 'string', 'max:255'],
            'identificacion' => ['nullable', 'string', 'max:15'],
            'direcciones' => ['sometimes', 'array'],
            'direcciones.*.id' => ['sometimes', 'integer'],
            'direcciones.*.destinatario' => ['required_with:direcciones', 'string', 'max:255'],
            'direcciones.*.celular' => ['nullable', 'string', 'max:15'],
            'direcciones.*.pais' => ['required_with:direcciones', 'string', 'max:100'],
            'direcciones.*.departamento' => ['required_with:direcciones', 'string', 'max:100'],
            'direcciones.*.ciudad' => ['required_with:direcciones', 'string', 'max:100'],
            'direcciones.*.nomenclatura' => ['required_with:direcciones', 'string', 'max:255'],
        ]);

        if (array_key_exists('identificacion', $data)) {
            $data['identificacion'] = $this->normalizeIdentificacion($data['identificacion']);
        }

        DB::transaction(function () use ($cliente, $data) {
            $cliente->update([
                'nombre' => $data['nombre'] ?? $cliente->nombre,
                'apellido' => $data['apellido'] ?? $cliente->apellido,
                'identificacion' => array_key_exists('identificacion', $data) ? $data['identificacion'] : $cliente->identificacion,
            ]);

            if (array_key_exists('direcciones', $data)) {
                $existing = $cliente->direcciones->keyBy('id');

                foreach ($data['direcciones'] as $direccionData) {
                    $direccionId = $direccionData['id'] ?? null;

                    if ($direccionId && $existing->has($direccionId)) {
                        $existing->get($direccionId)->update(
                            collect($direccionData)->except('id')->toArray()
                        );
                    } else {
                        Direccion::create([
                            ...collect($direccionData)->except('id')->toArray(),
                            'cliente_id' => $cliente->id,
                        ]);
                    }
                }
            }
        });

        return new ClienteResource($cliente->refresh()->load('direcciones'));
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return response()->noContent();
    }

    protected function normalizeIdentificacion(?string $value): ?string
    {
        if ($value === '' || $value === null) {
            return null;
        }

        return $value;
    }
}
