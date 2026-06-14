<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    protected $table = 'productos';

    public $timestamps = false;

    protected $fillable = [
        'tipo', 'modelo', 'precio',
        'colorPrincipal', 'colorTejido',
        'colorCordon1', 'colorCordon2',
        'colorSogaRienda', 'colorManzanos', 'colorCoronas',
        'observaciones', 'categoria_id',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function imagenes(): HasMany
    {
        return $this->hasMany(GrupoImagenes::class, 'producto_id');
    }

    public function unidades(): HasMany
    {
        return $this->hasMany(UnidadProducto::class, 'producto_id');
    }
}
