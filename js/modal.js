// Espera a que el DOM esté completamente cargado antes de ejecutar el código
document.addEventListener('DOMContentLoaded', function () {
    
    // Se obtienen referencias a los elementos del DOM necesarios
    const modal = document.getElementById('modal');              // Modal de confirmación
    const confirmBtn = document.getElementById('confirm');       // Botón de confirmación dentro del modal
    const actionsForm = document.getElementById('actionsForm');  // Formulario que se enviará al confirmar

    // Se ejecuta cada vez que se abre el modal (evento de Bootstrap 5)
    modal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget; // Botón que disparó la apertura del modal
        userId = button.getAttribute('data-userid'); // Se obtiene el atributo 'data-userid' (opcional si se usara más adelante)

        // Cambia el texto del cuerpo del modal dinámicamente
        modal.querySelector('.modal-body').textContent = 
            `¿Está seguro que desea eliminar los usuarios seleccionados?`;
    });

    // Se ejecuta cuando se hace clic en el botón de confirmación del modal
    confirmBtn.addEventListener('click', function () {
        // Crea un input oculto para indicar la acción que se está realizando (eliminación)
        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';     // No se mostrará en el formulario
        actionInput.name = 'delete';     // Nombre del parámetro que se enviará
        actionInput.value = '1';         // Valor que indica que se desea eliminar
        actionsForm.appendChild(actionInput); // Se agrega el input al formulario

        // Cierra el modal utilizando la instancia de Bootstrap
        bootstrap.Modal.getInstance(modal).hide();

        // Envía el formulario al servidor (con el input oculto incluido)
        actionsForm.submit();
    });
});
