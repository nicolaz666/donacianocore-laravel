<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BannerImagen extends Model
{
    protected $table = 'banner_imagenes';

    public $timestamps = false;

    protected $fillable = ['banner_id', 'imagen', 'orden'];

    protected $casts = [
        'orden' => 'integer',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(function ($builder) {
            $builder->orderBy('orden');
        });
    }

    public function banner(): BelongsTo
    {
        return $this->belongsTo(Banner::class);
    }
}
