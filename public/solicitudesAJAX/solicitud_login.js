$(document).ready(function() {

    let boton_logeador = $('#boton_logeador');

    boton_logeador.click(function() {
        let correo = $('#correo').val(); //recuperar valores de los campos
        let contrasena = $('#password').val();
        let rol_usuario = $('input[name="rol_usuario"]:checked').val();

        if(!correo || !contrasena || !rol_usuario) { //validar que no esten vacios
            Swal.fire({
                icon: 'warning',
                title: 'Campos incompletos',
                text: 'Por favor, completa todos los campos antes de continuar.',
                confirmButtonColor: '#d68e30ff'
            });
            return;
        }
        $.ajax({ //peticion ajax para login
            url: '/login-usuario',
            type: 'POST',
            data: {
                email: correo,
                password: contrasena,
                rol_usuario: rol_usuario
            },
            dataType: 'json',
            success: function(respuesta) { //cuando el status sea 200 (sin errores)
                console.log(respuesta);
                Swal.fire({
                    icon: 'success',
                    title: 'Inicio de sesión exitoso',
                    text: 'Redirigiendo...',
                    showConfirmButton: false,
                    timer: 6500
                }).then(() => {
                    window.location.href = '/redireccion_segun_rol'; //redireccionar a la vista principal segun el rol
                    /*
                    if(respuesta.rol_usuario === 'empleado'){
                        window.location.href = '/index_empleado';
                    }else if(respuesta.rol_usuario === 'empleador'){
                        window.location.href = '/index_empleador';
                    }*/
                });
                
            },
            error: function(xhr, status, error) { //manejo de errores devueltos por el controlador
                if(xhr.status === 401){
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de inicio de sesión',
                        text: 'Credenciales incorrectas. Por favor, intenta nuevamente.',
                        confirmButtonColor: '#d68e30ff'
                    });
                }
                if(xhr.status === 403){
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de inicio de sesión',
                        text: 'Este usuario esta baneado.',
                        confirmButtonColor: '#d68e30ff'
                    });
                }
                
            }

        });
    });    
});