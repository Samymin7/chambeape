<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calificacion extends Model
{
    use HasFactory;

    protected $table = 'calificaciones';
    protected $primaryKey = 'id_calificacion';
    
    protected $fillable = [
        'id_postulacion',
        'id_usuario_emisor',
        'id_usuario_receptor',
        'puntaje',
    ];

    //Relacion con el usuario que envía la calificación
    public function emisor()
    {
        return $this->belongsTo(UsuarioBeneficiario::class, 'id_usuario_emisor', 'id_usuario_beneficiario');
    }

    //Relacion con el usuario que recibe la calificación
    public function receptor()
    {
        return $this->belongsTo(UsuarioBeneficiario::class, 'id_usuario_receptor', 'id_usuario_beneficiario');
    }

    //Relacion con la postulación
    public function postulacion()
    {
        return $this->belongsTo(Postulacion::class, 'id_postulacion', 'id_postulacion');
    }
}
