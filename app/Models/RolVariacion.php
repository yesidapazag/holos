<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
    function servicio() : BelongsTo {
        return $this->belongsTo(Servicio::class, 'servicioId');
    }

    function estado() : BelongsTo {
        return $this->belongsTo(RolVariacionEstado::class, 'estadoId');
    }
    function detalle() : HasMany {
        return $this->hasMany(RolVariacionDetalle::class, 'variacionId');
    }
    function tipo() : BelongsTo {
        return $this->belongsTo(RolVariacionTipo::class, 'tipoId');
    }
    /* function strFechaRegistro() : string {
        if(isset($this->attributes['created_at']) && !is_null($this->attributes['created_at'])){
            return date('d-m-Y H:i', strtotime($this->attributes['created_at']));
        }else{
            return '';
        }
    } */
}
