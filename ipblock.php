<?php
// -------------------------------------------------------
// IP BLOCKING SCRIPT
// -------------------------------------------------------

// Array de direcciones IP bloqueadas
// - Aquí debes añadir las IP que quieras bloquear en el formato 'x.x.x.x'.
// - Actualmente está vacío: $blocked = []; => nadie está bloqueado.
// - Si vas a almacenar muchas IPs o cambiarlas dinámicamente, considera cargarlas desde un archivo o una tabla DB.
$blocked = [];

// Obtener la IP del visitante
// - $_SERVER['REMOTE_ADDR'] devuelve la IP desde la cual el servidor recibió la conexión.
// - Atención: si usas un proxy, CDN o balanceador (Cloudflare, Nginx, etc.), REMOTE_ADDR puede contener la IP del proxy.
//   En esos casos deberías confiar en cabeceras como 'HTTP_X_FORWARDED_FOR' o 'HTTP_CLIENT_IP' *solo* si confías en el proxy.
// - Ejemplo seguro básico: comprobar primero HTTP_X_FORWARDED_FOR y caer a REMOTE_ADDR si no existe.
//   (No lo aplico aquí para no cambiar tu lógica, pero tenlo en cuenta.)
$ip = $_SERVER['REMOTE_ADDR'];

// Comprobar si la IP del visitante está en la lista de bloqueadas
// - in_array busca el valor $ip dentro del array $blocked.
// - Si hay una coincidencia, se ejecuta el bloque de bloqueo.
if (in_array($ip, $blocked)) {
    // Enviar cabecera HTTP 403 Forbidden
    // - Indica al cliente que no tiene permiso para acceder al recurso.
    header("HTTP/1.1 403 Forbidden");

    // Redirigir a una vista/plantilla que muestra la página de bloqueado
    // - Puedes mostrar un mensaje amigable o instrucciones de contacto en views/blocked.view.php
    // - Usar location después de emitir 403 es redundante en cierto modo (algunos navegadores obedecen la redirect),
    //   pero aquí lo dejas para que muestre una vista personalizada. Otra opción es incluir directamente la vista.
    header("location:views/blocked.view.php");

    // Detener la ejecución del script para evitar que el resto de la aplicación se ejecute
    exit;
}

// Si la IP no está bloqueada, el script continúa normalmente.
// (Aquí podrías colocar el resto de la aplicación o un include hacia el bootstrap de tu app)
