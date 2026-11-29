<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $table = 'pago';

    protected $primaryKey = 'idpago';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'idpago',
        'idtratamiento',
        'cuota',
        'fecha',
        'importe',
        'metodo_pago'
    ];

    public function tratamiento()
    {
        return $this->belongsTo(Tratamiento::class, 'idtratamiento', 'idtratamiento');
    }
}