<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Usuarios\UsuarioBeneficiario;

class Publicacion extends Model
{
    use HasFactory;

    // Le digo a Laravel cómo se llama mi tabla
    protected $table = 'publicaciones'; 
    
    // Le indico la clave primaria
    protected $primaryKey = 'id_publicacion';

    protected $fillable = [
        'id_usuario_empleador',
        'titulo',
        'descripcion',
        'foto',
        'ubicacion',
        'estado',
        'fecha_finalizacion',
    ];

    // Mi migración SÍ tiene timestamps, así que lo dejo en true
    public $timestamps = true; 

    
    public function empleador()
    {
        // Conecto este modelo con UsuarioBeneficiario, usando la FK correcta
        return $this->belongsTo(UsuarioBeneficiario::class, 'id_usuario_empleador', 'id_usuario_beneficiario');
    }

    
    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class, 'id_publicacion', 'id_publicacion');
    }

   
    public function categorias()
    {
        // Conecto con Categoria, usando mi tabla pivote 'categoria_publicacion'
        return $this->belongsToMany(Categoria::class, 'categoria_publicacion', 'id_publicacion', 'id_categoria');
    }
}