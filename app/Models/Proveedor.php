<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proveedor extends Model
{
    protected $table = 'proveedores';

    public $timestamps = false;

    protected $fillable = ['nombre', 'direccion', 'telefono', 'nit'];

    public function compras(): HasMany
    {
        return $this->hasMany(CompraMaterial::class, 'proveedor_id');
    }
}
