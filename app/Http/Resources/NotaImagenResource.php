<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotaImagenResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nota' => $this->nota_id,
            'imagen' => $this->imagen,
            'es_principal' => $this->es_principal,
            'orden' => $this->orden,
        ];
    }
}
