// Obtener el elemento con la clase '.status'
var statusElement = document.querySelector('.status');

// Verificar si el elemento existe antes de intentar manipularlo
if (statusElement !== null) {
    setTimeout(() => {
        statusElement.style.display = 'none';
    }, 5000);
} else {
    console.warn('El elemento con la clase ".status" no fue encontrado.');
}
