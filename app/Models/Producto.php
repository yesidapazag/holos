<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    use HasFactory;
    protected $table = 'producto';
    protected $guarded = [];

    function tipo() : BelongsTo {
        return $this->belongsTo(TipoProducto::class, 'idTipoProducto');
    }
    function unidadMedida() : BelongsTo {
        return $this->belongsTo(UnidadMedida::class, 'idUnidadMedida');
    }
}
