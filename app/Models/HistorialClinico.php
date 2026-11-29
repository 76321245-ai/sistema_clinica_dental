<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialClinico extends Model
{
    protected $table = 'historial_clinico';

    protected $fillable = [
        'idpaciente',
        'idodontologo',
        'fecha_registro',
        'antecedentes',
        'alergias',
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

    public function diagnosticos()
    {
        return $this->hasMany(Diagnostico::class, 'idhistorial', 'id');
    }
}
