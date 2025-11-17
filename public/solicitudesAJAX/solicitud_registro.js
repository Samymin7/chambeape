$(document).ready(function() {

    let boton_registrador = $('#boton_registrador');

    boton_registrador.click(function() {
        let nombre = $('#nombres').val(); //recuperar valores de los campos
        let apellido = $('#apellidos').val();
        let correo = $('#email').val();
        let contrasena = $('#password').val();
        let rol_usuario = $('#rol').val().toLowerCase(); //Minusculas para estandarizar la entrada
        let celular = $('#celular').val();
        let fecha_nacimiento = $('#fecha_nacimiento').val();
        let DNI = $('#DNI').val();

        //validaciones basicas de los campos antes de enviar la solicitud, validaciones de vacios 
        if(!nombre || !apellido || !correo || !contrasena || !rol_usuario || !celular || !fecha_nacimiento || !DNI) {
            Swal.fire({
                icon: 'warning',
                title: 'Campos incompletos',
                text: 'Por favor, completa todos los campos antes de continuar.',
                confirmButtonColor: '#d68e30ff'
            });
            return;
        }

        

        if(!correo.includes('@')) { //validacion basica de correo
            Swal.fire({
                icon: 'warning',
                title: 'Correo inválido',
                text: 'Por favor, ingresa un correo electrónico válido.',
                confirmButtonColor: '#d68e30ff'
            });
            return;
        }


        if(contrasena.length < 8) { //validacion basica de contraseña
            Swal.fire({
                icon: 'warning',
                title: 'Contraseña débil',
                text: 'La contraseña debe tener al menos 8 caracteres.',
                confirmButtonColor: '#d68e30ff'
            });
            return;
        }

        if(DNI.length !== 8 || isNaN(DNI)) { //validacion basica de DNI
            Swal.fire({
                icon: 'warning',
                title: 'DNI inválido',
                text: 'El DNI debe tener exactamente 8 dígitos numéricos.',
                confirmButtonColor: '#d68e30ff'
            });
            return;
        }
        if(celular.length < 9 || isNaN(celular)) { //validacion basica de celular
                Swal.fire({
                    icon: 'warning',
                    title: 'Celular inválido',
                    text: 'El número de celular debe tener al menos 9 dígitos numéricos.',
                    confirmButtonColor: '#d68e30ff'
                });
            return;
        }

        

        $.ajax({  //peticion ajax para registro
            url: '/registrar-usuario',
            type: 'POST',
            data: {
                nombres: nombre,
                apellidos: apellido,
                email: correo,
                password: contrasena,
                rol_usuario: rol_usuario,
                celular: celular,
                fecha_nacimiento: fecha_nacimiento,
                DNI: DNI
            },
            dataType: 'json',
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Registro exitoso!',
                    text: 'Tu cuenta ha sido creada correctamente.',
                    confirmButtonColor: '#d68e30ff'
                });
            },
            error: function(xhr) { //Esto maneja los errores devueltos por el servidor que son diferentes al status 200
                if (xhr.status === 409) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Estos datos ya están en uso',
                        text: xhr.responseJSON.error || 'El correo ya está en uso.',
                        confirmButtonColor: '#d33'
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Error inesperado',
                        text: 'Intenta nuevamente más tarde.',
                        confirmButtonColor: '#d33'
                    });
                }
            }
        });
    });
    
});