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