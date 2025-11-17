<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Usuarios\UsuarioBeneficiario;

class Postulacion extends Model
{
    use HasFactory;

    // Le digo a Laravel cómo se llama mi tabla
    protected $table = 'postulaciones';
    
    // Le indico la clave primaria
    protected $primaryKey = 'id_postulacion';

    protected $fillable = [
        'id_usuario_empleado',
        'id_publicacion',
        'estado',
        'fecha_postulacion',
    ];

    // Mi migración SÍ tiene timestamps, así que lo dejo en true
    public $timestamps = true; 

   
    public function empleado()
    {
        return $this->belongsTo(UsuarioBeneficiario::class, 'id_usuario_empleado', 'id_usuario_beneficiario');
    }

    public function publicacion()
    {
        return $this->belongsTo(Publicacion::class, 'id_publicacion', 'id_publicacion');
    }
}