<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimientoDetalle extends Model
{
    use HasFactory;
    protected $table = 'movimiento_detalle';
    protected $guarded = [];

    function producto() : BelongsTo {
        return $this->belongsTo(Producto::class, 'idProducto');
    }
    function unidadMedida() : BelongsTo {
        return $this->belongsTo(UnidadMedida::class, 'idUnidadMedida');
    }
    function tipoProducto() : BelongsTo {
        return $this->belongsTo(TipoProducto::class, 'idTipoProducto');
    }
    function movimiento() : BelongsTo {
        return $this->belongsTo(Movimiento::class, 'idMovimiento');
    }
}
