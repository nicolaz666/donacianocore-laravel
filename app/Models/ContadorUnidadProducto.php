<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ContadorUnidadProducto extends Model
{
    protected $table = 'contador_unidad_productos';

    public $timestamps = false;

    protected $fillable = ['contador', 'fecha'];

    protected $casts = [
        'fecha' => 'date',
    ];

    /**
     * Obtiene el contador actual para el día de hoy.
     * Usa lockForUpdate para evitar lecturas sucias en entornos concurrentes.
     */
    public static function obtenerContadorDiario(): int
    {
        $hoy = now()->toDateString();

        return DB::transaction(function () use ($hoy) {
            $obj = self::lockForUpdate()->find(1);

            if (! $obj) {
                $obj = self::create(['id' => 1, 'contador' => 0, 'fecha' => $hoy]);
            }

            if ($obj->fecha->toDateString() !== $hoy) {
                $obj->contador = 0;
                $obj->fecha = $hoy;
                $obj->save();
            }

            return $obj->contador;
        });
    }

    /**
     * Incrementa atómicamente el contador del día actual y retorna el nuevo valor.
     *
     * Usa lockForUpdate() para garantizar que en entornos con múltiples
     * workers nunca se genere el mismo número dos veces.
     */
    public static function incrementarContadorDiario(): int
    {
        $hoy = now()->toDateString();

        return DB::transaction(function () use ($hoy) {
            $obj = self::lockForUpdate()->find(1);

            if (! $obj) {
                self::create(['id' => 1, 'contador' => 1, 'fecha' => $hoy]);
                Log::debug("Contador diario creado para fecha {$hoy}");

                return 1;
            }

            if ($obj->fecha->toDateString() !== $hoy) {
                $obj->contador = 1;
                $obj->fecha = $hoy;
                $obj->save();
                Log::debug("Contador diario reiniciado para fecha {$hoy}");

                return 1;
            }

            self::whereKey(1)->update(['contador' => DB::raw('contador + 1')]);
            $obj->refresh();

            return $obj->contador;
        });
    }
}
