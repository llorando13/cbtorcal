function mostrarRespuesta() {
    const respuesta = document.querySelector('.respuesta');
    const text = document.getElementById('respuesta');
    respuesta.style.display = 'block';

    text.focus();

    document.addEventListener('click', function(event) {
        if (!respuesta.contains(event.target) && event.target.id !== 'btn-responder') {
            respuesta.style.display = 'none';
        }
    });
}
