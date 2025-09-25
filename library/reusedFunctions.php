 <?php
    // -------------------------------------------------------
    // LIBRERÍA DE FUNCIONES AUXILIARES PARA EL LOGIN/REGISTRO
    // -------------------------------------------------------

    // =======================================================
    // 1. Función: cleanInputs()
    // -------------------------------------------------------
    // Objetivo: Sanitizar (limpiar) entradas del usuario para evitar 
    //           inyecciones de HTML, JS o SQL y normalizar el dato.
    // -------------------------------------------------------
    function cleanInputs($data, $key)
    {

        switch ($key) {
            case "user":
                $data = trim($data);
                $data = strip_tags($data);
                break;


            case "email":
                $data = filter_var($data, FILTER_SANITIZE_EMAIL);
                if (!filter_var($data, FILTER_VALIDATE_EMAIL)) {
                    return false; // o lanzar error
                }
                break;

            case "password":
                $data = trim($data);
                break;
            default:
                // Limpieza general opcional
                $data = trim($data);
                $data = strip_tags($data);
        }

        return $data; // Devuelve el dato limpio
    }



    // =======================================================
    // 3. Función: destroySession()
    // -------------------------------------------------------
    // Objetivo: Cerrar la sesión del usuario completamente.
    //           Limpia variables, cookies y evita cacheo de páginas.
    // -------------------------------------------------------
    function destroySession()
    {
        session_start();
        // Limpia el array de sesión
        $_SESSION = [];
        session_unset();

        // Destruye la sesión en el servidor
        session_destroy();

        // Borra la cookie de sesión en el navegador (si existía)
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), // Nombre de la cookie de sesión
                '',             // Valor vacío
                time() - 42000, // Expirada en el pasado
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        // Desactiva la cache del navegador para que 
        // no se pueda volver atrás a páginas protegidas
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
    }

    // =======================================================
    // 4. Función: getUserIP()
    // -------------------------------------------------------
    // Objetivo: Obtener la IP pública real del cliente.
    //           Considera casos con proxy o acceso directo.
    // -------------------------------------------------------
    function getUserIP()
    {
        // Si el cliente envió la cabecera HTTP_CLIENT_IP → se usa esa
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        }
        // Si pasó por un proxy, la IP real suele estar en HTTP_X_FORWARDED_FOR
        elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            // Puede contener varias IPs separadas por coma → usamos la primera
            return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
        } else {
            // Si nada de lo anterior, devolvemos la IP directa del cliente
            return $_SERVER['REMOTE_ADDR'];
        }
    }

    // =======================================================
    // 5. Función: excuteQuery()
    // -------------------------------------------------------
    // Objetivo: Ejecutar cualquier consulta SQL (SELECT/INSERT/UPDATE/DELETE)
    //           de forma reutilizable con PDO.
    // -------------------------------------------------------
    // Parámetros:
    // - $sql       → la consulta SQL con placeholders (:usuario, etc.)
    // - $params    → array con los valores de esos placeholders
    // - $fetchAll  → si true devuelve todas las filas (SELECT * ...), 
    //                si false devuelve solo 1 fila (SELECT ... LIMIT 1)
    // - $connection → objeto PDO ya existente (opcional). 
    //                Si no se pasa, crea uno nuevo.
    // -------------------------------------------------------
    // Función genérica para ejecutar consultas SQL usando PDO
    function executeQuery($dsn, $user, $password, $sql, $params = [], $fetchAll = false, $connection = null)
    {
        try {
            // Si no nos pasan una conexión (es null), la creamos aquí
            if ($connection === null) {
                // Creamos una nueva conexión PDO con los datos pasados (DSN, usuario y contraseña)
                $connection = new PDO($dsn, $user, $password);

                // Activamos el modo de errores con excepciones (muy útil para detectar fallos)
                $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }

            // Preparamos la consulta SQL para evitar inyecciones y errores de sintaxis
            $statement = $connection->prepare($sql);

            // Ejecutamos la consulta con los parámetros (si hay)
            $statement->execute($params);

            /*
            En este punto la consulta ya se ejecutó.
            Ahora decidimos qué devolver dependiendo del tipo de consulta:
            - Si es un SELECT → devolvemos los datos.
            - Si es un INSERT, UPDATE o DELETE → devolvemos cuántas filas fueron afectadas.
        */

            // ¿La consulta es un SELECT? Comprobamos si comienza con "SELECT" (ignorando mayúsculas)
            if (stripos($sql, "SELECT") === 0) {
                /*
                Usamos operador ternario para decidir:
                - Si $fetchAll es true → queremos TODAS las filas.
                - Si es false → solo la primera.
                
                fetchAll(PDO::FETCH_ASSOC) → devuelve un array de arrays asociativos
                fetch(PDO::FETCH_ASSOC)    → devuelve solo un array asociativo con la primera fila
            */
                return $fetchAll
                    ? $statement->fetchAll(PDO::FETCH_ASSOC)
                    : $statement->fetch(PDO::FETCH_ASSOC);
            } else {
                /*
                Si no es un SELECT (es INSERT, UPDATE, DELETE, etc.)
                rowCount() devuelve cuántas filas fueron afectadas por la operación.
                Ejemplos:
                - DELETE que borra 3 filas → devuelve 3
                - UPDATE sin cambios → devuelve 0
            */
                return $statement->rowCount();
            }
        } catch (PDOException $e) {
            /*
            Si ocurre algún error al conectar o ejecutar la consulta:
            - Redirigimos a una página de error 404 personalizada
            - exit; es importante para detener por completo la ejecución del script
        */
            header("Location: views/404.php");
            exit;
        }
    }


    function noBackProtection()
    {
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
    }

   