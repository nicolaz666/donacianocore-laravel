<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    protected $table = 'materiales';

    public $timestamps = false;

    protected $fillable = ['descripcion', 'color', 'precio', 'stock', 'categoria_id'];

    protected $casts = [
        'precio' => 'decimal:2',
        'stock' => 'integer',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function detalleCompras(): HasMany
    {
        return $this->hasMany(DetalleCompraMaterial::class, 'material_id');
    }
}
