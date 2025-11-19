<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Viaje extends Model
{
    protected $table = 'viaje';
    protected $primaryKey = 'id_viaje';
    public $timestamps = true;

    protected $fillable = [
        'id_vehiculo',
        'id_conductor',
        'fecha',
        'punto_partida',
        'punto_llegada',
        'horas_viaje',
        'costo_viaje',
        'numero_viajes',
        'placa_unidad',
        'observaciones',
    ];

    // Relación: un viaje pertenece a un vehículo
    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class, 'id_vehiculo', 'id_vehiculo');
    }

    // Relación: un viaje pertenece a un conductor
    public function conductor()
    {
        return $this->belongsTo(Conductor::class, 'id_conductor', 'id_conductor');
    }
}
