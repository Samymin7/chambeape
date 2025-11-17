<?php

namespace App\Models\Usuarios;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';

    protected $fillable = [
        'nombres',
        'apellidos',
        'email',
        'password',
        'celular',
        'estado',
    ];

    public function existeEmail($email)
    {
        if ($this->where('email', $email)->exists()) {
            return true;
        }
        return false;
    }

    public function usuarioBeneficiario()
    {
        return $this->hasOne(UsuarioBeneficiario::class, 'id_usuario_beneficiario', 'id_usuario');
        //esto devuelve el usuario beneficiario asociado a este usuario
        //relaciona el id_usuario de la tabla usuarios con el id_usuario_beneficiario de la tabla usuario_beneficiarios
    }
    public function admin()
    {
        return $this->hasOne(Admin::class, 'id_admin', 'id_usuario');
        //esto devuelve el admin asociado a este usuario
        //relaciona el id_usuario de la tabla usuarios con el id_admin de la tabla admins
    }

    public static function verificarCredenciales($email, $password)
    {
        $usuario = self::where('email', $email)->first(); //esto devuelve el primer usuario que coincide con el email
        //si no existe el usuario o la contraseña no coincide o el estado no es activo, devuelve false
        
        if (!$usuario) {
            return false; // Usuario no existe
        }
        
        if (!Hash::check($password, $usuario->password)) {
            return false; // Contraseña incorrecta
        }
        
        if ($usuario->estado !== 'activo') {
            return false; // Usuario inactivo
        }
        
        return $usuario;
    }    
}
