//funciones para manejar modales
function abridorModal(modal) {
    modal[0].showModal();
}

function cerradorModal(modal) {
    modal[0].showModal();
}

//funciones para manejar la visibilidad de la contraseña
function revelarContraseña(inputcontraseña){
    if(inputcontraseña.attr("type") === "password"){
        inputcontraseña.attr("type", "text");
    }else{
        inputcontraseña.attr("type", "password");
    }
}

//funcion para cambiar el icono del boton de revelar contraseña
function cambiarOjo(boton_ojo){
    if(boton_ojo.html().trim() === '<i class="fa fa-eye-slash" aria-hidden="true"></i>'){
        boton_ojo.html('<i class="fa fa-eye" aria-hidden="true"></i>');
    }else{
        boton_ojo.html('<i class="fa fa-eye-slash" aria-hidden="true"></i>');
    }
}


$(document).ready(function() {
    //recuperamos los elementos necesarios
    let inputContraseña = $('#password');
    let botonRevelar = $('#togglePassword');
    let perfilUsuario = $('#perfil_usuario');
    let botonNoti = $('#boton_noti');
    let cerradorModal = $('.cerrador_modal');
    
    //asignamos los eventos click a los elementos llamando a las funciones correspondientes
    cerradorModal.click(function() {
        let modal = $(this).closest('dialog');
        modal[0].close();
    });

    perfilUsuario.click(function() {
        let modalPerfil = $('#modal_perfil');
        abridorModal(modalPerfil);
    });

    botonNoti.click(function() {
        let modalNoti = $('#modal_notificaciones');
        abridorModal(modalNoti);
    });

    botonRevelar.click(function() {
        revelarContraseña(inputContraseña);
        cambiarOjo(botonRevelar);
    })

});