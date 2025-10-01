<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="author" content="Mohamed El Hagib Bouanane">
    <meta name="description" content="My PHP CV">
    <meta name="keywords" content="PHP,HTML,JavaScript,BootStrap,CSS">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
    <title>Contenido</title>
    <link rel="icon" type="image/x-icon" href="./images/favicon.png">
</head>

<body class="bg-dark">
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top fs-6">
            <div class="container-fluid">
                <a class="navbar-brand fs-6" href="content.php#home">Inicio</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">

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
                            <a class="nav-link active" aria-current="page" href="content.php#galery">Mi Galería</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="contactme.php#about">Contact me</a>
                        </li>
                    </ul>
                    <!-- Menú de logout alineado a la derecha -->
                    <ul class="navbar-nav ms-auto">
                        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'ADMIN'): ?>

                            <li class="nav-item">
                                <a class="nav-link" href="./admin.php"><i class="bi bi-gear me-1"></i>Panel de Adminstador</a>
                            </li>

                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link active" href="./logout.php"><i class="bi bi-box-arrow-right me-1"></i>Salir</a>
                        </li>

                    </ul>


                    <!-- Pestaña visible solo si es ADMIN -->


                </div>
            </div>
        </nav>
    </header>
    <main>
        <section id="home" class="container mt-5 pt-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <?php if ($_SESSION['rol'] === 'ADMIN'): ?>
                        <article class="bg-dark bg-opacity-75 p-4 rounded-4 shadow-lg">
                            <h1 class="mb-4 text-center"><?php echo 'Hola' . ' ' . $_SESSION['fullname'] ?></h1>
                            <<p class="text-light fs-5 mb-3" style="line-height: 1.7;">
                                Bienvenido. Tu rol en esta plataforma es distinto al de los demás usuarios: ahora formas parte del equipo como <strong>moderador</strong>, lo que te otorga acceso a herramientas avanzadas de gestión y control dentro de la comunidad.
                                </p>
                                <p class="text-light fs-5 mb-3" style="line-height: 1.7;">
                                    Como moderador, tienes la capacidad de <strong>bloquear direcciones IP</strong> de usuarios que infrinjan las normas. En caso de <strong>tres bloqueos acumulados</strong> o ante conductas de alta gravedad, podrás <strong>eliminar cuentas de usuario</strong>, siempre y cuando justifiques la acción al creador del sitio vía correo electrónico.
                                </p>
                                <p class="text-light fs-5 mb-3" style="line-height: 1.7;">
                                    También puedes <strong>asignar o modificar roles de otros usuarios</strong> y <strong>editar el contenido</strong> publicado en la plataforma, asegurando así el cumplimiento de las políticas y el correcto funcionamiento del entorno.
                                </p>
                                <p class="text-light fs-5 mb-3" style="line-height: 1.7;">
                                    Este puesto exige un alto nivel de <strong>responsabilidad y criterio profesional</strong>. No se trata de un juego, sino de una función clave en el mantenimiento y la integridad del sistema. Se espera un uso ético y justificado de cada una de las herramientas asignadas.
                                </p>

                        </article>
                    
                     <?php elseif ($_SESSION['rol'] === 'USER'): ?>
                    <article class="bg-dark bg-opacity-75 p-4 rounded-4 shadow-lg">
                        <h1 class="mb-4 text-center"><?php echo 'Hola' . ' ' . $_SESSION['fullname'] ?></h1>
                        <p class="text-light fs-5 mb-3" style="line-height: 1.7;">
                            Enhorabuena,ya has accedido al contenido premium donde podrás explorar los <strong>proyectos desarrollados</strong> utilizando distintas <strong>tecnologías</strong>, cada uno acompañado de sus respectivas <strong>imágenes y vídeos demostrativos</strong>, para que puedas visualizar su funcionamiento en detalle.
                        </p>
                        <p class="text-light fs-5 mb-3" style="line-height: 1.7;">
                            También tienes disponible una versión descargable de mi <strong>currículum vitae</strong>. Esta versión ha sido editada para omitir datos personales sensibles, pero si eres <strong>reclutador</strong> o deseas contactarme, puedes hacerlo fácilmente a través del apartado <strong>“Contáctame”</strong>, que funciona correctamente, o bien mediante mi perfil de <strong>LinkedIn</strong>.
                        </p>

                    </article>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <!-- CV -->

        <section id="cv" class="container mt-5 pt-5">


            <div class="row align-items-stretch mt-5">


                <!-- Texto -->
                <div class="col-md-6 d-flex">
                    <article class="bg-dark bg-opacity-75 p-4 rounded-4 shadow-lg text-white w-100">
                        <h1 class="mb-3">Mi Cv (PHP)</h1>
                        <h2 class="mb-4">Sobre el proyecto</h2>

                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Si el usuario desea acceder al contenido premium, debe registrarse primero.
                            En esta parte del proyecto demuestro mi habilidad para crear formularios completamente funcionales
                            y para restringir el acceso a ciertos contenidos según el rol del usuario.
                            Intentar registrarse con campos vacíos o con un nombre de usuario o correo ya existente generará un error,
                            garantizando la validación adecuada del formulario.
                        </p>

                        <p class="text-light fs-5" style="line-height: 1.7;">
                            El proyecto también incluye una sección “Contáctame”, donde los usuarios pueden enviar un formulario de contacto.
                            Esta función está impulsada por PHPMailer, que envía los datos del formulario a la dirección de correo designada,
                            en este caso, mi correo personal de prueba.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Esta nueva versión ya cuenta con una pestaña que solo se desbloquea para los usuarios con el rol de administrador.
                            Desde allí, el moderador puede bloquear las direcciones IP de los usuarios seleccionados e incluso eliminar sus cuentas
                            en caso de infracciones graves.
                            Además, el administrador puede cambiar el rol de cualquier usuario sin necesidad de acceder directamente a la base de datos física,
                            facilitando así la gestión del sistema y la administración del contenido.
                        </p>

                    </article>
                </div>

                <div class="col-md-6 d-flex flex-column">
                    <!-- Video YouTube responsive -->
                    <div class="w-100 flex-fill rounded-3 shadow-lg mb-3" style="position: relative; padding-bottom: 56.25%; height: 0;">
                        <iframe
                            src="https://www.youtube.com/embed/g_8NnlDiHqY"
                            title="Video"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                            style="position: absolute; top:0; left:0; width:100%; height:100%;">
                        </iframe>
                    </div>

                    <!-- Imágenes -->
                    <img src="./images/pro11.png" class="w-100 flex-fill rounded-3 shadow-lg mb-3" alt="CV project screenshot">
                    <img src="./images/pro12.png" class="w-100 flex-fill rounded-3 shadow-lg" alt="CV project screenshot">
                </div>


            </div>
        </section>


        <!-- WHI IS WHO -->
        <section id="who" class="container mt-5 pt-5">
            <div class="row align-items-stretch">

                <!-- Texto -->
                <div class="col-md-6 d-flex ">
                    <article class="bg-dark bg-opacity-75 p-4 rounded-4 shadow-lg text-white w-100">
                        <h1 class="mb-3">¿Quien es quien?(Java Swing)</h1>
                        <h2 class="mb-4">About The Project</h2>

                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Este proyecto es un juego del tipo “Quién es quién”, desarrollado para el entretenimiento y la práctica de la lógica.
                            Para comenzar, el jugador debe registrarse antes de acceder a la pantalla del juego.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            El juego presenta un conjunto de personajes míticos como Kratos, Batman y otros,
                            junto con un panel de preguntas que el jugador puede hacer al sistema.
                            Cada respuesta es crucial y está limitada a “Sí” o “No”.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Los jugadores pueden ocultar las imágenes de los personajes para reducir las posibilidades y adivinar quién ha sido elegido por el sistema.
                            En cualquier momento pueden intentar adivinar directamente el personaje.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Cada jugador dispone de 6 intentos.
                            En el sexto intento, si aún no ha adivinado el personaje, el sistema obliga al jugador a realizar una elección final.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Cuanto más rápido identifique el jugador al personaje correcto, mayor será su puntuación.
                            Las puntuaciones se registran en la “Sala de Trofeos”, donde se pueden ver los tres mejores jugadores de todos los tiempos.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Si un jugador pierde, el sistema ofrece una revancha y siempre conserva la mejor puntuación alcanzada.
                            Para más detalles, te invito a ver el video de demostración.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            El juego cuenta con su propia introducción y música de fondo.
                            Puedes visitar mi repositorio en GitHub para echar un vistazo al código y ver cómo está estructurado.
                        </p>

                    </article>
                </div>
                <!-- Media -->

                <div class="col-md-6 d-flex flex-column">
                    <!-- Video YouTube responsive -->
                    <div class="w-100 flex-fill rounded-3 shadow-lg mb-3" style="position: relative; padding-bottom: 56.25%; height: 0;">
                        <iframe
                            src="https://www.youtube.com/embed/bfwm-DbANls"
                            title="Video"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                            style="position: absolute; top:0; left:0; width:100%; height:100%;">
                        </iframe>
                    </div>

                    <!-- Imágenes -->
                    <img src="./images/pro21.png" class="w-100 flex-fill rounded-3 shadow-lg mb-3" alt="WHO IS WHO? screenshot">
                    <img src="./images/pro22.png" class="w-100 flex-fill rounded-3 shadow-lg" alt="WHO IS WHO? screenshot">
                </div>


            </div>
        </section>

        <!-- WORDLE -->
        <section id="wordle" class="container mt-5 pt-5">
            <div class="row align-items-stretch">

                <!-- Texto -->
                <div class="col-md-6 d-flex">
                    <article class="bg-dark bg-opacity-75 p-4 rounded-4 shadow-lg text-white w-100">
                        <h1 class="mb-3">Wordle (Java Console)</h1>
                        <h2 class="mb-4">Sobre el proyecto</h2>

                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Este proyecto es un juego de Wordle basado en consola desarrollado en Java.
                            El jugador tiene 5 intentos para adivinar correctamente la palabra oculta.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            En cada intento, el programa utiliza códigos de color ANSI para ofrecer retroalimentación:
                            verde si la letra existe y está en la posición correcta,
                            amarillo si la letra existe pero está en una posición incorrecta,
                            y blanco si la letra no pertenece a la palabra.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Si el jugador no logra adivinar la palabra en los 5 intentos, el sistema ofrece una revancha.
                            Los resultados de cada partida, incluyendo la fecha y la hora, se almacenan en un archivo de texto como registro histórico.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Antes de la revancha, si el jugador escribe algo distinto de “yes” o “no”,
                            después de tres respuestas inválidas el programa activa el “Modo Apocalipsis en Tiempo de Ejecución”,
                            que fuerza el cierre de todas las aplicaciones activas.
                            Esto solo puede evitarse si la ejecución se interrumpe dentro de los 3 segundos siguientes.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            En general, este proyecto demuestra mi habilidad para combinar programación en consola con Java,
                            manejo de archivos, validación de entradas de usuario y lógica creativa.
                            Para más detalles, te invito a ver el video de demostración.
                        </p>

                    </article>
                </div>
                <!-- Media -->

                <div class="col-md-6 d-flex flex-column">
                    <!-- Video YouTube responsive -->
                    <div class="w-100 flex-fill rounded-3 shadow-lg mb-3" style="position: relative; padding-bottom: 56.25%; height: 0;">
                        <iframe
                            src="https://www.youtube.com/embed/gTUBfNHFX64"
                            title="Video"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                            style="position: absolute; top:0; left:0; width:100%; height:100%;">
                        </iframe>
                    </div>

                    <!-- Imágenes -->
                    <img src="./images/pro32.png" class="w-100 flex-fill rounded-3 shadow-lg" alt="WORDLE screenshot">
                </div>
            </div>
        </section>

        <!-- IAIDO -->
        <section id="iaido" class="container mt-5 pt-5">
            <div class="row align-items-stretch">

                <!-- Texto -->
                <div class="col-md-6 d-flex">
                    <article class="bg-dark bg-opacity-75 p-4 rounded-4 shadow-lg text-white w-100">
                        <h1 class="mb-3">My iaido shop (HTML5 and CSS)</h1>
                        <h2 class="mb-4">Sobre el proyecto</h2>

                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Este fue mi primer proyecto, una página web simple llamada “Iaido Shop”, creada únicamente con HTML y CSS.
                            En ese momento no tenía conocimientos sobre servidores ni redirecciones.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            El proyecto es completamente clicable, aunque básico, y redirige a páginas de venta de productos relacionados con la práctica real del Iaido.
                            Fue creado utilizando solo etiquetas simples y un diseño muy minimalista.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            También presté atención a los detalles que mejoran la experiencia del usuario,
                            como generar la sensación de estar dentro de un dojo japonés.
                            El usuario podía activar música de fondo —una canción tradicional japonesa (Sakura, la flor de primavera)—
                            y las fuentes fueron elegidas para transmitir un estilo oriental, reforzando la sensación de estar en Japón.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Me gusta conservar este proyecto como parte de mi currículum, no porque sea impresionante,
                            sino porque me recuerda de dónde partí.
                            Muestra que no me detengo y que mi conocimiento siempre puede seguir creciendo desde el punto en que lo dejé.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Este proyecto es humilde y sencillo, pero para mí tiene un gran valor como el primer paso de mi camino.
                            Para más detalles, te invito a ver el video de demostración.
                        </p>

                    </article>
                </div>

                <!-- MEDIA -->
                <div class="col-md-6 d-flex flex-column">
                    <!-- Video YouTube responsive -->
                    <div class="w-100 flex-fill rounded-3 shadow-lg mb-3" style="position: relative; padding-bottom: 56.25%; height: 0;">
                        <iframe
                            src="https://www.youtube.com/embed/Zapcj7cheiA"
                            title="Video"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                            style="position: absolute; top:0; left:0; width:100%; height:100%;">
                        </iframe>
                    </div>
                    <!-- Imágenes -->
                    <img src="./images/pro41.png" class="w-100 flex-fill rounded-3 shadow-lg mb-3" alt="IAIDO SHOP screenshot">
                    <img src="./images/pro42.png" class="w-100 flex-fill rounded-3 shadow-lg" alt="IAIDO SHOP screenshot">
                </div>
            </div>
            <!-- Media -->





        </section>
        <!-- PDF1 -->
        <section id="cvpdf1">
            <!-- Ver el PDF dentro de la web -->
            <h1 class="mb-5 mt-5 d-flex justify-content-center">CV Lineal</h1>
            <iframe src="./docs/cvpdf2.pdf" class="mt-5 " width="100%" height="600px" style="border:none;"></iframe>

            <!-- Botón para descargar el PDF -->
            <div class="d-flex justify-content-center">
                <a href="./docs/cvpdf1.pdf" download class="btn btn-primary btn-lg px-5 mt-5">
                    Descargar PDF
                </a>
            </div>
        </section>

        <!-- PDF2 -->
        <section id="cvpdf2">
            <h1 class="mb-5 mt-5 d-flex justify-content-center">CV con imagen</h1>
            <!-- Ver el PDF dentro de la web -->
            <iframe src="./docs/cvpdf1.pdf" width="100%" height="600px" style="border:none;"></iframe>

            <!-- Botón para descargar el PDF -->
            <div class="d-flex justify-content-center">
                <a href="./docs/cvpdf1.pdf" download class="btn btn-primary btn-lg px-5 mt-5">
                    Descargar PDF
                </a>
            </div>
        </section>
        <section id="galery" class="pt-5">
              <div class="d-flex flex-row justify-content-center pt-5 mt-5">
            <h1>Galería de Imagenes</h1>
        </div>

        <?php
        // Carpeta donde están las imágenes
        $folder = "./images/img/";
        // Traemos todos los archivos jpg y png
        $images = glob($folder . "*.{jpg,png}", GLOB_BRACE);
        ?>

        <!-- Contenedor de la galería -->
        <div class="container mt-5">
            
            <!-- Grid de Bootstrap: 1 columna en xs, 2 en sm, 3 en md -->
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                <?php foreach ($images as $index => $image): ?>
                    <div class="col">
                        <!-- Card para cada imagen -->
                        <div class="card h-100">
                            <!-- Imagen miniatura que abre un modal -->
                            <img src="<?= $image ?>" class="card-img-top" alt="Imagen <?= $index ?>" data-bs-toggle="modal" data-bs-target="#imageModal<?= $index ?>">
                        </div>
                    </div>

                    <!-- Modal individual para cada imagen -->
                    <div class="modal fade" id="imageModal<?= $index ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-xl">
                            <div class="modal-content">
                                <!-- Contenido del modal sin padding -->
                                <div class="modal-body p-0">
                                    <!-- Imagen ampliada -->
                                    <img src="<?= $image ?>" class="img-fluid w-100" alt="Imagen <?= $index ?>">
                                </div>
                                <div class="modal-footer">
                                    <!-- Botón para cerrar modal -->
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        </section>
    </main>
    <footer class="bg-dark text-light py-3 mt-1">
        <div class="container text-center">
            <p class="mb-1">&copy; 2025 Mohamed El Hagib Bouanane | All Rights Reserved</p>
            <p class="small mb-1">Follow me:</p>
            <p class="mb-0 mt-3">
                <a href="https://www.linkedin.com/in/mohamed-el-hagib-bouanane-609204376" class="text-light text-decoration-none me-3">LinkedIn</a>
                <a href="https://github.com/mohamedelhagibbouanane?tab=repositories" class="text-light text-decoration-none me-3">GitHub</a>
            </p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>