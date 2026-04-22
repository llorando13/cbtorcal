const dropArea = document.getElementById("dropArea");
const fileInput = document.getElementById("archivo");

// Uso un array en lugar de de un elemento para la multiple subida de archivos
let filesArray = [];

// Evento para manejar el arrastre dentro del área
dropArea.addEventListener("dragover", (event) => {
  event.preventDefault();
  dropArea.classList.add("drag-over");
});

// Evento para manejar cuando el ratón sale del área de arrastre
dropArea.addEventListener("dragleave", () => {
  dropArea.classList.remove("drag-over");
});

// Evento para manejar el drop de archivos dentro del área de arrastre
dropArea.addEventListener("drop", (event) => {
  event.preventDefault();
  dropArea.classList.remove("drag-over");

  // Obtener los archivos arrastrados
  const files = Array.from(event.dataTransfer.files);

  // Combinar archivos nuevos con los ya existentes
  filesArray = filesArray.concat(files);

  // Actualizar el input con la nueva lista de archivos
  updateFileInput();
});

// Evento para manejar archivos seleccionados manualmente a través del input
fileInput.addEventListener("change", () => {
  dropArea.classList.remove("drag-over");

  // Agregar los archivos seleccionados a la lista de archivos
  const files = Array.from(fileInput.files);
  filesArray = filesArray.concat(files);

  // Actualizar el input con la nueva lista de archivos
  updateFileInput();
});

// Actualiza el input file con la lista de archivos completa
function updateFileInput() {
  // Crear un nuevo DataTransfer para mantener la lista de archivos
  const dataTransfer = new DataTransfer();

  // Añadir cada archivo del array a DataTransfer
  filesArray.forEach((file) => dataTransfer.items.add(file));

  // Asignar la lista de archivos a nuestro input file
  fileInput.files = dataTransfer.files;

  // Mostrar visualmente los archivos seleccionados (opcional)
  showFiles(filesArray);
}

// Función para mostrar los archivos seleccionados (opcional)
function showFiles(files) {
  const fileList = document.createElement("ul");
  fileList.className = "file-list";
  dropArea.innerHTML = "";

  files.forEach((file, index) => {
    const listItem = document.createElement("li");
    listItem.textContent = `${index + 1}. ${file.name}`;
    fileList.appendChild(listItem);
  });

  dropArea.appendChild(fileList);
}
