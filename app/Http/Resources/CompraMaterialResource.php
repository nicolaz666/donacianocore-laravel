<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompraMaterialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'total' => $this->total,
            'fecha' => $this->fecha,
            'proveedor' => new ProveedorResource($this->whenLoaded('proveedor', $this->proveedor)),
        ];
    }
}
