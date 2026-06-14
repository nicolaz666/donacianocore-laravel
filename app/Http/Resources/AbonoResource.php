<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AbonoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'venta' => $this->venta_id,
            'fecha_abono' => $this->fecha_abono,
            'monto_abonado' => $this->monto_abonado,
            'metodo_pago' => $this->metodo_pago,
            'comentario' => $this->comentario,
        ];
    }
}
