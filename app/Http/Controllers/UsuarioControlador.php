<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuarios\Usuario;
use App\Models\Usuarios\UsuarioBeneficiario;
use Illuminate\Support\Facades\Hash;

class UsuarioControlador extends Controller
{
   
    //validacion de sesion
    private function verificarSesion(Request $request)
    {
        return $request->session()->get('rol_usuario');
    }


    //Metodo para registrar usuario
    public function registrarUsuario(Request $request)
    {
        
        $usuario = new Usuario(); //validacion de existencia de correo electronico
        if($usuario->existeEmail($request->input('email'))){
            return response()->json(['error' => 'El correo ya está registrado.'], 409);
        }

        //Creando el usuario padre
        $usuario->nombres = $request->input('nombres');
        $usuario->apellidos = $request->input('apellidos');
        $usuario->email = $request->input('email');
        $usuario->password = Hash::make($request->input('password'));    
        $usuario->estado = 'activo';
        $usuario->celular = $request->input('celular');
        $usuario->save();


        //Creando el usuario beneficiario asociado, no es necesario asignar el id porque se autorelaciona solo
        $usuario_beneficiario = new UsuarioBeneficiario();


        //validacion en caso el DNI ya exista, de esta forma debido a las relaciones entre tablas de la base de datos
        if($usuario_beneficiario->existeDNI($request->input('DNI'))){
            //Eliminando el usuario creado previamente para mantener la integridad
            $this->eliminarUsuarioErrorBeneficiario($request, $usuario->id_usuario);
            return response()->json(['error' => 'El DNI ya está registrado.'], 409);
        }

        $usuario_beneficiario->rol_usuario = $request->input('rol_usuario');
        $usuario_beneficiario->fecha_nacimiento = $request->input('fecha_nacimiento');
        $usuario_beneficiario->DNI = $request->input('DNI');
        $usuario->usuarioBeneficiario()->save($usuario_beneficiario);
        //respuesta de confirmacion
        if ($usuario_beneficiario->wasRecentlyCreated) {
            return response()->json(['ok' => true, 'mensaje' => 'Usuario registrado exitosamente.']);
        } else {
            return response()->json(['error' => 'Error al registrar el usuario.'], 500);
        }

    }

    //Metodo usado para iniciar sesion segun rol de usuario respecto a la relacion de tablas de especializacion
    public function verificarRolUsuario(Request $request){
        $rol_usuario = $request->input('rol_usuario');
        switch ($rol_usuario) {
            case 'usuario':
                return $this->iniciarSesionBeneficiario($request);
            case 'admin':
                //falta implementar la funcionalidad de admin (proximamente)
                return response()->json(['error' => 'Funcionalidad de admin no implementada.'], 501);
            default:
                return response()->json(['error' => 'Rol de usuario no válido.'], 400);
        }
    }


    //metodo usado para mantener la integridad en caso de error al crear el usuario beneficiario
    public function eliminarUsuarioErrorBeneficiario(Request $request, $id_usuario)
    {
        $usuario = Usuario::find($id_usuario);

        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado.'], 404);
        }
        // Eliminar el usuario
        $usuario->delete();

        return response()->json(['ok' => true, 'mensaje' => 'Usuario eliminado exitosamente.']);
    }


    //Metodo de inicio de sesion para usuario beneficiario
    public function iniciarSesionBeneficiario(Request $request){
        $email = $request->input('email');
        $password = $request->input('password');

        $usuarioModel = new Usuario();
        $usuario = $usuarioModel->verificarCredenciales($email, $password);

        if ($usuario ) {
            // Credenciales válidas, iniciar sesión
            $usuario_beneficiario = $usuario->usuarioBeneficiario;

            if(!$usuario_beneficiario){
                return response()->json(['error' => 'El usuario no tiene un rol válido.'], 403);
            }
            $request->session()->put('usuario_id', $usuario_beneficiario->id_usuario_beneficiario);
            $request->session()->put('rol_usuario', $usuario_beneficiario->rol_usuario);
            $request->session()->put('nombres', $usuario->nombres);
            $request->session()->put('apellidos', $usuario->apellidos);
            $request->session()->put('email', $usuario->email);
            $request->session()->put('rol_usuario', $usuario_beneficiario->rol_usuario);
            
            return response()->json(['ok' => true, 'mensaje' => 'Inicio de sesión exitoso', 'rol_usuario' => $usuario_beneficiario->rol_usuario]);
        } else {
            // Credenciales inválidas, redirigir con error
            return response()->json(['Error, credenciales incorrectas' => false], 401);
        }
    }
  
    //metodo para cerrar sesion
    public function logoutUsuario(Request $request)
    {
        /*if ($resp = $this->verificarSesion($request)) {
            return $resp; // Si no hay sesión, devuelve el 401
        }*/
        $request->session()->flush();
        return response()->json(['ok' => true, 'mensaje' => 'Sesión cerrada exitosamente.']);
    }

    //añadido
    public function retornarVista(Request $request){
        $rol_usuario = $this->verificarSesion($request);
        if(!$rol_usuario){
            return response()->json(['error' => 'No autorizado. Sesión no iniciada.'], 401);
        }
        switch ($rol_usuario) {
            case 'empleador':
                return view('index_empleador');
            case 'empleado':
                return view('index_empleado');
            default:
                return response()->json(['error' => 'Rol de usuario no válido.'], 400);
        }
    }
}
