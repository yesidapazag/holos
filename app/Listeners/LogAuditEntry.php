<?php

namespace App\Listeners;

use App\Models\Auditoria;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogAuditEntry
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        Auditoria::create([
            'idUsuario' => $event->idUsuario,
            'modulo'    => $event->modulo,
            'idRegistro' => $event->idRegistro,
            'accion'    => $event->accion,
            'detalle'   => $event->detalle,
            'ip'        => $event->ip
        ]);
    }
}
