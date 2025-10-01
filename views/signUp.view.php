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
    <!-- Brief description of the page for search engines -->
    <meta name="keywords" content="PHP,HTML,JavaScript,BootStrap,CSS">
    <!-- Keywords for SEO -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Makes the page responsive by setting the viewport width to device width -->

    <!-- BOOTSTRAP ICONS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Includes the Bootstrap Icons library, allowing use of icons like <i class="bi bi-person"></i> -->

    <!-- BOOTSTRAP STYLES -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Includes Bootstrap 5.3 CSS for grid system, buttons, forms, utilities, etc. -->

    <!-- CUSTOM CSS -->
    <link rel="stylesheet" href="./css/style.css">
    <!-- Your custom CSS for additional styling or overriding Bootstrap styles -->

    <!-- PAGE TITLE -->
    <title>Sign Up Screen</title>
    <!-- The title shown in the browser tab -->

    <!-- FAVICON -->
    <link rel="icon" type="image/x-icon" href="./images/favicon.png">
    <!-- Icon displayed in the browser tab -->
</head>

<body class="bg-dark">
    <!-- bg-dark: Bootstrap class to set a dark background for the body -->

    <div class="container form-frame mt-5">
        <!-- container: Bootstrap class to center content and apply horizontal padding -->
        <!-- form-frame: custom class for borders, shadows, and padding -->
        <!-- mt-5: adds a large top margin to separate the form from the top edge -->
        <a href="intro.php#home"><i class="bi bi-house-door-fill fs-2"></i></a>
        <div class="d-flex justify-content-center flex-column">
            <!-- d-flex: activates flexbox layout -->
            <!-- justify-content-center: horizontally centers children elements -->

            <h1 class="text-center mt-5 color">Bienvenido</h1>
            <h5 class="text-center text-light">Registrate para crear nueva cuenta</h5>
            <!-- text-center: centers text -->
            <!-- mt-5: adds top margin -->
            <!-- text-light: makes text light for dark background -->
        </div>
        <!-- CENTERED TITLE -->

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="my-5 text-light" method="POST">

            <!-- action: submits the form to the current PHP file safely -->
            <!-- my-5: adds vertical margins (top and bottom) -->
            <!-- text-light: light-colored text for dark background -->
            <!-- method="POST": sends form data securely in the request body -->

            <!-- FULL NAME INPUT -->
            <div class="row justify-content-center">
                <!-- row: Bootstrap row for grid layout -->
                <!-- justify-content-center: centers columns horizontally -->
                <div class="col-10 col-sm-8 col-md-6 col-lg-4 mb-3">
                    <!-- col-* classes define column width based on screen size -->
                    <!-- mb-3: bottom margin to separate fields -->
                    <div class="input-group">
                        <!-- input-group: combines input with an icon or button -->
                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>
                        <!-- input-group-text: container for icon -->
                        <!-- bi bi-person: person icon from Bootstrap Icons -->
                        <input type="text" id="name" class="form-control" placeholder="Nombre completo" name="name">
                        <!-- form-control: Bootstrap input styling -->
                        <!-- placeholder: text displayed inside the input until typed -->
                    </div>
                </div>
            </div>

            <!-- USERNAME INPUT -->
            <div class="row justify-content-center">
                <div class="col-10 col-sm-8 col-md-6 col-lg-4 mb-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>
                        <input type="text" id="user" name="user" class="form-control" placeholder="Nombre de Usuario">
                    </div>
                </div>
            </div>

            <!-- EMAIL INPUT -->
            <div class="row justify-content-center">
                <div class="col-10 col-sm-8 col-md-6 col-lg-4 mb-3">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-envelope-at"></i>
                        </span>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Correo electrónico">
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
                        <input type="password" id="password1" name="password1" class="form-control" placeholder="Ingrese Contraseña">
                    </div>
                </div>
            </div>

            <!-- REPEAT PASSWORD INPUT -->
            <div class="row justify-content-center">
                <div class="col-10 col-sm-8 col-md-6 col-lg-4 mb-4">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" id="password2" name="password2" class="form-control" placeholder="Confirme la Contraseña">
                    </div>
                </div>
            </div>

            <!-- SUBMIT BUTTON -->
            <div class="row justify-content-center">
                <div class="col-10 col-sm-8 col-md-6 col-lg-4">
                    <button class="btn btn-primary w-100" type="submit">Confirmar</button>
                    <!-- btn: Bootstrap button style -->
                    <!-- btn-primary: default blue Bootstrap button -->
                    <!-- w-100: makes the button full width of the column -->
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

        <!-- SIGN IN LINK -->
        <div class="text-light d-flex flex-column justify-content-center align-items-center">
            <span>¿Ya tienes una cuenta?</span>
            <a href="./signIn.php">Inicia sesión</a>
        </div>

    </div>

    <!-- BOOTSTRAP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Includes Bootstrap JS for interactive components like modals, dropdowns, tooltips, etc. -->
</body>

</html>