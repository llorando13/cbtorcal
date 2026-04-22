 // Función para manejar el evento de recarga de la página
 function handleBeforeUnload(e) {
    // Verificar si se ha enviado el formulario
    var formSubmitted = document.querySelector('form').getAttribute('data-submitted');
    if (!formSubmitted) {
        // Mostrar la alerta personalizada
        var confirmationMessage = '¡Atención! Aún no has guardado tus cambios. ¿Estás seguro de que quieres abandonar la página?';
        // Establecer el mensaje de confirmación
        (e || window.event).returnValue = confirmationMessage;
        return confirmationMessage;
    }
}

// Agregar el manejador de eventos beforeunload
window.addEventListener("beforeunload", handleBeforeUnload);

// Función para eliminar el manejador de eventos beforeunload
function removeBeforeUnloadHandler() {
    window.removeEventListener("beforeunload", handleBeforeUnload);
}


