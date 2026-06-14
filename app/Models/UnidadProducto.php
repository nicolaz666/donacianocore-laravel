<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class UnidadProducto extends Model
{
    protected $table = 'unidad_productos';

    public $timestamps = false;

    protected $fillable = ['producto_id', 'venta_id', 'numeroSerie', 'estado', 'fechaCreacion'];

    protected $casts = [
        'fechaCreacion' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (UnidadProducto $unidad) {
            if (empty($unidad->numeroSerie)) {
                $unidad->numeroSerie = static::generarNumeroSerie($unidad);
            }

            if (empty($unidad->fechaCreacion)) {
                $unidad->fechaCreacion = now();
            }
        });

        static::saving(function (UnidadProducto $unidad) {
            if ($unidad->estado === 'vendido' && $unidad->venta_id === null) {
                throw ValidationException::withMessages([
                    'venta' => 'Una unidad marcada como vendida debe estar asociada a una venta.',
                ]);
            }

            if ($unidad->estado !== 'vendido' && $unidad->venta_id !== null) {
                throw ValidationException::withMessages([
                    'venta' => 'Solo las unidades vendidas pueden tener una venta asociada.',
                ]);
            }
        });

        static::created(function (UnidadProducto $unidad) {
            Log::info("Nueva unidad creada: serie={$unidad->numeroSerie} tipo={$unidad->producto->tipo} estado={$unidad->estado}");
        });
    }

    /**
     * Genera el siguiente número de serie usando el contador diario atómico.
     */
    protected static function generarNumeroSerie(UnidadProducto $unidad): string
    {
        $tipoMap = [
            'Tejido' => 'TEJ',
            'Rejo' => 'REJ',
            'Plano' => 'PLA',
            'Sencillo' => 'SEN',
        ];

        try {
            $prefijo = $tipoMap[$unidad->producto->tipo] ?? 'PROD';

            $ahora = now();
            $anoMes = $ahora->format('ym');

            $contador = ContadorUnidadProducto::incrementarContadorDiario();

            $numeroSerie = "{$prefijo}-{$anoMes}{$contador}";
            Log::debug("Número de serie generado: {$numeroSerie}");

            return $numeroSerie;
        } catch (\Throwable $e) {
            Log::error("Error generando número de serie: {$e->getMessage()}", ['exception' => $e]);

            return 'PROD-'.now()->getTimestamp();
        }
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class);
    }
}
