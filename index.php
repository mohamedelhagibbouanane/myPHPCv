<?php
// -------------------------------------------------------
// REDIRECT BASED ON LOGIN STATUS
// -------------------------------------------------------

// Iniciar sesión para acceder a las variables de sesión
session_start();

// Comprobar si el usuario NO ha iniciado sesión
if (!isset($_SESSION["user"])) {
    // Usuario no logeado → redirigir a la página de introducción
    header("location:intro.php");
    exit;
} else {
    // Usuario logeado → redirigir al contenido premium
    header("location:content.php");
    exit;
}
