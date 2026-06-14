<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesLikeDrf;
use App\Http\Resources\AbonoResource;
use App\Models\Abono;
use Illuminate\Http\Request;

class AbonoController extends Controller
{
    use PaginatesLikeDrf;

    public function index(Request $request)
    {
        return $this->paginated(Abono::query(), AbonoResource::class, $request);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'venta' => ['required', 'integer', 'exists:ventas,id'],
            'fecha_abono' => ['nullable', 'date'],
            'monto_abonado' => ['required', 'numeric'],
            'metodo_pago' => ['nullable', 'string', 'max:50'],
            'comentario' => ['nullable', 'string'],
        ]);

        $abono = Abono::create([
            'venta_id' => $data['venta'],
            'fecha_abono' => $data['fecha_abono'] ?? now(),
            'monto_abonado' => $data['monto_abonado'],
            'metodo_pago' => $data['metodo_pago'] ?? null,
            'comentario' => $data['comentario'] ?? null,
        ]);

        return new AbonoResource($abono);
    }

    public function show(Abono $abono)
    {
        return new AbonoResource($abono);
    }

    public function update(Request $request, Abono $abono)
    {
        $data = $request->validate([
            'venta' => ['sometimes', 'required', 'integer', 'exists:ventas,id'],
            'fecha_abono' => ['sometimes', 'required', 'date'],
            'monto_abonado' => ['sometimes', 'required', 'numeric'],
            'metodo_pago' => ['nullable', 'string', 'max:50'],
            'comentario' => ['nullable', 'string'],
        ]);

        if (array_key_exists('venta', $data)) {
            $data['venta_id'] = $data['venta'];
            unset($data['venta']);
        }

        $abono->update($data);

        return new AbonoResource($abono);
    }

    public function destroy(Abono $abono)
    {
        $abono->delete();

        return response()->noContent();
    }
}
