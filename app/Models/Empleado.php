<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $table = 'empleado';
    protected $primaryKey = 'id_empleado';
    public $timestamps = true;

    protected $fillable = [
        'nombre_empleado',
        'cargo',
        'area',
        'dni',
        'sueldo',
        'fecha_pago',
        'aporte',
    ];
}
