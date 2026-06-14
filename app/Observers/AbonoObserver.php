<?php

namespace App\Observers;

use App\Models\Abono;

class AbonoObserver
{
    public function created(Abono $abono): void
    {
        $abono->venta->marcarPagado();
    }

    public function deleted(Abono $abono): void
    {
        $abono->venta->marcarPagado();
    }
}
