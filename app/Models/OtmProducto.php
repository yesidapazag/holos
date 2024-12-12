<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OtmProducto extends Model
{
    use HasFactory;
    protected $table = 'otm_producto';
    protected $guarded = [];

    function producto() : BelongsTo {
        return $this->belongsTo(Producto::class, 'idProducto');
    }
}
