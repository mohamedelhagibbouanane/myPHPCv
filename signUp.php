<?php
// -------------------------------------------------------
// USER REGISTRATION SCRIPT
// -------------------------------------------------------

// Iniciar sesión PHP
// Necesario para usar variables de sesión ($_SESSION)
// y mantener información entre páginas.
session_start();

// Incluir funciones reutilizables
// Contiene funciones como connectToDataBase(), executeQuery(), cleanInputs(), getUserIP(), etc.
require("./library/reusedFunctions.php");

// Inicializar variables para almacenar errores o mensajes de éxito
$error = '';

// -------------------------------------------------------
// 1. Verificar si el usuario YA está logeado
// -------------------------------------------------------
// Si la variable de sesión "user" existe, significa que el usuario
// ya está logeado y no necesita registrarse de nuevo.
// Redirigir al índice en ese caso.
if (isset($_SESSION["user"])) {
    header("Location: index.php");
    exit;
}

// -------------------------------------------------------
// 2. Verificar si se envió el formulario de registro (POST)
// -------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == 'POST') {

    // ---------------------------------------------------
    // 2.1 Capturar y sanear inputs del formulario
    // ---------------------------------------------------
    // cleanInputs() elimina caracteres peligrosos y espacios innecesarios.
    // Para el username, también convierte a minúsculas y elimina etiquetas HTML.
    $name      = cleanInputs($_POST['name'], 'user');
    $user      = cleanInputs($_POST['user'], 'user');
    $email     = cleanInputs($_POST['email'], 'email');
    $password1 = cleanInputs($_POST['password1'], 'password');
    $password2 = cleanInputs($_POST['password2'], 'password');

    // ---------------------------------------------------
    // 2.2 Obtener la IP del usuario
    // ---------------------------------------------------
    // getUserIP() devuelve la IP del cliente
    $ip = getUserIP();

    // ---------------------------------------------------
    // 2.3 Validar campos vacíos
    // ---------------------------------------------------
    // Antes de interactuar con la DB, verificar que todos los campos obligatorios estén completos
    if (empty($name) || empty($user) || empty($email) || empty($password1) || empty($password2)) {
        $error .= '<li>Complete all required fields</li>';
    } else {

        // ---------------------------------------------------
        // 2.4 Verificar si el usuario o correo ya existe
        // ---------------------------------------------------
        $sqlQuery   = "SELECT * FROM users WHERE user = :user OR email = :email LIMIT 1";
        $dsn        = "mysql:host=localhost;dbname=loginfinalversion;charset=utf8mb4";
        $dbUser     = "root";
        $dbPassword = "";
        $result     = executeQuery($dsn, $dbUser, $dbPassword, $sqlQuery, [':user' => $user, ':email' => $email], false);

        if ($result) {
            // Usuario o correo ya existe
            $error .= '<li>This username or email already exists</li>';
        } else {

            // ---------------------------------------------------
            // 2.5 Si el usuario no existe, verificar contraseñas
            // ---------------------------------------------------
            if ($password1 === $password2) {

                // Si las contraseñas coinciden → hashearlas antes de guardar
                // password_hash() usa BCRYPT por defecto, seguro para almacenar contraseñas
                $password = password_hash($password1, PASSWORD_DEFAULT);

                // ---------------------------------------------------
                // 2.6 Insertar nuevo usuario en la base de datos
                // ---------------------------------------------------
                $sqlQuery = "INSERT INTO users (user, fullname, email, pass, ip) 
                             VALUES (:user, :fullname, :email, :pass, :ip)";

                executeQuery($dsn, $dbUser, $dbPassword, $sqlQuery, [
                    ':user'     => $user,
                    ':fullname' => $name,
                    ':email'    => $email,
                    ':pass'     => $password,
                    ':ip'       => $ip
                ], false);

                // Después de registrar, redirigir a la página de login
                header('Location: signIn.php');
                exit; // Siempre salir después de un header redirect
            } else {
                // Si las contraseñas no coinciden → mostrar error
                $error .= '<li>Passwords do not match</li>';
            }
        }
    }
}

// -------------------------------------------------------
// 3. Cargar la vista del formulario de registro
// -------------------------------------------------------
// Incluir archivo que contiene el HTML del formulario (signUp.view.php)
// Los errores o mensajes se mostrarán allí.
require("views/signUp.view.php");
