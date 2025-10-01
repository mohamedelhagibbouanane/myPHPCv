<!DOCTYPE html>
<html lang="es">
<!-- Documento HTML5 con idioma español -->

<head>
    <meta charset="UTF-8">
    <!-- Codificación UTF-8 para permitir caracteres especiales, tildes y eñes -->

    <meta name="author" content="Mohamed El Hagib Bouanane">
    <!-- Autor del documento -->

    <meta name="description" content="My PHP CV">
    <!-- Descripción del sitio, útil para SEO -->

    <meta name="keywords" content="PHP,HTML,JavaScript,BootStrap,CSS">
    <!-- Palabras clave del contenido, indicativo para buscadores -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Hace que la página sea responsive; escala el contenido según el ancho del dispositivo -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Incluye los iconos de Bootstrap para poder usar <i class="bi bi-icono"> -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Incluye los estilos CSS de Bootstrap desde CDN -->

    <link rel="stylesheet" href="./css/style.css">
    <!-- Archivo CSS propio para personalizaciones -->

    <title>Control de Administrador</title>
    <!-- Título de la pestaña del navegador -->

    <link rel="icon" type="image/x-icon" href="./images/favicon.png">
    <!-- Favicon de la página -->
</head>

<body class="bg-dark">
    <!-- Fondo oscuro para toda la página usando Bootstrap -->

    <header>
        <!-- Barra de navegación fija arriba -->
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top fs-5 mb-5">
            <!-- navbar-expand-lg: se expande en pantallas grandes -->
            <!-- navbar-dark: estilos para fondo oscuro -->
            <!-- fixed-top: fija la barra arriba -->
            <!-- fs-5: tamaño de fuente -->
            <!-- mb-5: margen inferior -->

            <div class="container-fluid">
                <!-- Contenedor de ancho completo -->

                <a class="navbar-brand fs-5" href="content.php#home">Inicio</a>
                <!-- Logo o nombre de marca, redirige al inicio de la página -->

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <!-- Botón hamburguesa para móvil -->
                    <span class="navbar-toggler-icon"></span>
                    <!-- Icono de hamburguesa de Bootstrap -->
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Contenido del menú colapsable en móvil -->

                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <!-- Menú principal alineado a la izquierda -->
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="content.php#about">Sobre Mi</a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#projects" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Proyectos
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="content.php#cv">Mi CV (PHP)</a></li>
                                <li><a class="dropdown-item" href="content.php#who">Quien es quien? (java Swing)</a></li>
                                <li><a class="dropdown-item" href="content.php#wordle">Wordle (Java Version)</a></li>
                                <li><a class="dropdown-item" href="content.php#iaido">Mi tienda de Iaido</a></li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#projects" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Documentos
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="content.php#cvpdf1">CV Lineal</a></li>
                                <li><a class="dropdown-item" href="content.php#cvpdf2">CV con imagen</a></li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="contactme.php#about">Contact me</a>
                        </li>
                    </ul>

                    <!-- Menú de logout alineado a la derecha -->
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="./logout.php">
                                <i class="bi bi-box-arrow-right me-1"></i>Salir
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="pt-5 mt-5">
        <!-- Sección principal con padding top para que no quede debajo del header -->

        <form method="post" action="" id="actionsForm">
            <!-- Formulario POST para enviar acciones de control (IP, rol, eliminar) -->

            <div class="container d-flex flex-column ">
                <!-- Contenedor principal de formulario, con disposición vertical -->

                <table class="table table-striped table-primary">
                    <!-- Tabla Bootstrap con rayas y estilo primario -->

                    <thead>
                        <!-- Encabezado de tabla -->
                        <th>ID</th>
                        <th>USUARIO</th>
                        <th>IP</th>
                        <th>ROL</th>
                        <th>CAMBIO DE ROL</th>
                        <th>ACCIÓN</th>

                    </thead>

                    <tbody>
                        <?php foreach ($result as $row): ?>
                            <!-- Bucle PHP que recorre cada fila del resultado $result -->

                            <tr>
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <!-- ID del usuario, protegido con htmlspecialchars para evitar XSS -->

                                <td><?= htmlspecialchars($row['user']) ?></td>
                                <!-- Nombre de usuario -->

                                <td><?= htmlspecialchars($row['ip']) ?></td>
                                <!-- IP del usuario -->



                                <td>
                                    <!-- Estado de la IP -->
                                    <?php if (strtoupper(trim($row['ipStatus'])) === 'UNBLOCKED'): ?>
                                        <span class="text-success fw-bold">DESBLOQUEADO</span>
                                    <?php else: ?>
                                        <span class="text-danger fw-bold">BLOQUEADO</span>
                                    <?php endif; ?>
                                </td>

                                <td><?= htmlspecialchars($row['rol']) ?></td>
                                <!-- Rol del usuario -->

                                <td>
                                    <!-- Checkbox para indicar cambio de rol -->
                                    <input type="checkbox" name="change[]" value="<?= htmlspecialchars($row['id']) ?>">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>

                <div class="d-flex justify-content-center mt-5">
                    <!-- Botones de acción centrados -->
                    <button class="btn btn-primary me-2" type="submit" name="block" id="block">CONTROL IP</button>
                    <button class="btn btn-primary me-2" type="submit" name="all_changerol" id="all_changerol" >CAMBIO DE ROL</button>
                    <button class="btn btn-primary me-2" type="button" name="delete" id="delete"  data-bs-toggle="modal" data-bs-target="#modal">ELIMINAR USUARIO</button>
                </div>
            </div>
        </form>

    </main>

    <footer class="bg-dark text-light py-3 mt-5">
        <!-- Pie de página con fondo oscuro y texto claro -->
        <div class="container text-center">
            <p class="mb-1">&copy; 2025 Mohamed El Hagib Bouanane | All Rights Reserved</p>
            <p class="small mb-1">Sigueme:</p>
            <p class="mb-0">
                <a href="https://www.linkedin.com/in/mohamed-el-hagib-bouanane-609204376" class="text-light text-decoration-none me-3">LinkedIn</a>
                <a href="https://github.com/mohamedelhagibbouanane?tab=repositories" class="text-light text-decoration-none me-3">GitHub</a>
            </p>
        </div>
    </footer>
  
    <!-- Modal -->
    <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="deleteConfirm" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="deleteConfirm">Confirmación de borrado</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  Esta seguro que desea eliminar al usuaio Seleccionado?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="confirm">Confirmar</button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="./js/modal.js"></script>
    <!-- JS de Bootstrap con Popper incluido para dropdowns, navbar y colapsables -->
</body>

</html>