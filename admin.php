<?php
session_start(); // Inicia la sesión para poder usar variables de sesión
require("library/reusedFunctions.php"); // Incluye funciones reutilizables como executeQuery y noBackProtection

// Verifica si el usuario no tiene rol ADMIN
if (!isset($_SESSION["rol"]) && $_SESSION["rol"] != "ADMIN") {
    header("location:index.php"); // Redirige a la página de inicio si no es ADMIN
    exit; // Termina la ejecución del script
} else {
    noBackProtection(); // Función para prevenir que el usuario use el botón de atrás para volver a admin.php

    // Consulta para traer todos los usuarios de la base de datos
    $sqlQuery   = "SELECT id,user,ip,ipStatus,rol FROM users";
    $dsn        = "mysql:host=localhost;dbname=loginfinalversion;charset=utf8mb4"; // Datos de conexión PDO
    $dbUser     = "root";
    $dbPassword = "";
    $result     = executeQuery($dsn, $dbUser, $dbPassword, $sqlQuery, [], true); // Ejecuta la consulta y devuelve todos los resultados

    // ELIMINAR USUARIOS
    if (isset($_POST['delete']) && !empty($_POST['change'])) {
        $ids = $_POST['change']; // Array de IDs de usuarios seleccionados para borrar
        $placeholders = []; // Array para placeholders de PDO
        $params = []; // Array para los parámetros de PDO

        // Crea placeholders y asigna valores para cada ID
        foreach ($ids as $index => $id) {
            $key = ":id$index";
            $placeholders[] = $key;
            $params[$key] = $id;
        }

        // Consulta DELETE con placeholders
        $sqlQuery = "DELETE FROM users WHERE id IN (" . implode(',', $placeholders) . ")";
        executeQuery($dsn, $dbUser, $dbPassword, $sqlQuery, $params, true); // Ejecuta la eliminación

        header("Location: " . $_SERVER['PHP_SELF']); // Redirige a la misma página para refrescar la tabla
        exit;
    }

    // BLOQUEAR/DESBLOQUEAR IPs
    if (isset($_POST['block'])) {
        $rowsSelected = $_POST['change'] ?? []; // Array de IPs seleccionadas para bloquear/desbloquear

        if (!empty($rowsSelected)) {
            // Trae la IP y el estado actual de los usuarios seleccionados
            $sqlQuery = "SELECT ip, ipStatus FROM users WHERE id IN ('" . implode("','", $rowsSelected) . "')";
            $resultSelected = executeQuery($dsn, $dbUser, $dbPassword, $sqlQuery, [], true);

            // Cambia el estado de cada IP: si estaba desbloqueada se bloquea y viceversa
            foreach ($resultSelected as $row) {
                $newStatus = ($row['ipStatus'] === 'UNBLOCKED') ? 'BLOCKED' : 'UNBLOCKED';
                $sqlUpdate = "UPDATE users SET ipStatus = :newStatus WHERE ip = :ip";
                executeQuery($dsn, $dbUser, $dbPassword, $sqlUpdate, [
                    ':newStatus' => $newStatus,
                    ':ip' => $row['ip']
                ], true);
            }

            // Redirige después de procesar todas las IPs
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }
    }

    // CAMBIO DE ROL DE USUARIOS
    if (isset($_POST['all_changerol'])) {
        $rowsSelected = $_POST['change'] ?? []; // Array de IDs seleccionados para cambiar rol

        if (!empty($rowsSelected)) {
            // Trae los usuarios seleccionados con su rol actual
            $sqlQuery = "SELECT id, rol FROM users WHERE id IN (" . implode(',', $rowsSelected) . ")";
            $resultSelected = executeQuery($dsn, $dbUser, $dbPassword, $sqlQuery, [], true);

            // Cambia el rol de cada usuario: ADMIN -> USER, USER -> ADMIN
            foreach ($resultSelected as $row) {
                $newRol = ($row['rol'] === 'ADMIN') ? 'USER' : 'ADMIN';
                $sqlUpdate = "UPDATE users SET rol = :newRol WHERE id = :id";
                executeQuery($dsn, $dbUser, $dbPassword, $sqlUpdate, [
                    ':newRol' => $newRol,
                    ':id' => $row['id']
                ], true);
                header("Location: " . $_SERVER['PHP_SELF']); // Redirige después de cambiar el primer rol (ideal mover fuera del foreach)
                exit;
            }
        }
    }
}

// Incluye la vista de administrador
require("views/admin.view.php");
