<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AuditLog
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $idUsuario;
    public $modulo;
    public $idRegistro;
    public $accion;
    public $detalle;
    public $ip;
    
    public function __construct($modulo, $idRegistro, $accion, $detalle, $idUsuario = null)
    {
        $idUsuario = $idUsuario ?? auth()->user()->id;
        $this->idUsuario    = $idUsuario;
        $this->modulo       = $modulo;
        $this->idRegistro   = $idRegistro;
        $this->accion       = $accion;
        $this->detalle      = $detalle;
        $this->ip           = request()->ip();
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
