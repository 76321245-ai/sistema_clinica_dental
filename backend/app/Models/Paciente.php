<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $table = 'paciente';

    protected $primaryKey = 'idpaciente';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'idpaciente',
        'nompaciente',
        'direccion',
        'telefono',
        'dni',
        'correo',
        'fecha_registro'
    ];

    protected $appends = ['dni'];

    public function getDniAttribute()
    {
        return $this->attributes['dni'] ?? $this->attributes['Dni'] ?? null;
    }

    public function citas()
    {
        return $this->hasMany(Cita::class, 'idpaciente', 'idpaciente');
    }

    public function historiales()
    {
        return $this->hasMany(HistorialClinico::class, 'idpaciente', 'idpaciente');
    }

    public function diagnosticos()
    {
        return $this->hasMany(Diagnostico::class, 'idpaciente', 'idpaciente');
    }

    public function tratamientos()
    {
        return $this->hasManyThrough(
            Tratamiento::class,
            Cita::class,
            'idpaciente',
            'idcita',
            'idpaciente',
            'idcita'
        );
    }
}