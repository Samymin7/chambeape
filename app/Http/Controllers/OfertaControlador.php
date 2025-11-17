<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Publicacion; 
use App\Models\Categoria;  
use Illuminate\Support\Facades\Validator; 

class OfertaControlador extends Controller
{
    
    public function index(Request $request)
    {
        // Busco las publicaciones y cargo la info del empleador
        $query = Publicacion::with('empleador') 
                           ->where('estado', 'activa'); // Solo las 'activas'

        // Aquí hago el filtro por categoría
        // Si me mandan una 'categoria_id' en la URL (por GET)...
        if ($request->has('categoria_id') && $request->categoria_id != '') {
            // ...entonces filtro la búsqueda
            $query->whereHas('categorias', function ($q) use ($request) {
                $q->where('categorias.id_categoria', $request->categoria_id);
            });
        }

        $publicaciones = $query->orderBy('created_at', 'desc')->get();

        // Devuelvo todo en formato JSON para mi AJAX
        return response()->json($publicaciones);
    }

    /**
     * Esta función es para mi tarea de "Crear publicación (empleador)"
     */
    public function store(Request $request)
    {
        // --- MI VALIDACIÓN MANUAL (USANDO SESIÓN) ---
        // Primero reviso si el usuario ha iniciado sesión
        if (!session()->has('usuario_id')) {
            // Si no, lo mando a volar (401 = No autorizado)
            return response()->json(['error' => 'Debes iniciar sesión para publicar'], 401);
        }
        
        // 1. Reviso que el rol guardado en la sesión sea 'empleador'
        if (session('rol_usuario') !== 'empleador') {
            return response()->json(['error' => 'No tienes permiso para esto, solo empleadores'], 403);
        }
        // --- FIN DE MI VALIDACIÓN ---

        // 2. Valido los datos que me llegan del formulario
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'sueldo' => 'required|numeric|min:0',
            'horario' => 'required|string',
            'categoria_id' => 'required|integer|exists:categorias,id_categoria' // Reviso que la categoría exista
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // 3. Si todo está bien, creo la publicación en la BD
        $publicacion = Publicacion::create([
            // Pongo el ID del empleador que saqué de la sesión
            'id_usuario' => session('usuario_id'), 
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'sueldo' => $request->sueldo,
            'horario' => $request->horario,
            'estado' => 'activa', // La pongo como 'activa' por defecto
        ]);

        // 4. Conecto la publicación con su categoría (en la tabla pivote)
        $publicacion->categorias()->attach($request->categoria_id);

        return response()->json([
            'message' => '¡Chamba publicada con éxito!',
            'publicacion' => $publicacion
        ], 201);
    }
    
    public function getCategorias()
    {
        $categorias = Categoria::all();
        return response()->json($categorias);
    }
}