<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RolVariacion extends Model
{
    use HasFactory;
    protected $table = "rol_variacion";
    protected $guarded = [];


    /* function belongsTo($related, $foreignKey = null, $ownerKey = null, $relation = null)
    {
        
    }() : Returntype {
        
    } */

    function empleado() : BelongsTo {
        return $this->belongsTo(Empleado::class, 'empleadoId');
    }

    function departamento() : BelongsTo {
        return $this->belongsTo(DepartamentoHospital::class, 'departamentoId');
    }

    function estado() : BelongsTo {
        return $this->belongsTo(RolVariacionEstado::class, 'estadoId');
    }
}
