<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tipo' => $this->tipo,
            'video' => $this->video,
            'activo' => $this->activo,
            'actualizado' => $this->actualizado,
            'imagenes' => BannerImagenResource::collection($this->whenLoaded('imagenes', $this->imagenes)),
        ];
    }
}
