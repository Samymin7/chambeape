document.addEventListener("DOMContentLoaded", function () {

    const userId = window.USER_ID; 
    const badge = document.getElementById("noti-count"); // numerito de la campana
    const modalLista = document.getElementById("lista-notificaciones");

    //Cargar numero de notificaciones no leidas
    function cargarNoLeidas() {
        fetch(`/notificaciones/no-leidas/${userId}`)
            .then(res => res.json())
            .then(data => {
                // Si no hay no leidas oculto el numerito
                if (data.total === 0) {
                    badge.style.display = "none";
                } else {
                    badge.style.display = "block";
                    badge.innerText = data.total;
                }
            });
    }

    //Al hacer click en la campana, cargar notificaciones y abrir modal
    document.getElementById("btn-campana").addEventListener("click", function () {

        //Cargar todas las notificaciones en el modal
        fetch(`/notificaciones/${userId}`)
            .then(res => res.json())
            .then(data => {

                modalLista.innerHTML = "";

                data.forEach(n => {
                    modalLista.innerHTML += `
                        <div class="noti-item ${n.leido ? '' : 'no-leido'}">
                            <strong>${n.titulo}</strong><br>
                            <span>${n.mensaje}</span>
                        </div>
                    `;
                });

                //Marcar como leidas cuando abro el modal
                fetch(`/notificaciones/marcar-leidas/${userId}`, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    }
                }).then(() => cargarNoLeidas());

            });
    });
    cargarNoLeidas();
});
