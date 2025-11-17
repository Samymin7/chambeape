<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notificacion extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'notificaciones';

    // Clave primaria
    protected $primaryKey = 'id_notificacion';

    // Campos que se pueden llenar
    protected $fillable = [
        'id_postulacion',
        'id_usuario_emisor',
        'id_usuario_receptor',
        'tipo_notificacion',
        'titulo',
        'mensaje',
        'fecha_envio',
        'leido',
    ];

    // 🔹 Usa created_at y updated_at
    public $timestamps = true;
}
