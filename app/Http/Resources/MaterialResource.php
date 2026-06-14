<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MaterialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'descripcion' => $this->descripcion,
            'color' => $this->color,
            'precio' => $this->precio,
            'stock' => $this->stock,
            'categoria' => $this->categoria_id,
        ];
    }
}
