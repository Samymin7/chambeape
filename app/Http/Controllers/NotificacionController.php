<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notificacion;
use Carbon\Carbon;

class NotificacionController extends Controller
{
    //Crear notificacion
    public static function crearNotificacion($data)
    {
        return Notificacion::create([
            'id_postulacion'      => $data['id_postulacion'] ?? null,
            'id_usuario_emisor'   => $data['id_usuario_emisor'],
            'id_usuario_receptor' => $data['id_usuario_receptor'],
            'tipo_notificacion'   => $data['tipo_notificacion'],
            'titulo'              => $data['titulo'],
            'mensaje'             => $data['mensaje'],
            'fecha_envio'         => Carbon::now(),
            'leido'               => false,
        ]);
    }

    // Obtener notificaciones por usuario
    public function obtenerPorUsuario($id)
    {
        $notificaciones = Notificacion::where('id_usuario_receptor', $id)
            ->orderBy('fecha_envio', 'desc')
            ->get();

        return response()->json($notificaciones);
    }

    // Contar notificaciones no leídas
    public function contarNoLeidas($id)
    {
        $contador = Notificacion::where('id_usuario_receptor', $id)
            ->where('leido', false)
            ->count();

        return response()->json(['noLeidas' => $contador]);
    }

    // Marcar todas las notificaciones como leídas
    public function marcarLeidas($id)
    {
        Notificacion::where('id_usuario_receptor', $id)
            ->where('leido', false)
            ->update(['leido' => true]);

        return response()->json(['message' => 'Notificaciones marcadas como leídas']);
    }

    //Interseccion de areas
    public function checkIntersections(Request $request)
    {
        // Validación de datos
        $data = $request->validate([
            'lat1' => 'required|numeric',
            'lng1' => 'required|numeric',
            'radio1' => 'required|numeric',
            'usuario1' => 'required|numeric',

            'lat2' => 'required|numeric',
            'lng2' => 'required|numeric',
            'radio2' => 'required|numeric',
            'usuario2' => 'required|numeric',
        ]);

        // Calcular distancia usando Haversine
        $distancia = $this->haversine(
            $data['lat1'], $data['lng1'],
            $data['lat2'], $data['lng2']
        );

        // Si se interceptan, crear notificaciones
        if ($distancia <= ($data['radio1'] + $data['radio2'])) {

            //Para usuario 1
            $this->crearNotificacion([
                'id_usuario_emisor'   => $data['usuario2'],
                'id_usuario_receptor' => $data['usuario1'],
                'tipo_notificacion'   => 'interseccion',
                'titulo'              => 'Coincidencia de áreas cercana',
                'mensaje'             => 'Existe empleado y empleador cerca.'
            ]);

            //Para usuario 2
            $this->crearNotificacion([
                'id_usuario_emisor'   => $data['usuario1'],
                'id_usuario_receptor' => $data['usuario2'],
                'tipo_notificacion'   => 'interseccion',
                'titulo'              => 'Coincidencia de áreas cercana',
                'mensaje'             => 'Existe empleado y empleador cerca.'
            ]);

            return response()->json(['intersectan' => true]);
        }

        return response()->json(['intersectan' => false]);
    }

    //Funcion haversine
    private function haversine($lat1, $lng1, $lat2, $lng2)
    {
        $radio_tierra = 6371000; // metros

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLng/2) * sin($dLng/2);

        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $radio_tierra * $c;
    }
}
