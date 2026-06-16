<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UnidadProductoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'numeroSerie' => $this->numeroSerie,
            'estado' => $this->estado,
            'fechaCreacion' => $this->fechaCreacion,
            'producto' => new ProductoResource($this->whenLoaded('producto', $this->producto)),
            'venta' => $this->whenLoaded('venta', fn() => [
                'id' => $this->venta->id,
                'cliente' => $this->venta->cliente ? [
                    'id'       => $this->venta->cliente->id,
                    'nombre'   => $this->venta->cliente->nombre,
                    'apellido' => $this->venta->cliente->apellido,
                ] : null,
            ]),
        ];
    }
}
