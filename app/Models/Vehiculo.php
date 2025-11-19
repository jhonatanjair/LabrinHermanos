<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    protected $table = 'vehiculo';
    protected $primaryKey = 'id_vehiculo';
    public $timestamps = true;

    protected $fillable = [
        'placa',
        'marca',
        'modelo',
        'anio_fabricacion',
        'id_tipo_unidad',
        'id_tipo_vehiculo',
        'cantidad_asientos',
        'cantidad_toneladas',
        'estado',
    ];

    public function tipoUnidad()
    {
        return $this->belongsTo(TipoUnidad::class, 'id_tipo_unidad', 'id_tipo_unidad');
    }

    // Relación: Vehiculo pertenece a un TipoVehiculo
    public function tipoVehiculo()
    {
        return $this->belongsTo(TipoVehiculo::class, 'id_tipo_vehiculo', 'id_tipo_vehiculo');
    }
}
