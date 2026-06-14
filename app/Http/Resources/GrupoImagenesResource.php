<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GrupoImagenesResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'producto' => $this->producto_id,
            'imagen' => $this->imagen,
            'es_principal' => $this->es_principal,
            'descripcion' => $this->descripcion,
        ];
    }
}
