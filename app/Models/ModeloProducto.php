<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModeloProducto extends Model
{
    protected $table = 'modelos_producto';

    public $timestamps = false;

    protected $fillable = ['nombre'];
}
