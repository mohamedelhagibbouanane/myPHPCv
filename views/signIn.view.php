<!DOCTYPE html>
<html lang="es">
<!-- Declares the document as HTML5 and sets the language to Spanish -->

<head>
    <!-- META DATA -->
    <meta charset="UTF-8">
    <!-- Sets character encoding to UTF-8 to support special characters -->
    <meta name="author" content="Mohamed El Hagib Bouanane">
    <!-- Author of the webpage -->
    <meta name="description" content="My PHP CV">
    <!-- Brief description for search engines -->
    <meta name="keywords" content="PHP,HTML,JavaScript,BootStrap,CSS">
    <!-- Keywords for SEO -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Makes the page responsive by setting the viewport width to device width -->

    <!-- BOOTSTRAP ICONS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Includes Bootstrap Icons library, allowing use of icons like <i class="bi bi-person"></i> -->

    <!-- BOOTSTRAP STYLES -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Includes Bootstrap 5.3 CSS for grid system, buttons, forms, and utilities -->

    <!-- CUSTOM CSS -->
    <link rel="stylesheet" href="./css/style.css">
    <!-- Your own CSS for overriding or adding additional styles -->

    <!-- PAGE TITLE -->
    <title>Sign Up Screen</title>
    <!-- Title displayed in the browser tab -->

    <!-- FAVICON -->
    <link rel="icon" type="image/x-icon" href="./images/favicon.png">
    <!-- Small icon displayed in the browser tab -->
</head>

<body class="bg-dark">
    <!-- bg-dark: Bootstrap class that sets the entire body background to dark -->

    <div class="container form-frame mt-5">
        <!-- container: Bootstrap class to center content and set horizontal padding -->
        <!-- form-frame: custom class for borders, shadows, and padding -->
        <!-- mt-5: adds large top margin to separate the form from the top edge -->
 <a href="intro.php#home"><i class="bi bi-house-door-fill fs-2"></i></a>
        <div class="d-flex justify-content-center flex-column justify-items-center">
            <!-- d-flex: enables flexbox layout -->
            <!-- justify-content-center: centers children horizontally -->
            <h1 class="text-center mt-5 color">Bienvenido</h1>
            <!-- text-center: centers the text -->
            <!-- mt-5: adds top margin -->
            <h5 class="text-center text-light">Inicie sesion y desbloquea el contenido Premium</h5>
            <!-- text-light: makes text color light for dark background -->
        </div>
        <!-- CENTERED TITLE -->
       
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="my-5 text-light" method="POST">
            <!-- action: submits form to current PHP file safely -->
            <!-- my-5: adds vertical margins -->
            <!-- text-light: text color for dark background -->
            <!-- method="POST": sends data securely in the request body -->

            <!-- FULL NAME INPUT -->
            <div class="row justify-content-center">
                <!-- row: Bootstrap row for grid layout -->
                <!-- justify-content-center: horizontally centers the columns -->
                <div class="col-10 col-sm-8 col-md-6 col-lg-4 mb-3">
                    <!-- col-* classes define responsive width of input column -->
                    <!-- mb-3: adds bottom margin to separate fields -->
                    <div class="input-group">
                        <!-- input-group: allows combining input with icons or buttons -->
                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>
                        <!-- input-group-text: container for the icon -->
                        <!-- bi bi-person: person icon from Bootstrap Icons -->
                        <input type="text" id="user" class="form-control" placeholder="Nombre de usuario" name="user">
                        <!-- form-control: Bootstrap input styling -->
                        <!-- placeholder: placeholder text inside input -->
                    </div>
                </div>
            </div>

            <!-- PASSWORD INPUT -->
            <div class="row justify-content-center">
                <div class="col-10 col-sm-8 col-md-6 col-lg-4 mb-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Contraseña">
                        <!-- Password field with lock icon -->
                    </div>
                </div>
            </div>

            <!-- SUBMIT BUTTON -->
            <div class="row justify-content-center mt-2">
                <div class="col-10 col-sm-8 col-md-6 col-lg-4">
                    <button class="btn btn-primary w-100" type="submit">Confirmar</button>
                    <!-- btn: Bootstrap button -->
                    <!-- btn-primary: Bootstrap primary blue button -->
                    <!-- w-100: makes button take full width of column -->
                </div>
            </div>

            <!-- ERROR MESSAGE DISPLAY -->
            <div class="d-flex justify-content-center mt-4">
                <?php if (!empty($error)): ?>
                    <div class="error">
                        <ul>
                            <?php echo $error; ?>
                        </ul>
                    </div>
                <?php endif ?>
            </div>
        </form>

        <!-- SIGN UP LINK -->
        <div class="text-light d-flex flex-column justify-content-center align-items-center">
            <span>¿Aún no tienes cuenta?</span>
            <a href="./signUp.php">Registrate</a>
        </div>

    </div>

    <!-- BOOTSTRAP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap JS for interactive components like dropdowns, modals, tooltips, etc. -->
</body>

</html>
