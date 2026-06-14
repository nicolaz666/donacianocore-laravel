<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClienteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'identificacion' => $this->identificacion,
            'direcciones' => DireccionResource::collection($this->whenLoaded('direcciones', $this->direcciones)),
            'total_ventas' => $this->totalVentas(),
        ];
    }
}
