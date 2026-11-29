<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnostico extends Model
{
    protected $table = 'diagnostico';

    protected $fillable = [
        'idhistorial',
        'idpaciente',
        'idodontologo',
        'idcita',
        'fecha',
        'pieza_dental',
        'descripcion',
        'observaciones',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'idpaciente', 'idpaciente');
    }

    public function odontologo()
    {
        return $this->belongsTo(Odontologo::class, 'idodontologo', 'idodontologo');
    }

    public function historial()
    {
        return $this->belongsTo(HistorialClinico::class, 'idhistorial', 'id');
    }

    public function cita()
    {
        return $this->belongsTo(Cita::class, 'idcita', 'idcita');
    }
}
