<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoUnidad extends Model
{
    protected $table = 'tipo_unidad';
    protected $primaryKey = 'id_tipo_unidad';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
    ];

    public function tiposVehiculo()
    {
        return $this->hasMany(TipoVehiculo::class, 'id_tipo_unidad', 'id_tipo_unidad');
    }

    public function vehiculos()
    {
        return $this->hasMany(Vehiculo::class, 'id_tipo_unidad', 'id_tipo_unidad');
    }
}
