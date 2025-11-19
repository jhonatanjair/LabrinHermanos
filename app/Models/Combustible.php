<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Combustible extends Model
{
    protected $table = 'combustible';
    protected $primaryKey = 'id_combustible';
    public $timestamps = true;

    protected $fillable = [
        'id_vehiculo',
        'fecha',
        'cantidad_galones',
        'costo_galon',
        'total',
    ];

    // Relación: un combustible pertenece a un vehículo
    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class, 'id_vehiculo', 'id_vehiculo');
    }
}
