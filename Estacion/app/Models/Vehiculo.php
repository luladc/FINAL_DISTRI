<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehiculo extends Model
{
    use HasFactory;

    protected $table = 'vehiculos';
    protected $fillable = [
    'placa',
    'tipo_vehiculo',
     'estado', 
     'cupo_diario',
      'litros_cargados', 
      'saldo_disponible', 
      'ultimo_despacho'
    ];


    public function despachos(): HasMany
    {
        return $this->hasMany(Despacho::class, 'vehiculo_placa');
    }
}
