
$(document).ready(function() {
    if (window.location.pathname === '/') { //Si ya se encuentra en la bienvenida, entonces retorna
        return;
    }
    Swal.fire({ //y si no pues muestra el modal de sesion caducada y redirige a la bienvenida
        icon: 'warning',
        title: 'Sesión caducada',
        text: 'Su sesión ha expirado. Por favor, inicie sesión nuevamente.',
        timer: 2500,
        showConfirmButton: false
    }).then(() => {
        window.location.href = '/';
        if (window.location.href === '/') {
            return;
        }
    });

});