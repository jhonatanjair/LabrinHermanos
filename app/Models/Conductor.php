<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conductor extends Model
{
    protected $table = 'conductor';
    protected $primaryKey = 'id_conductor';
    public $timestamps = true;

    protected $fillable = [
        'dni',
        'nombre',
        'fecha_nacimiento',
        'telefono',
        'licencia',   // ahora almacena archivo
        'sctr',       // ahora almacena archivo
        'record_conductor',
    ];
}

