<?php
// -------------------------------------------------------
// LOGOUT SCRIPT
// -------------------------------------------------------

// Incluir funciones reutilizables
require("./library/reusedFunctions.php");

// Destruir la sesión actual para cerrar la sesión del usuario
destroySession();

// Redirigir al usuario a la página de inicio de sesión
header("Location: index.php");

// Detener la ejecución del script
exit;
?>
