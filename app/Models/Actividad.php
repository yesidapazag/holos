<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Actividad extends Model
{
    use HasFactory;
    protected $table = 'otm_actividad';
    protected $guarded = [];

    function personal() : BelongsTo {
        return $this->belongsTo(Empleado::class, 'idRegistra');
    }
    function ticket() : BelongsTo {
        return $this->belongsTo(OtmTicket::class, 'idTicket');
    }
    function servicio() : BelongsTo {
        return $this->belongsTo(Servicio::class, 'idServicio');
    }
    function inicio() : string {
        return date('d/m/Y H:i', strtotime($this->attributes['inicio']));
    }
    function fin() : string {
        return date('d/m/Y H:i', strtotime($this->attributes['fin']));
    }

}
