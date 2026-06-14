<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Banner extends Model
{
    protected $table = 'banners';

    public $timestamps = false;

    protected $fillable = ['tipo', 'video', 'activo', 'actualizado'];

    protected $casts = [
        'activo' => 'boolean',
        'actualizado' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (Banner $banner) {
            if ($banner->activo) {
                static::where('activo', true)
                    ->when($banner->id, fn ($query) => $query->whereKeyNot($banner->id))
                    ->update(['activo' => false]);
            }
        });
    }

    public function imagenes(): HasMany
    {
        return $this->hasMany(BannerImagen::class)->orderBy('orden');
    }
}
