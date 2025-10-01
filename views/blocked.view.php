<!DOCTYPE html>
<!-- Declaración del tipo de documento: HTML5 -->

<html lang="es">
<!-- Elemento raíz del HTML, con el idioma principal configurado en español -->

<head>
    <meta charset="UTF-8">
    <!-- Codificación de caracteres UTF-8, permite acentos y caracteres especiales -->

    <meta name="author" content="Mohamed El Hagib Bouanane">
    <!-- Autor del documento -->

    <meta name="description" content="My PHP CV">
    <!-- Breve descripción de la página, útil para SEO -->

    <meta name="keywords" content="PHP,HTML,JavaScript,Bootstrap,CSS">
    <!-- Palabras clave para motores de búsqueda -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Hace que la página sea responsive: se adapta a móviles y tablets -->

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Librería de iconos vectoriales de Bootstrap, se usan con clases tipo 'bi bi-icono' -->

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Framework CSS de Bootstrap para estilos y grid responsive -->

    <!-- Custom CSS -->
    <link rel="stylesheet" href="./css/style.css">
    <!-- Estilos personalizados del proyecto -->

    <title>Sign Up Screen</title>
    <!-- Título que aparece en la pestaña del navegador -->

    <link rel="icon" type="image/x-icon" href="./images/favicon.png">
    <!-- Favicon que aparece en la pestaña del navegador -->
</head>

<body class="container bg-dark text-danger">
    <!-- Inicio del body -->
    <!-- 'container': limita el ancho del contenido y centra la página -->
    <!-- 'bg-dark': fondo oscuro -->
    <!-- 'text-danger': texto en color rojo por defecto -->

    <div class="d-flex justify-content-center align-items-center min-vh-100 flex-column">
        <!-- Contenedor centrado tanto vertical como horizontalmente -->
        <!-- 'd-flex': activa Flexbox -->
        <!-- 'justify-content-center': centra horizontalmente -->
        <!-- 'align-items-center': centra verticalmente -->
        <!-- 'min-vh-100': altura mínima igual al 100% de la ventana -->
        <!-- 'flex-column': organiza los elementos en columna -->

        <h1 class="text-danger">Ha violado la regla de esta comunidad</h1>
        <!-- Mensaje principal en rojo -->

        <p>Su cuenta ha sido temporalmente bloqueada</p>
        <!-- Mensaje secundario de advertencia -->
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap JS con Popper incluido: necesario para dropdowns, tooltips, modales y otros componentes interactivos -->

</body>

</html>