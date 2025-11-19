<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Capacitacion extends Model
{
    protected $table = 'capacitaciones';
    protected $primaryKey = 'id_capacitacion';
    public $timestamps = true;

    protected $fillable = [
        'tema',
        'fecha',
        'capacitador',
        'observaciones',
    ];
}
