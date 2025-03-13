<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Producto extends Model
{
    use HasFactory;
    protected $table = 'producto';
    protected $guarded = [];

    public function scopeSearch($query, $value)
    {
        return $query->where(function($q) use ($value){
            $q->where("descripcion", 'like', '%'.$value.'%')
                ->orWhere('codigo', 'like', '%'.$value.'%');
        });
    }

    function tipo() : BelongsTo {
        return $this->belongsTo(TipoProducto::class, 'idTipoProducto');
    }
    function unidadMedida() : BelongsTo {
        return $this->belongsTo(UnidadMedida::class, 'idUnidadMedida');
    }
    function saldo() : BelongsTo {
        return $this->belongsTo(Saldo::class, 'idProducto');
    }
    function conversiones() : HasMany {
        return $this->hasMany(Conversion::class, 'idProducto');
    }
}
