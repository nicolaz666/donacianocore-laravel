<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tipo' => $this->tipo,
            'modelo' => $this->modelo,
            'precio' => $this->precio,
            'colorPrincipal' => $this->colorPrincipal,
            'colorTejido' => $this->colorTejido,
            'colorCordon1' => $this->colorCordon1,
            'colorCordon2' => $this->colorCordon2,
            'colorSogaRienda' => $this->colorSogaRienda,
            'colorManzanos' => $this->colorManzanos,
            'colorCoronas' => $this->colorCoronas,
            'observaciones' => $this->observaciones,
            'categoria' => [
                'id' => $this->categoria->id,
                'nombre' => $this->categoria->nombre,
            ],
            'imagenes' => GrupoImagenesResource::collection($this->whenLoaded('imagenes', $this->imagenes)),
        ];
    }
}
