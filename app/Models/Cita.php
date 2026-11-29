<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $table = 'cita';

    protected $primaryKey = 'idcita';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'idcita',
        'idodontologo',
        'idpaciente',
        'fecha',
        'hora',
        'motivo',
        'estado'
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'idpaciente', 'idpaciente');
    }

    public function odontologo()
    {
        return $this->belongsTo(Odontologo::class, 'idodontologo', 'idodontologo');
    }

    public function tratamiento()
    {
        return $this->hasOne(Tratamiento::class, 'idcita', 'idcita');
    }
}