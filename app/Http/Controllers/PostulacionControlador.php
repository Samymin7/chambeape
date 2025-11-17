<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Postulacion; 
use Illuminate\Support\Facades\Validator; // Para validar
use Carbon\Carbon; // Para usar la fecha de hoy

class PostulacionControlador extends Controller
{
    
    public function store(Request $request)
    {
   
        // 1. Reviso si el usuario ha iniciado sesión
        if (!session()->has('usuario_id')) {
            return response()->json(['error' => 'Debes iniciar sesión para postularte'], 401);
        }

        // 2. Reviso que el rol guardado en la sesión sea 'empleado'
        if (session('rol_usuario') !== 'empleado') {
            return response()->json(['error' => 'No autorizado, solo empleados pueden postular'], 403);
        }
       

        // 3. Valido que el 'id_publicacion' que me mandan exista
        $validator = Validator::make($request->all(), [
            'id_publicacion' => 'required|integer|exists:publicaciones,id_publicacion'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Saco el ID del usuario de la sesión
        $idUsuario = session('usuario_id');
        $idPublicacion = $request->id_publicacion;

        // 4. ¡Importante! Reviso que el empleado no haya postulado ya a esta chamba
        $existePostulacion = Postulacion::where('id_usuario', $idUsuario)
                                        ->where('id_publicacion', $idPublicacion)
                                        ->exists(); // exists() devuelve true o false

        if ($existePostulacion) {
            // Si ya existe, mando un error
            return response()->json(['error' => 'Ya has postulado a esta chamba'], 409); // 409 es 'Conflicto'
        }

        // 5. Si todo está bien, creo la postulación en la BD
        $postulacion = Postulacion::create([
            'id_usuario' => $idUsuario, // El ID del empleado logueado
            'id_publicacion' => $idPublicacion, // El ID de la publicación a la que postula
            'fecha_postulacion' => Carbon::now()->toDateString(), // Pongo la fecha de hoy
            'estado' => 'pendiente', // Estado inicial
        ]);

        
        return response()->json([
            'message' => '¡Has postulado con éxito! Mucha suerte.',
            'postulacion' => $postulacion
        ], 201);
    }
}