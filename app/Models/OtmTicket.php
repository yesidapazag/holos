<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OtmTicket extends Model
{
    use HasFactory;
    protected $table = 'otm_ticket';
    protected $fillable = [
        'idSolicita', 'idServicio', 'idPersonalAtiende', 'idEstadoTicket',
        'idRecepciona', 'fechaCreacion', 'fechaAsignado', 'fechaFinalizado',
        'equipo', 'detalleProblema', 'ubicacion' , 'tipoAtencion', 'observacion',
        'anexo', 'fechaRecepcion'
    ];
    public $timestamps = false;

    public function servicio(){
        return $this->belongsTo(Servicio::class,'idServicio');
    }
    public function personalSolicita(){
        return $this->belongsTo(Empleado::class,'idSolicita');
    }
    public function personalRecepciona(){
        return $this->belongsTo(Empleado::class,'idRecepciona');
    }
    public function personalAtiende(){
        return $this->belongsTo(Empleado::class,'idPersonalAtiende');
    }
    public function servicioAtiende(){
        return $this->belongsTo(Servicio::class,'idServicioAtiende');
    }
    public function estado(){
        return $this->belongsTo(Otm_ticket_estados::class,'idEstadoTicket');
    }
    function strNumero() : string {
        return str_pad($this->attributes['numero'], 6, '0', STR_PAD_LEFT);
    }
    public function otm() : HasOne {
        return $this->hasOne(OtmRegistro::class, 'idTicket');
    }
    public function actividad() : HasOne {
        return $this->hasOne(Actividad::class, 'idTicket');
    }
    
}
