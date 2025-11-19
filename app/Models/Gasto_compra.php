<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GastoCompra extends Model
{
    protected $table = 'gastos_compras';
    protected $primaryKey = 'id_gasto';
    public $timestamps = true;

    protected $fillable = [
        'tipo',
        'descripcion',
        'comprobante',
        'monto',
        'fecha_registro',
        'estado',
    ];
}
