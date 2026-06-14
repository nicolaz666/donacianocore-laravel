<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetalleVentaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'venta' => $this->venta_id,
            'producto' => new ProductoResource($this->whenLoaded('producto', $this->producto)),
            'cantidad' => $this->cantidad,
        ];
    }
}
