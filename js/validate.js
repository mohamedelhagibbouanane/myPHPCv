(() => {
  'use strict'
  /*Esto es una función autoinvocada (Immediately Invoked Function Expression, IIFE).
  *Se ejecuta automáticamente cuando se carga el script.
  * "use strict" activa el modo estricto de JavaScript para evitar errores silenciosos y obligar a escribir código más seguro*/

  // Selecciona todos los formularios con la clase needs-validation
  const forms = document.querySelectorAll('.needs-validation');

  /*Convierte el NodeList en un array real usando Array.from().
Luego, con forEach, recorre cada formulario individualmente. */

  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      // Comprueba si el formulario es válido
      if (!form.checkValidity()) {
        event.preventDefault(); // evita el submit
        event.stopPropagation();
      }
      // Añade clase para que Bootstrap muestre los campos inválidos
      form.classList.add('was-validated');
    }, false);
  });
})();