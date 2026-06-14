<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrupoImagenes extends Model
{
    protected $table = 'grupo_imagenes';

    public $timestamps = false;

    protected $fillable = ['producto_id', 'imagen', 'es_principal', 'descripcion'];

    protected $casts = [
        'es_principal' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (GrupoImagenes $imagen) {
            if ($imagen->es_principal) {
                static::where('producto_id', $imagen->producto_id)
                    ->where('es_principal', true)
                    ->when($imagen->id, fn ($query) => $query->whereKeyNot($imagen->id))
                    ->update(['es_principal' => false]);
            }
        });
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }
}
