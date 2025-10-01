// Inicializamos el modal
const modal = new bootstrap.Modal(document.getElementById('modalImagen'));
const imagenModal = document.getElementById('imagenModal');

// Asignamos evento de doble click a todas las imágenes
document.querySelectorAll('.galeria').forEach(img => {
  img.addEventListener('dblclick', () => {
    imagenModal.src = img.src; // Carga la imagen seleccionada
    modal.show();              // Muestra el modal
  });
});