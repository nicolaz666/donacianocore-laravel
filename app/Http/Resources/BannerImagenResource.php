<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerImagenResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'banner' => $this->banner_id,
            'imagen' => $this->imagen,
            'orden' => $this->orden,
        ];
    }
}
