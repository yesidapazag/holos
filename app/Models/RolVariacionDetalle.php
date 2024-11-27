<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RolVariacionDetalle extends Model
{
    use HasFactory;
    protected $table = "rol_variacion_detalle";
    protected $guarded = [];

    function turnoActual() : BelongsTo {
        return $this->belongsTo(Turno::class, 'turnoActualId');
    }
    function turnoCambio() : BelongsTo {
        return $this->belongsTo(Turno::class, 'turnoCambioId');
    }
}
