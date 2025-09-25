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
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top fs-5">
            <div class="container-fluid">
                <a class="navbar-brand fs-5" href="content.php#home">Home</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="content.php#about">About me</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#projects" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Projects
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="content.php#cv">The most important (Pure PHP)</a></li>
                                <li><a class="dropdown-item" href="content.php#who">Who is Who (java Swing)</a></li>
                                <li><a class="dropdown-item" href="content.php#wordle">Wordle (Java Version)</a></li>
                                <li><a class="dropdown-item" href="content.php#iaido">My iaido shop</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#projects" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Downloadable Documents
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="content.php#cvpdf1">Lineal CV</a></li>
                                <li><a class="dropdown-item" href="content.php#cvpdf2">CV with image</a></li>

                            </ul>
                        </li>
                    </ul>
                    <!-- Menú de logout alineado a la derecha -->
                    <ul class="navbar-nav ms-auto">
                        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'ADMIN'): ?>

                            <li class="nav-item">
                                <a class="nav-link" href="./admin.php"><i class="bi bi-gear me-1"></i>Admin Panel</a>
                            </li>

                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link active" href="./logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
                        </li>

                    </ul>


                    <!-- Pestaña visible solo si es ADMIN -->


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
                        <h1 class="mb-4 text-center">Welcome to my Website</h1>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            This website, developed in PHP, serves as a personal CV to introduce myself to the professional IT world.
                            Here, I share information about who I am, my interests, my studies, and the technologies I work with.
                            The highlight of this journey is my collection of <strong>projects</strong>, developed in several languages and technologies,
                            each showcased with screenshots and demo videos.
                            I hope you enjoy exploring this journey and that it leaves you with a positive impression.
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
                        <h1 class="mb-4">About Me</h1>
                        <p class="text-light fs-5 mb-3" style="line-height: 1.7;">
                            My name is Mohamed El Hagib Bouanane, a passionate backend-focused developer with a strong academic and professional background.
                            I studied in Spain, completing a Higher Vocational Training degree in Electronics, where I learned extensively about network setup and troubleshooting.
                            Later, driven by my passion for programming, I pursued another Higher Vocational Training degree in Web Application Development to fully immerse myself in the IT world.
                        </p>
                        <p class="text-light fs-5 mb-3" style="line-height: 1.7;">
                            Professionally, I worked for 13 years at First Quantum Minerals, where I carried out several responsibilities that you can consult in my CV.
                            I am fluent in both Spanish and Arabic, have an intermediate level of English, and although not included in my CV, I also understand German conversations and can respond when needed.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Outside of programming, I am a long-time practitioner of several Japanese martial arts, which have strengthened my discipline, resilience, and adaptability.
                            My career aspiration is to continue developing as a backend developer, contributing to impactful projects and expanding my expertise with PHP, Laravel, and Python.
                        </p>
                    </article>
                </div>
            </div>
        </section>
        <!-- CV -->
        <section id="cv" class="container mt-5 pt-5">
            <div class="row align-items-stretch">

                <!-- Texto -->
                <div class="col-md-6 d-flex">
                    <article class="bg-dark bg-opacity-75 p-4 rounded-4 shadow-lg text-white w-100">
                        <h1 class="mb-3">My CV (Pure PHP)</h1>
                        <h2 class="mb-4">About The Project</h2>

                        <p class="text-light fs-5" style="line-height: 1.7;">
                            This project was developed entirely in pure PHP, with the exception of a few button actions handled through JavaScript.
                            I created it to showcase my backend development skills using PHP.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            To access the content, users must register first.
                            Submitting an empty field or trying to register an existing username or email address will trigger an error.
                            Once successfully registered, the user can log in to access the full content.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            The project also includes a “Contact Me” section, where users can send a contact form.
                            This feature is powered by PHPMailer, which delivers the form’s data to the designated email address
                            in this case, my personal test email.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Additionally, the database records each user’s public IP address.
                            If any violation of the website’s rules occurs, the moderator with administrator privileges can block
                            that IP address or the associated email.
                            For now, this is handled through an array where the administrator manually adds blocked IPs, and
                            all content linked to those IPs is denied access.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            In future versions, a hidden menu will be implemented for administrators registered in the database,
                            allowing easier management of blocked users and content.
                            For more details, I invite you to watch the demonstration video.
                        </p>
                    </article>
                </div>
                <!-- Media -->
                <div class="col-md-6 d-flex flex-column">
                    <video class="w-100 flex-fill rounded-3 shadow-lg mb-3" controls>
                        <source src="./videos/php.mp4" type="video/mp4">
                    </video>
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
                        <h1 class="mb-3">who is who?(Java Swing)</h1>
                        <h2 class="mb-4">About The Project</h2>

                        <p class="text-light fs-5" style="line-height: 1.7;">
                            This project is a “Who’s Who” style game developed for entertainment and logic practice.
                            To start, the player must register before accessing the game screen.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            The game presents a set of mythical characters such as Kratos, Batman, and others,
                            alongside a panel of questions the player can ask the system.
                            Each answer is critical and limited to “Yes” or “No.”
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Players can hide characters’ images to narrow down possibilities and guess who the system has chosen.
                            At any moment, they can attempt to guess the character directly.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Each player has 6 attempts.
                            On the sixth attempt, if the character has not been guessed yet, the system forces the player to make a final choice.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            The faster the player identifies the correct character, the higher their score.
                            Scores are recorded in the “Trophy Room,” where the top three players of all time can be viewed.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            If a player loses, the system offers a rematch and always keeps the best score achieved.
                            For more details, I invite you to watch the demonstration video.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            The game has its own intro and background music, you can take a look at my github to get an idea of the code.
                        </p>
                    </article>
                </div>
                <!-- Media -->
                <div class="col-md-6 d-flex flex-column">
                    <video class="w-100 flex-fill rounded-3 shadow-lg mb-3" controls>
                        <source src="./videos/pro2v.mp4" type="video/mp4">
                    </video>
                    <img src="./images/pro21.png" class="w-100 flex-fill rounded-3 shadow-lg mb-3" alt="CV project screenshot">
                    <img src="./images/pro22.png" class="w-100 flex-fill rounded-3 shadow-lg" alt="CV project screenshot">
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
                        <h2 class="mb-4">About The Project</h2>

                        <p class="text-light fs-5" style="line-height: 1.7;">
                            This project is a console-based Wordle game developed in Java.
                            The player has 5 attempts to guess the hidden word correctly.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            For each guess, the program uses ANSI color codes to provide feedback:
                            green if the letter exists and is in the correct position,
                            yellow if the letter exists but is misplaced,
                            and white if the letter does not belong to the word.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            If the player fails to guess the word within 5 attempts, the system offers a rematch.
                            The results of every match, including date and time, are stored in a text file for record keeping.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Before the rematch, if the player types anything other than “yes” or “no,”
                            after three invalid responses the program activates a “Runtime Apocalypse Mode”
                            that forcefully closes all active applications.
                            This can only be avoided if the execution is interrupted within 3 seconds.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            Overall, this project demonstrates my ability to combine Java console programming,
                            file handling, user input validation, and creative logic.
                            For more details, I invite you to watch the demonstration video.
                        </p>
                    </article>
                </div>
                <!-- Media -->
                <div class="col-md-6 d-flex flex-column">
                    <video class="w-100 flex-fill rounded-3 shadow-lg mb-3" controls>
                        <source src="./videos/p3v.mp4" type="video/mp4">
                    </video>

                    <img src="./images/pro32.png" class="w-100 flex-fill rounded-3 shadow-lg" alt="CV project screenshot">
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
                        <h2 class="mb-4">About The Project</h2>

                        <p class="text-light fs-5" style="line-height: 1.7;">
                            This was my very first project, a simple “Iaido Shop” website built only with HTML and CSS.
                            At that time, I had no knowledge about servers or redirections.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            The project is fully clickable but basic, redirecting to product sales pages related to real Iaido practice.
                            It was created using only simple tags and very minimal design.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            I also paid attention to details that enhance the user experience,
                            such as creating the feeling of being inside a Japanese dojo.
                            The user could activate background music a traditional Japanese song (Sakura-> the spring flower)
                            and the fonts were chosen to resemble an oriental style,
                            reinforcing the impression of being in Japan itself.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            I like to keep this project as part of my CV, not because it is impressive,
                            but because it reminds me of where I started.
                            It shows that I am not standing still, and that my knowledge can always grow from the point I left it.
                        </p>
                        <p class="text-light fs-5" style="line-height: 1.7;">
                            This project is humble and simple, but for me it carries great value as the first step of my journey.
                            For more details, I invite you to watch the demonstration video.
                        </p>
                    </article>
                </div>
                <!-- Media -->
                <div class="col-md-6 d-flex flex-column">
                    <video class="w-100 flex-fill rounded-3 shadow-lg mb-3" controls>
                        <source src="./videos/pro4v.mp4" type="video/mp4">
                    </video>
                    <img src="./images/pro41.png" class="w-100 flex-fill rounded-3 shadow-lg mb-3" alt="CV project screenshot">
                    <img src="./images/pro42.png" class="w-100 flex-fill rounded-3 shadow-lg" alt="CV project screenshot">
                </div>


            </div>
        </section>
        <!-- PDF1 -->
        <section id="cvpdf1">
            <!-- Ver el PDF dentro de la web -->
            <h1 class="mb-5 mt-5 d-flex justify-content-center">lineal CV American Style</h1>
            <iframe src="./docs/cvpdf2.pdf" class="mt-5 " width="100%" height="600px" style="border:none;"></iframe>

            <!-- Botón para descargar el PDF -->
            <div class="d-flex justify-content-center">
                <a href="./docs/cvpdf1.pdf" download class="btn btn-primary btn-lg px-5 mt-5">
                    Download PDF
                </a>
            </div>
        </section>

        <!-- PDF2 -->
        <section id="cvpdf2">
            <h1 class="mb-5 mt-5 d-flex justify-content-center">CV with image</h1>
            <!-- Ver el PDF dentro de la web -->
            <iframe src="./docs/cvpdf1.pdf" width="100%" height="600px" style="border:none;"></iframe>

            <!-- Botón para descargar el PDF -->
            <div class="d-flex justify-content-center">
                <a href="./docs/cvpdf1.pdf" download class="btn btn-primary btn-lg px-5 mt-5">
                    Download PDF
                </a>
            </div>
        </section>
    </main>
    <footer class="bg-dark text-light py-3 mt-5">
        <div class="container text-center">
            <p class="mb-1">&copy; 2025 Mohamed El Hagib Bouanane | All Rights Reserved</p>
            <p class="small mb-2">Follow me:</p>
            <p class="mb-0">
                <a href="https://www.linkedin.com/in/mohamed-el-hagib-bouanane-609204376" class="text-light text-decoration-none me-3">LinkedIn</a>
                <a href="https://github.com/mohamedelhagibbouanane?tab=repositories" class="text-light text-decoration-none me-3">GitHub</a>
                <a href="contactme.php" class="text-light text-decoration-none">Contact me</a>
            </p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>