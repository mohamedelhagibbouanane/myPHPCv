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
    <title>Sign Up Screen</title>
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
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="content.php#about">Sobre mí</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="contactme.php#about">Contactame</a>
                        </li>
                    </ul>
                    <ul class="navbar-nav ms-auto">

                        <li class="nav-item">
                            <a class="nav-link" href="./signIn.php">Iniciar Sesión</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" href="./signUp.php"></i>Registrate</a>
                        </li>

                    </ul>

                </div>
            </div>
        </nav>
    </header>
    <main>
        <!-- HOME -->
        <section id="home" class="container mt-5 pt-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <article class="bg-dark bg-opacity-75 p-4 rounded-4 shadow-lg">
                        <h1 class="mb-4 text-center">Bienvenido a mi Portafolios</h1>
                        <p class="text-light fs-5 mb-3" style="line-height: 1.7;">
                            Este sitio web, desarrollado en <strong>PHP</strong>, funciona como un currículum personal para presentarme en el mundo profesional de la informática.
                            Aquí comparto información sobre quién soy, mis intereses, mi formación académica y las tecnologías con las que trabajo.
                            El punto más destacado es mi colección de <strong>proyectos</strong>, desarrollados en distintos lenguajes y tecnologías, cada uno acompañado de capturas de pantalla y vídeos demostrativos.
                        </p>
                        <p class="text-light fs-5 mb-3" style="line-height: 1.7;">
                            Aunque un portafolio tradicional suele limitarse a mostrar proyectos y conocimientos, he preferido integrar directamente esas funcionalidades en esta misma plataforma.
                            En esta primera sección encontrarás datos generales sobre mí; para acceder al contenido <strong>completo</strong> incluyendo el CV en formato descargable, los proyectos detallados y sus demostraciones, es necesario registrarse e iniciar sesión.
                            Este paso no solo protege el contenido, sino que demuestra mis habilidades en desarrollo de formularios y autenticación de usuarios.
                        </p>
                        <p class="text-light fs-5 mb-3" style="line-height: 1.7;">
                            Si prefieres explorar sin crear una cuenta, puedes usar las credenciales <strong><code>visitor</code> / <code>visitor</code>.</strong>
                            Sin embargo, para una prueba más realista, te invito a registrarte libremente (puedes usar datos ficticios si lo deseas).
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Espero que disfrutes explorando este recorrido y que te lleves una impresión positiva sobre mi perfil y mis capacidades técnicas.
                        </p>
                    </article>
                </div>
            </div>
        </section>
        <!-- ABOUT -->
        <section id="about" class="container mt-5 pt-5">
            <div class="row align-items-center justify-content-center">

                <!-- Imagen -->
                <div class="col-md-4 text-center mb-4 mb-md-0">
                    <img src="./images/foto.jpg" alt="my foto"
                        class="img-fluid rounded-circle shadow-lg"
                        style="max-width: 230px;">
                </div>

                <!-- Texto -->
                <div class="col-md-8">
                    <article class="bg-dark bg-opacity-75 p-4 rounded-4 shadow-lg">
                        <h1 class="mb-4">Sobre mí</h1>
                        <p class="text-light fs-5 mb-3" style="line-height: 1.7;">
                            Me llamo Mohamed El Hagib Bouanane, soy un desarrollador apasionado con enfoque en backend, con una sólida formación académica y experiencia profesional.
                            Estudié en España, donde completé un Grado Superior en Electrónica, aprendiendo en profundidad sobre la configuración y resolución de problemas de redes.
                            Más adelante, impulsado por mi pasión por la programación, realicé otro Grado Superior en Desarrollo de Aplicaciones Web para sumergirme de lleno en el mundo de la informática.
                        </p>
                        <p class="text-light fs-5 mb-3" style="line-height: 1.7;">
                            Profesionalmente, trabajé durante 13 años en First Quantum Minerals, donde desempeñé varias responsabilidades que puedes consultar en mi CV si desbloqueas en contenido premium.
                            Hablo con fluidez español ,árabe y tengo un nivel intermedio de inglés y, aunque no está incluido en mi CV, también entiendo conversaciones en alemán y puedo responder cuando es necesario.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Fuera del ámbito de la programación, practico desde hace muchos años varias artes marciales japonesas, lo que ha fortalecido mi disciplina, resiliencia y capacidad de adaptación.
                            Mi objetivo profesional es seguir creciendo como desarrollador backend, contribuyendo a proyectos de impacto y ampliando mis conocimientos en PHP, Laravel y Python.
                            Aunque tengo preferencia por estas tecnologías, no me limito únicamente a ellas; siempre estoy dispuesto a aprender y adaptarme a cualquier herramienta o lenguaje que se me presente.
                        </p>
                    </article>
                </div>
            </div>
        </section>
    
    </main>
    <footer class="bg-dark text-light py-3 mt-5">
        <div class="container text-center">
            <p class="mb-3">&copy; 2025 Mohamed El Hagib Bouanane | All Rights Reserved</p>
            <p class="small mb-2 mt-1">Follow me:</p>
            <p class="mb-0">
                <a href="https://www.linkedin.com/in/mohamed-el-hagib-bouanane-609204376" class="text-light text-decoration-none me-3">LinkedIn</a>
                <a href="https://github.com/mohamedelhagibbouanane?tab=repositories" class="text-light text-decoration-none me-3">GitHub</a>
            </p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>