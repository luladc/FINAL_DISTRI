<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Despacho extends Model
{
    use HasFactory;

    protected $table = 'despachos';
    protected $fillable = ['vehiculo_placa', 'cod', 'estacion','tipo_combustible','litros','monto','hora','fecha'];

    public function vehiculos(): BelongsTo
    {
        return $this->belongsTo(Vehiculo::class, 'vehiculo_placa');
    }
}
