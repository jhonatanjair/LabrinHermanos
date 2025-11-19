<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'venta';
    protected $primaryKey = 'id_venta';
    public $timestamps = true;

    protected $fillable = [
        'producto',
        'cantidad',
        'precio',
        'igv',
        'total',
        'fecha_venta',
    ];
}
