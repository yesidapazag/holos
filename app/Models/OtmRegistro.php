<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OtmRegistro extends Model
{
    use HasFactory;
    protected $table = 'otm_registro';
    protected $guarded = [];
    /* protected $fillable = [
        'idServAtiende',
        'idServSolicita',
        'idEquipo',
        'tipoMantenimiento',
        'numero',
        'fechaOtm',
        'ubiFisica',
        'descripcionProblema',
        'idOtmEstadoEquipo',
        'fechaSolicita',
        'fechaRecepcion',
        'diagTecnico',
        'prioridad',
        'idOtmModalidadAtencion',
        'idTicket',
        'fechaInicio',
        'fechaFin',
        'garantiaServicio',
        'costoServicio',
        'recomendaciones',
        'estadoFinal',
        'costoManoObra',
        'costoMateriales',
        'costoOtros',
        'costoTotal',
        'detalleOtrosCostos',
        'idPersonalRegistra',
        'fechaRegistro',
        'observaciones',
        'idRevision',
        'fechaRevision',
        'idJefeMantenimiento',
        'fechaJefeMantenimiento',
        'idJefeArea',
        'fechaJefeArea'
    ]; */
    public function servicioAtiende(){
        return $this->belongsTo(Servicio::class,'idServAtiende');
    }
    public function servicioSolicita(){
        return $this->belongsTo(Servicio::class,'idServSolicita');
    }
    public function equipo(){
        return $this->belongsTo(Equipo::class,'idEquipo');
    }
    public function otmModalidadAtencion(){
        return $this->belongsTo(OtmModalidadAtencion::class,'idOtmModalidadAtencion');
    }
    public function registra() : BelongsTo {
        return $this->belongsTo(Empleado::class, 'idRegistra');
    }
    public function solicita() : BelongsTo {
        return $this->belongsTo(Empleado::class, 'idSolicita');
    }
    public function recepciona() : BelongsTo {
        return $this->belongsTo(Empleado::class, 'idRecepciona');
    }
    public function jefeArea() : BelongsTo {
        return $this->belongsTo(Empleado::class, 'idJefeArea');
    }
    public function ticket() : BelongsTo {
        return $this->belongsTo(OtmTicket::class, 'idTicket');
    }

    public function strNumero() : string {
        return str_pad($this->attributes['numero'], 6, '0', STR_PAD_LEFT);
    }
    public function fecha() : string {
        return date('d/m/Y', strtotime($this->attributes['fecha']));
    }

    function manoObra() : HasMany {
        return $this->hasMany(OtmManoObra::class, 'idOtm', 'id');
    }
    function trabajoRealizado() : HasMany {
        return $this->hasMany(OtmTrabajoRealizado::class, 'idOtm', 'id');
    }
    function productos() : HasMany {
        return $this->hasMany(OtmProducto::class, 'idOtm', 'id');
    }
}
