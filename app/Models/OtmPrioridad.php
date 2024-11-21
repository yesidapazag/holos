<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtmPrioridad extends Model
{
    use HasFactory;
    protected $table = 'otm_prioridad';

    protected $fillable = [
        'descripcion',
    ];
    public $timestamps = false;
}
