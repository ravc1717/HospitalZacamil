<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emergencia extends Model
{
    protected $table = 'emergencias';

    protected $fillable = [

        'nombre_paciente',

        'direccion',

        'tipo_emergencia',

        'latitud',

        'longitud',

        'hora_solicitud',

        'hora_despacho',

        'hora_llegada_paciente',

        'hora_salida_hospital',

        'hora_llegada_hospital',

        'estado'

    ];
}
