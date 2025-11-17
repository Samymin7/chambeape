<?php

namespace App\Models\Usuarios;

use Illuminate\Database\Eloquent\Model;

class UsuarioBeneficiario extends Model
{
    protected $table = 'usuario_beneficiarios';
    protected $primaryKey = 'id_usuario_beneficiario';
    public $incrementing = false; // Porque no es autoincremental
    

    protected $fillable = [
        'id_usuario_beneficiario',
        'DNI',
        'rol_usuario',
        'fecha_nacimiento',
        
        // Otros campos específicos de UsuarioBeneficiario
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario_beneficiario', 'id_usuario');
        //esto devuelve el usuario asociado a este usuario beneficiario
        //relaciona el id_usuario_beneficiario de la tabla usuario_beneficiarios con el id_usuario de la tabla usuarios
    }

    public function existeDNI($DNI)
    {
        $existe = self::where('DNI', $DNI)->exists();
        if ($existe) {
            return true;
        }
        return false;
        
    }
}
