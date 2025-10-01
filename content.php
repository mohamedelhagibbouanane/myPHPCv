<?php

// -------------------------------------------------------
// CONTENT PAGE SCRIPT (PROTECTED)
// -------------------------------------------------------

// Iniciar sesión para acceder a las variables de sesión
session_start();

// Incluir script de bloqueo de IP
require("ipblock.php");

// Incluir funciones reutilizables (conexiones a BD, limpieza de inputs, etc.)
require("./library/reusedFunctions.php");

// -------------------------------------------------------
// Evitar que el usuario vea la página usando el botón "Atrás"
// -------------------------------------------------------
// La función noBackProtection() evita que el navegador almacene en caché esta página
// De esta forma, aunque el usuario presione "Atrás", no se mostrará el contenido previamente cargado
noBackProtection();

// -------------------------------------------------------
// Comprobar si hay sesión activa
// -------------------------------------------------------
// Si no existe la variable de sesión 'user', significa que el usuario no ha iniciado sesión
// Por seguridad, se le redirige a la página de login
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit; // Siempre terminar la ejecución tras un header redirect
}

// -------------------------------------------------------
// Cargar la vista del contenido protegido
// -------------------------------------------------------
// Solo se llega a este punto si el usuario ha iniciado sesión correctamente
require("views/content.view.php");
