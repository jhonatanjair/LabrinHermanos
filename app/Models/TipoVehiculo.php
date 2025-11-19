<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoVehiculo extends Model
{
    protected $table = 'tipo_vehiculo';
    protected $primaryKey = 'id_tipo_vehiculo';
    public $timestamps = true;

    protected $fillable = [
        'id_tipo_unidad',
        'nombre',
    ];

    // Relación: TipoVehiculo pertenece a TipoUnidad
    public function tipoUnidad()
    {
        return $this->belongsTo(TipoUnidad::class, 'id_tipo_unidad', 'id_tipo_unidad');
    }
}
