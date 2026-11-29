<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Odontologo extends Model
{
    protected $table = 'odontologo';

    protected $primaryKey = 'idodontologo';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'idodontologo',
        'nomodontologo',
        'especialidad',
        'telefono',
        'tarifa'
    ];

    public function citas()
    {
        return $this->hasMany(Cita::class, 'idodontologo', 'idodontologo');
    }
}