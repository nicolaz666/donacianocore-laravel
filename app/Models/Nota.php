<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nota extends Model
{
    protected $table = 'notas';

    public $timestamps = false;

    protected $fillable = ['titulo', 'descripcion', 'contenido', 'publicado', 'fecha_publicacion'];

    protected $casts = [
        'publicado' => 'boolean',
        'fecha_publicacion' => 'datetime',
    ];

    public function imagenes(): HasMany
    {
        return $this->hasMany(NotaImagen::class)->orderBy('orden');
    }
}
