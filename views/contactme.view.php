<!DOCTYPE html>
<!-- Declaración de documento HTML5 -->

<html lang="es">
<!-- Elemento raíz del HTML, el idioma principal se establece en español -->

<head>
    <meta charset="UTF-8">
    <!-- Codificación UTF-8 para soportar todos los caracteres especiales -->

    <meta name="author" content="Mohamed El Hagib Bouanane">
    <!-- Autor del documento -->

    <meta name="description" content="My PHP CV">
    <!-- Descripción corta de la página, útil para SEO -->

    <meta name="keywords" content="PHP,HTML,JavaScript,Bootstrap,CSS">
    <!-- Palabras clave para motores de búsqueda -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Hace la página responsive: ajusta el ancho al dispositivo -->

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Librería de iconos de Bootstrap para usar dentro de inputs o botones -->

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Framework CSS para layout y estilos. Bootstrap usa un sistema de 12 columnas responsive -->

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="./css/style.css">
    <!-- Estilos propios del proyecto -->

    <title>Sign Up Screen</title>
    <!-- Título que aparece en la pestaña del navegador -->

    <link rel="icon" type="image/x-icon" href="./images/favicon.png">
    <!-- Ícono que aparece en la pestaña del navegador -->
</head>

<body class="bg-dark">
    <!-- Cuerpo del documento -->
    <!-- 'bg-dark': clase de Bootstrap que aplica fondo negro oscuro -->
    <!-- Se podrían combinar otras clases como 'text-light' para texto claro -->

    <header>
        <!-- Sección de cabecera -->
        <nav class="navbar navbar-expand-lg navbar-dark fs-6 fixed-top">
            <!-- Componente navbar de Bootstrap -->
            <!-- 'navbar-expand-lg': la navbar se expande horizontalmente en pantallas grandes -->
            <!-- 'navbar-dark': textos y enlaces claros sobre fondo oscuro -->
            <!-- 'fs-5': tamaño de fuente 5 de Bootstrap -->
            <!-- 'fixed-top': navbar fija en la parte superior, siempre visible al hacer scroll -->

            <div class="container-fluid">
                <!-- Contenedor full width de Bootstrap -->

                <a class="navbar-brand fs-6" href="content.php#home">Inicio</a>
                <!-- Enlace que funciona como "marca" o logo -->
                <!-- 'navbar-brand': estilo de Bootstrap para marca -->
                <!-- 'fs-5': tamaño de fuente -->

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <!-- Botón de colapso en dispositivos pequeños -->
                <!-- 'navbar-toggler': estilo de botón toggle -->
                <!-- 'data-bs-toggle="collapse"': indica que colapsa/expande contenido -->
                <!-- 'data-bs-target="#navbarSupportedContent"': objetivo a colapsar -->

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Contenido que colapsa en pantallas pequeñas -->
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <!-- Lista de enlaces de navegación -->
                        <!-- 'me-auto': margen a la derecha automático, empuja elementos hacia la izquierda -->
                        <!-- 'mb-2': margen inferior para pantallas pequeñas -->
                        <!-- 'mb-lg-0': sin margen inferior en pantallas grandes -->
                        <?php if (!isset($_SESSION['user'])): ?>
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="content.php#about">Sobre mi</a>
                                <!-- Link a sección About me -->
                                <!-- 'nav-link': estilo de enlace de navbar -->
                                <!-- 'active': marca visual de sección actual -->
                            </li>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['user'])): ?>
                            <!-- Contenido solo visible si hay usuario logueado -->

                            <li class="nav-item dropdown">
                                <!-- Dropdown menu de Projects -->
                                <a class="nav-link dropdown-toggle" href="#projects" role="button" data-bs-toggle="dropdown" aria-expanded="false">proyectos</a>
                                <!-- 'dropdown-toggle': indica que este link despliega un dropdown -->
                                <!-- 'data-bs-toggle="dropdown"': habilita dropdown de Bootstrap -->
                                <ul class="dropdown-menu">
                                    <!-- Menú desplegable -->
                                    <li><a class="dropdown-item" href="content.php#cv">Mi Cv(PHP)</a></li>
                                    <!-- 'dropdown-item': estilo de enlace dentro del dropdown -->
                                    <li><a class="dropdown-item" href="content.php#who">¿Quien es quien? (Java Swing)</a></li>
                                    <li><a class="dropdown-item" href="content.php#wordle">Wordle (Java Version)</a></li>
                                    <li><a class="dropdown-item" href="content.php#iaido">Mi tienda de Iaido</a></li>
                                </ul>
                            </li>

                            <li class="nav-item dropdown">
                                <!-- Dropdown de documentos descargables -->
                                <a class="nav-link dropdown-toggle" href="#projects" role="button" data-bs-toggle="dropdown" aria-expanded="false">Documentos</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="content.php#cvpdf1">CV Lineal</a></li>
                                    <li><a class="dropdown-item" href="content.php#cvpdf2">CV Con imagen</a></li>
                                </ul>
                            </li>
                               <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="content.php#galery">Mi Galería</a>
                        </li>
                    </ul>
                <?php endif; ?>

                <ul class="navbar-nav ms-auto">
                    <!-- Menú a la derecha -->
                    <!-- 'ms-auto': margen izquierdo automático para empujar elementos a la derecha -->

                    <?php if ((isset($_SESSION['user'])) && (isset($_SESSION['rol']) && ($_SESSION['rol'] == 'ADMIN'))): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="./admin.php"><i class="bi bi-gear me-1"></i>Panel de administrador</a>
                            <!-- Link al panel admin, solo para ADMIN -->
                            <!-- 'me-1': margen a la derecha del icono -->
                        </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <?php if (isset($_SESSION['user'])): ?>
                            <a class="nav-link active" href="./logout.php"><i class="bi bi-box-arrow-right me-1"></i>Cerrar Sessión</a>
                            <!-- Link de logout con icono de Bootstrap -->
                        <?php endif; ?>
                    </li>
                </ul>
                </div>
            </div>
        </nav>
    </header>

    <div style="padding-top: 70px;"></div>
    <!-- Espaciador para que la navbar fija no tape el contenido -->

    <div class="container form-frame">
        <!-- Contenedor principal del formulario -->
        <div class="d-flex justify-content-center flex-column align-items-center">
            <!-- Flexbox para centrar contenido horizontal y verticalmente -->
            <h1 class="text-center color">Formulario de Contacto</h1>
            <!-- Título del formulario centrado -->
            <h5 class="text-center text-light">Por favor complete los campos</h5>
            <!-- Subtítulo centrado y con texto claro -->
        </div>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="my-5 text-light needs-validation" novalidate method="POST">
            <!-- Formulario que se envía a sí mismo -->
            <!-- 'my-5': margen vertical Bootstrap -->
            <!-- 'text-light': texto claro sobre fondo oscuro -->
            <!-- 'needs-validation': habilita validación de Bootstrap -->
            <!-- 'novalidate': desactiva validación nativa del navegador -->

            <!-- Campo Full Name -->
            <div class="row justify-content-center mb-3">
                <div class="col-10 col-sm-8 col-md-6 col-lg-4">
                    <div class="input-group has-validation">
                        <!-- 'input-group': agrupa icono y input -->
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <!-- Icono dentro del input -->
                        <input type="text" class="form-control" id="fullname" placeholder="Ingrese su nombre completo " name="fullname" value="<?php if (isset($_SESSION['user'])) {
                                                                                                                                                    echo $_SESSION['fullname'];
                                                                                                                                                } ?>">
                        <!-- Input obligatorio -->
                        <div class="invalid-feedback">El nombre completo es un campo obligatorio</div>
                        <!-- Mensaje de error de Bootstrap -->
                    </div>
                </div>
            </div>

            <!-- Campo Email -->
            <div class="row justify-content-center mb-3">
                <div class="col-10 col-sm-8 col-md-6 col-lg-4">
                    <div class="input-group has-validation">
                        <span class="input-group-text"><i class="bi bi-envelope-at"></i></span>
                        <input type="email" class="form-control" id="email" placeholder="Ingrese su coorreo electrónico" required name="email" value="<?php if (isset($_SESSION['user'])) {
                                                                                                                                                            echo $_SESSION['email'];
                                                                                                                                                        } ?>">
                        <div class="invalid-feedback">El correo electrónico es campo obligatorio.</div>
                    </div>
                </div>
            </div>

            <!-- Campo Title -->
            <div class="row justify-content-center mb-3">
                <div class="col-10 col-sm-8 col-md-6 col-lg-4">
                    <div class="input-group has-validation">
                        <span class="input-group-text"><i class="bi bi-chat-left"></i></span>
                        <input type="text" class="form-control" id="title" placeholder="Ingrese el asunto" required name="title" value="<?php if (!$sent && isset($title)) {
                                                                                                                                            echo $title;
                                                                                                                                        } ?>">
                        <div class="invalid-feedback">El asunto es campo obligatorio</div>
                    </div>
                </div>
            </div>

            <!-- Campo Message -->
            <div class="row justify-content-center mb-3">
                <div class="col-10 col-sm-8 col-md-6 col-lg-4">
                    <div class="form-floating">
                        <textarea class="form-control" placeholder="Deje su mensaje" id="message" style="height:100px" required name="message">
                              <?php
                                // Si el formulario no ha sido enviado, muestra el mensaje previamente ingresado
                                if (!$sent && isset($message)) {
                                    echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
                                }
                                ?>
                        </textarea>
                        <div class="invalid-feedback">El mensaje es campo obligatorio</div>
                    </div>
                </div>
            </div>

            <!-- Mensajes de error o éxito -->
            <div class="row justify-content-center mb-3">
                <div class="col-10 col-sm-8 col-md-6 col-lg-4">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error; ?>
                        </div>
                    <?php elseif ($sent): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $sent_message; ?>
                        </div>
                    <?php endif ?>
                </div>
            </div>

            <!-- Botón Submit -->
            <div class="row justify-content-center">
                <div class="col-10 col-sm-8 col-md-6 col-lg-4">
                    <button class="btn btn-primary w-100" type="submit" name="submit">Submit</button>
                    <!-- 'btn btn-primary': botón azul estilo Bootstrap -->
                    <!-- 'w-100': ocupa todo el ancho del contenedor -->
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Script de Bootstrap con Popper.js incluido para dropdowns, tooltips y colapsables -->

    <script src="./js/validate.js"></script>
    <!-- Script personalizado para validación de formulario -->
</body>

</html>