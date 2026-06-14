<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $table = 'clientes';

    public $timestamps = false;

    protected $fillable = ['nombre', 'apellido', 'identificacion'];

    public function direcciones(): HasMany
    {
        return $this->hasMany(Direccion::class);
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class);
    }

    public function totalVentas(): int
    {
        return $this->ventas()->count();
    }
}
