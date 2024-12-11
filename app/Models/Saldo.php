<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Saldo extends Model
{
    use HasFactory;
    protected $table = 'saldo';
    protected $guarded = [];

    function almacen() : BelongsTo {
        return $this->BelongsTo(Almacen::class, 'idAlmacen');
    }
    function producto() : BelongsTo {
        return $this->BelongsTo(Producto::class, 'idProducto');
    }
    function unidadMedida() : BelongsTo {
        return $this->BelongsTo(UnidadMedida::class, 'idUnidadMedida');
    }
    function tipoProducto() : BelongsTo {
        return $this->BelongsTo(TipoProducto::class, 'idTipoProducto');
    }
}
