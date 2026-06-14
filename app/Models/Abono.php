<?php

namespace App\Models;

use App\Observers\AbonoObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy(AbonoObserver::class)]
class Abono extends Model
{
    protected $table = 'abonos';

    public $timestamps = false;

    protected $fillable = ['venta_id', 'fecha_abono', 'monto_abonado', 'metodo_pago', 'comentario'];

    protected $casts = [
        'fecha_abono' => 'datetime',
        'monto_abonado' => 'decimal:2',
    ];

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class);
    }

    public function __toString(): string
    {
        return "Abono de {$this->monto_abonado} - Venta {$this->venta_id} - Fecha: {$this->fecha_abono}";
    }
}
