<?php

namespace App\Http\Controllers;

use App\Models\Calificacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CalificacionController extends Controller
{
    //Crear una nueva calificacion
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_postulacion' => 'required|exists:postulaciones,id_postulacion',
            'id_usuario_emisor' => 'required|exists:usuario_beneficiarios,id_usuario_beneficiario',
            'id_usuario_receptor' => 'required|exists:usuario_beneficiarios,id_usuario_beneficiario',
            'puntaje' => 'required|integer|min:1|max:5',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //Verificar que no exista ya la calificacion para esa postulacion y emisor
        $exists = Calificacion::where('id_postulacion', $request->id_postulacion)
                    ->where('id_usuario_emisor', $request->id_usuario_emisor)
                    ->first();

        if ($exists) {
            return response()->json(['error' => 'Ya has calificado esta postulacion.'], 400);
        }

        $calificacion = Calificacion::create($request->all());

        return response()->json([
            'message' => 'Calificación registrada exitosamente',
            'data' => $calificacion
        ], 201);
    }

    //Obtener calificaciones de un usuario
    public function getCalificacionesUsuario($id_usuario)
    {
        $calificaciones = Calificacion::where('id_usuario_receptor', $id_usuario)->get();
        return response()->json($calificaciones);
    }

    //Calcular promedio de calificaciones de un usuario
    public function promedioUsuario($id_usuario)
    {
        $promedio = Calificacion::where('id_usuario_receptor', $id_usuario)->avg('puntaje');
        return response()->json([
            'id_usuario' => $id_usuario,
            'promedio' => round($promedio, 2)
        ]);
    }
}
