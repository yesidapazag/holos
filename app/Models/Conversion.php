<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Conversion extends Model
{
    use HasFactory;
    protected $table = 'conversion';
    protected $guarded = [];

    function producto() : BelongsTo {
        return $this->belongsTo(Producto::class, 'idProducto');
    }

    function unidadOrigen() : BelongsTo {
        return $this->belongsTo(UnidadMedida::class, 'idUnidadOrigen');
    }
    function unidadDestino() : BelongsTo {
        return $this->belongsTo(UnidadMedida::class, 'idUnidadDestino');
    }
}
