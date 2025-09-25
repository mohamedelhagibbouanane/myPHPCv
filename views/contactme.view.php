<!DOCTYPE html>
<!-- Declaration of the document type. It tells the browser this is an HTML5 document. -->
<html lang="es">
<!-- The root element of the HTML document with Spanish as the primary language. -->

<head>
    <meta charset="UTF-8">
    <!-- Character encoding set to UTF-8 to support all types of characters. -->

    <meta name="author" content="Mohamed El Hagib Bouanane">
    <!-- Specifies the author of the web page. -->

    <meta name="description" content="My PHP CV">
    <!-- Provides a brief description of the webpage, used by search engines. -->

    <meta name="keywords" content="PHP,HTML,JavaScript,Bootstrap,CSS">
    <!-- Keywords for search engines to help categorize the content. -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Ensures the page is responsive and scales correctly on mobile devices. -->

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Loads the Bootstrap Icons library for using icons inside the page. -->

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Loads the Bootstrap framework for styling and responsive layout. -->

    <!-- Custom CSS -->
    <link rel="stylesheet" href="./css/style.css">
    <!-- Loads the custom stylesheet to apply personalized styles. -->

    <title>Sign Up Screen</title>
    <!-- Title of the page shown in the browser tab. -->

    <link rel="icon" type="image/x-icon" href="./images/favicon.png">
    <!-- Sets the favicon for the browser tab. -->
</head>

<body class="bg-dark">
    <!-- Body of the document starts here. 'bg-dark' applies a dark background using Bootstrap. -->

    <header>
        <!-- Header section that contains the fixed navbar. -->
        <nav class="navbar navbar-expand-lg navbar-dark fs-5 fixed-top">
            <!-- Navbar component from Bootstrap. It is fixed at the top, expands on large screens, dark theme, and font-size 5. -->
            <div class="container-fluid">
                <!-- Full-width container to hold the navbar content. -->
                <a class="navbar-brand fs-5" href="content.php#home">Home</a>
                <!-- Brand link pointing to the home section. -->

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <!-- Button used on small screens to toggle the navigation menu. -->
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Collapsible content that holds the links, toggled by the button above. -->
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <!-- List of navigation links aligned to the left (margin end auto). -->
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="content.php#about">About me</a>
                            <!-- Link to the About Me section. 'active' marks it visually as selected. -->
                        </li>

                        <li class="nav-item dropdown">
                            <!-- Dropdown menu for Projects section. -->
                            <a class="nav-link dropdown-toggle" href="#projects" role="button" data-bs-toggle="dropdown" aria-expanded="false">Projects</a>
                            <ul class="dropdown-menu">
                                <!-- Dropdown menu items linking to different project sections. -->
                                <li><a class="dropdown-item" href="content.php#cv">The most important (Pure PHP)</a></li>
                                <li><a class="dropdown-item" href="content.php#who">Who is Who (Java Swing)</a></li>
                                <li><a class="dropdown-item" href="content.php#wordle">Wordle (Java Version)</a></li>
                                <li><a class="dropdown-item" href="content.php#iaido">My iaido shop</a></li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <!-- Dropdown menu for downloadable documents. -->
                            <a class="nav-link dropdown-toggle" href="#projects" role="button" data-bs-toggle="dropdown" aria-expanded="false">Downloadable Documents</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="content.php#cvpdf1">Lineal CV</a></li>
                                <li><a class="dropdown-item" href="content.php#cvpdf2">CV with image</a></li>
                            </ul>
                        </li>
                    </ul>

                    <ul class="navbar-nav ms-auto">
                        <!-- Right-aligned menu items using margin start auto. -->
                        <li class="nav-item">
                            <a class="nav-link active" href="./logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
                            <!-- Logout link with an icon from Bootstrap Icons. -->
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div style="padding-top: 70px;"></div>
    <!-- Spacer to prevent the fixed navbar from overlapping the content below. -->

    <div class="container form-frame">
        <!-- Main container for the contact form. -->
        <div class="d-flex justify-content-center flex-column align-items-center">
            <!-- Flexbox to center the title and subtitle vertically and horizontally. -->
            <h1 class="text-center color">Contact Form</h1>
            <!-- Main heading of the form. -->
            <h5 class="text-center text-light">Please complete the form below</h5>
            <!-- Subtitle giving instructions to the user. -->
        </div>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="my-5 text-light needs-validation" novalidate method="POST">
            <!-- Form element that submits to the same page. 'needs-validation' is used by Bootstrap for client-side validation. 'novalidate' disables native HTML validation. -->

            <div class="row justify-content-center mb-3">
                <!-- Row to center the input field for Full Name. -->
                <div class="col-10 col-sm-8 col-md-6 col-lg-4">
                    <!-- Column responsive widths for different screen sizes. -->
                    <div class="input-group has-validation">
                        <!-- Input group wrapper to attach icons and validation feedback. -->
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <!-- Icon inside input group. -->
                        <input type="text" class="form-control" id="fullname" placeholder="Full Name" required name="fullname" value="<?php echo$_SESSION['fullname'];?>">
                        <!-- Text input for user's full name. 'required' ensures field must be filled. -->
                        <div class="invalid-feedback">Please enter your full name.</div>
                        <!-- Message shown if validation fails. -->
                    </div>
                </div>
            </div>

            <div class="row justify-content-center mb-3">
                <!-- Email field with same structure as Full Name. -->
                <div class="col-10 col-sm-8 col-md-6 col-lg-4">
                    <div class="input-group has-validation">
                        <span class="input-group-text">
                            <i class="bi bi-envelope-at"></i>
                        </span>
                        <input type="email" class="form-control" id="email" placeholder="email" required name="email" value="<?php echo$_SESSION['email'];?>">
                        <div class="invalid-feedback">Please enter your mail.</div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center mb-3">
                <!-- Title input field for the message. -->
                <div class="col-10 col-sm-8 col-md-6 col-lg-4">
                    <div class="input-group has-validation">
                        <span class="input-group-text">
                            <i class="bi bi-chat-left"></i>
                        </span>
                        <input type="text" class="form-control" id="title" placeholder="title" required name="title" value="<?php if(!$sent&&isset($message))echo$message;?>">
                        <div class="invalid-feedback">Please enter message title.</div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center mb-3">
                <!-- Message textarea field with floating label. -->
                <div class="col-10 col-sm-8 col-md-6 col-lg-4">
                    <div class="form-floating">
                        <textarea class="form-control" placeholder="Leave a comment here" id="message" style="height:100px" required name="message"></textarea>
                        <div class="invalid-feedback">Please leave a comment.</div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center mb-3">
                <!-- Row for error or success messages. -->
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

            <div class="row justify-content-center">
                <!-- Row containing the submit button. -->
                <div class="col-10 col-sm-8 col-md-6 col-lg-4">
                    <button class="btn btn-primary w-100" type="submit" name="submit">Submit</button>
                    <!-- Submit button that spans the full width of the column. -->
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap JavaScript bundle for interactive components like dropdowns and navbar toggler. -->

    <script src="./js/validate.js"></script>
    <!-- Custom JavaScript for form validation. -->
</body>

</html>