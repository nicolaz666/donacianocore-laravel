<?php

namespace App\Models;

use App\Observers\DetalleCompraMaterialObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy(DetalleCompraMaterialObserver::class)]
class DetalleCompraMaterial extends Model
{
    protected $table = 'detalle_compra_materiales';

    public $timestamps = false;

    protected $fillable = ['material_id', 'cantidad', 'compra_id'];

    protected $casts = [
        'cantidad' => 'integer',
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function compra(): BelongsTo
    {
        return $this->belongsTo(CompraMaterial::class, 'compra_id');
    }
}
