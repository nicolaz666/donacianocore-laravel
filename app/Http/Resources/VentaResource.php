<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VentaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'total' => $this->total,
            'fecha_venta' => $this->fecha_venta,
            'fecha_entrega_estimada' => $this->fecha_entrega_estimada,
            'fecha_entrega_real' => $this->fecha_entrega_real,
            'estado' => $this->estado,
            'is_pagado' => $this->is_pagado,
            'fecha_cancelacion' => $this->fecha_cancelacion,
            'motivo_cancelacion' => $this->motivo_cancelacion,
            'comentarios' => $this->comentarios,
            'cliente' => new ClienteResource($this->whenLoaded('cliente', $this->cliente)),
            'abonos' => $this->whenLoaded('abonos', fn () => $this->abonos->map(fn ($abono) => (string) $abono)->all()),
            'detalles' => $this->whenLoaded('detalles', fn () => $this->detalles->map(fn ($detalle) => (string) $detalle)->all()),
            'debe' => $this->debe,
        ];
    }
}
