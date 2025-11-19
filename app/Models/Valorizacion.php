<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Valorizacion extends Model
{
    protected $table = 'valorizacion';
    protected $primaryKey = 'id_valorizacion';
    public $timestamps = true;

    protected $fillable = [
        'id_tipo_unidad',
        'id_tipo_vehiculo',
        'id_vehiculo',
        'actividad',
        'ruta',
        'fecha',
        'total_viaje',
        'precio_unitario',
        'total_general',
    ];

    // 🔹 Relación: pertenece a una Unidad
    public function tipoUnidad()
    {
        return $this->belongsTo(TipoUnidad::class, 'id_tipo_unidad', 'id_tipo_unidad');
    }

    // 🔹 Relación: pertenece a un Tipo de Vehículo
    public function tipoVehiculo()
    {
        return $this->belongsTo(TipoVehiculo::class, 'id_tipo_vehiculo', 'id_tipo_vehiculo');
    }

    // 🔹 Relación: pertenece a un Vehículo
    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class, 'id_vehiculo', 'id_vehiculo');
    }
}
