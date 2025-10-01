<?php

// -------------------------------------------------------
// LOGIN SCRIPT WITH SESSION AND PASSWORD VERIFICATION
// -------------------------------------------------------

// Iniciar sesión PHP para manejar usuarios logeados
session_start();

// Incluir lógica de bloqueo de IP (comentada aquí, pero puede activarse si se usa)
// require("./ipblock.php");

// Incluir funciones reutilizables (limpieza de inputs, conexión DB, etc.)
require("./library/reusedFunctions.php");

// -------------------------------------------------------
// Inicializar variable de error
// -------------------------------------------------------
$error = "";

// -------------------------------------------------------
// 1. Verificar si el formulario fue enviado mediante POST
// -------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ---------------------------------------------------
    // 1.1 Capturar y sanear inputs del formulario
    // ---------------------------------------------------
    // cleanInputs() elimina caracteres peligrosos y espacios extra
    // Para 'user', también convierte a minúsculas y escapa HTML
    $user     = cleanInputs($_POST["user"], 'user');
    $password = cleanInputs($_POST["password"], 'password');

    // ---------------------------------------------------
    // 1.2 Configuración de conexión a la base de datos
    // ---------------------------------------------------
    $dsn        = "mysql:host=localhost;dbname=loginfinalversion;charset=utf8mb4";
    $dbUser     = "root";
    $dbPassword = "";

    // ---------------------------------------------------
    // 1.3 Preparar query SQL para buscar al usuario
    // ---------------------------------------------------
    $sqlQuery = "SELECT * FROM users WHERE user = :user LIMIT 1";

    // Ejecutar consulta usando executeQuery()
    // false → esperamos una sola fila
    $result = executeQuery($dsn, $dbUser, $dbPassword, $sqlQuery, [':user' => $user], false);

    // ---------------------------------------------------
    // 1.4 Verificar si la IP del usuario está bloqueada
    // ---------------------------------------------------
    if ($result['ipStatus'] != 'BLOCKED') {

        // Guardar datos del usuario en sesión
        $_SESSION['rol']      = $result['rol'];
        $_SESSION['fullname'] = $result['fullname'];
        $_SESSION['email']    = $result['email'];

        // ---------------------------------------------------
        // 1.5 Verificar si el usuario existe
        // ---------------------------------------------------
        if (!$result) {
            // Usuario no encontrado
            $error .= '<li>You do not have an account, please sign up first</li>';

            // Opcional: redirigir a página de registro
            // header('Location: registrate.php');
            // exit;

        } else {
            // ---------------------------------------------------
            // 1.6 Usuario encontrado → verificar contraseña
            // ---------------------------------------------------
            if (password_verify($password, $result['pass'])) {
                // Contraseña correcta
                // Guardar username en sesión para marcar usuario como logeado
                $_SESSION['user'] = $user;

                // Redirigir a la página principal
                header('Location: index.php');
                exit; // Siempre salir después de un header redirect
            } else {
                // Contraseña incorrecta
                $error .= '<li>Incorrect password</li>';
            }
        }
    } else {
        // ---------------------------------------------------
        // IP bloqueada → redirigir a página de bloqueo
        // ---------------------------------------------------
        header('location:blocked.php');
        exit;
    }
}

// -------------------------------------------------------
// Cargar la vista del formulario de login
// -------------------------------------------------------
require("views/signIn.view.php");
