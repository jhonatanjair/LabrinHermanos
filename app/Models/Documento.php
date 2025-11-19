<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    protected $table = 'documento';
    protected $primaryKey = 'id_documento';
    public $timestamps = true;

    protected $fillable = [
        'id_vehiculo',
        'tipo',
        'fecha',
        'fecha_vencimiento',
        'observaciones',
        'archivo',
        'total',
        'galon',
        'precio',
    ];

    // Relación: un documento pertenece a un vehículo
    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class, 'id_vehiculo', 'id_vehiculo');
    }
}
