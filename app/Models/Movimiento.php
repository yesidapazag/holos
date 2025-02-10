<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Movimiento extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'movimiento';
    protected $guarded = [];

    function getNumberStr() : string {
        return str_pad($this->attributes['numero'], 7, '0', STR_PAD_LEFT);
    }

    function origen() : BelongsTo {
        return $this->belongsTo(Almacen::class, 'idAlmacenOrigen');
    }
    function destino() : BelongsTo {
        return $this->belongsTo(Almacen::class, 'idAlmacenDestino');
    }
    function empleado() : BelongsTo {
        return $this->belongsTo(Empleado::class, 'idEmpleado');
    }
    function detalles() : HasMany {
        return $this->hasMany(MovimientoDetalle::class, 'idMovimiento');
    }
    function tipo() : BelongsTo {
        return $this->belongsTo(TipoMovimiento::class, 'idTipoMovimiento');
    }
}
