<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mantenimiento extends Model
{
    protected $table = 'mantenimiento';
    protected $primaryKey = 'id_mantenimiento';
    public $timestamps = true;

    protected $fillable = [
        'id_vehiculo',
        'id_proveedor',
        'tipo',
        'fecha',
        'descripcion',
        'observaciones',
    ];

    // Relación: un mantenimiento pertenece a un vehículo
    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class, 'id_vehiculo', 'id_vehiculo');
    }

    // Relación: un mantenimiento puede pertenecer a un proveedor (opcional)
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'id_proveedor', 'id_proveedor');
    }
}
