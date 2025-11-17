$(document).ready(function() {
    let boton_salidor = $('#boton_salidor');
    boton_salidor.click(function() {
        $.ajax({
            url: '/logout-usuario',
            type: 'GET',
            dataType: 'json',
            success: function(respuesta) {
                Swal.fire({
                    icon: 'success',
                    title: 'Cerrando sesion',
                    text: 'Esperamos que vuelvas pronto',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = '/';
                });
            }
        });
    });
});