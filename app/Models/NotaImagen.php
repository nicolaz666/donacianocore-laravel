<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotaImagen extends Model
{
    protected $table = 'nota_imagenes';

    public $timestamps = false;

    protected $fillable = ['nota_id', 'imagen', 'es_principal', 'orden'];

    protected $casts = [
        'es_principal' => 'boolean',
        'orden' => 'integer',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(function ($builder) {
            $builder->orderBy('orden');
        });

        static::saving(function (NotaImagen $imagen) {
            if ($imagen->es_principal) {
                static::where('nota_id', $imagen->nota_id)
                    ->where('es_principal', true)
                    ->when($imagen->id, fn ($query) => $query->whereKeyNot($imagen->id))
                    ->update(['es_principal' => false]);
            }
        });
    }

    public function nota(): BelongsTo
    {
        return $this->belongsTo(Nota::class);
    }
}
