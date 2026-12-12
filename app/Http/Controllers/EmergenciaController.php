<?php

namespace App\Http\Controllers;

use App\Models\Emergencia;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EmergenciaController extends Controller
{
    public function guardar(Request $request)
    {
        $horaSolicitud = Carbon::now();

        $horaDespacho =
            $horaSolicitud->copy()->addMinutes(2);

        $horaLlegadaPaciente =
            $horaDespacho->copy()->addMinutes(rand(4,8));

        $horaSalidaHospital =
            $horaLlegadaPaciente->copy()->addMinutes(rand(3,6));

        $horaLlegadaHospital =
            $horaSalidaHospital->copy()->addMinutes(rand(8,15));

        $emergencia = Emergencia::create([

            'nombre_paciente' =>
                $request->nombre_paciente,

            'direccion' =>
                $request->direccion,

            'tipo_emergencia' =>
                $request->tipo_emergencia,

            'latitud' =>
                $request->latitud,

            'longitud' =>
                $request->longitud,

            'hora_solicitud' =>
                $horaSolicitud->format('H:i:s'),

            'hora_despacho' =>
                $horaDespacho->format('H:i:s'),

            'hora_llegada_paciente' =>
                $horaLlegadaPaciente->format('H:i:s'),

            'hora_salida_hospital' =>
                $horaSalidaHospital->format('H:i:s'),

            'hora_llegada_hospital' =>
                $horaLlegadaHospital->format('H:i:s'),

            'estado' =>
                'Finalizada'

        ]);

        return response()->json($emergencia);
    }

    public function historial()
    {
        return Emergencia::orderBy(
            'id',
            'desc'
        )->get();
    }
}
