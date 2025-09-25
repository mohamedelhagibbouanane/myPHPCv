<?php
// -------------------------------------------------------
// START OF USER REGISTRATION SCRIPT
// -------------------------------------------------------

// Start PHP session
// Necessary if we want to use session variables ($_SESSION)
// to store information across pages.
session_start();

// Include helper functions
// This includes functions like connectToDataBase(), executeQuery(), cleanInputs(), getUserIP(), etc.
require("./library/reusedFunctions.php");

// Initialize variables to store errors or success messages
$error = '';

// -------------------------------------------------------
// 1. Check if user is ALREADY logged in
// -------------------------------------------------------
// If the "user" session variable exists, it means the user
// is already logged in and does not need to register again.
// In that case, redirect to the main page (index.php).
if (isset($_SESSION["user"])) {
    header("Location: index.php");
    exit;
}

// -------------------------------------------------------
// 2. Check if the registration form was submitted (POST)
// -------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == 'POST') {

    // ---------------------------------------------------
    // 2.1 Capture and sanitize form inputs
    // ---------------------------------------------------
    // cleanInputs() is a custom function (defined in reusedFunctions.php)
    // that removes dangerous characters and unnecessary spaces.
    // For usernames, it also converts to lowercase and strips HTML tags.
    $name      = cleanInputs($_POST['name'], 'user');
    $user      = cleanInputs($_POST['user'], 'user');
    $email     = cleanInputs($_POST['email'], 'email');
    $password1 = cleanInputs($_POST['password1'], 'password');
    $password2 = cleanInputs($_POST['password2'], 'password');

    // ---------------------------------------------------
    // 2.2 Get the user's IP address
    // ---------------------------------------------------
    // getUserIP() is a helper function that returns the client's IP
    $ip = getUserIP();

    // ---------------------------------------------------
    // 2.3 Validate empty fields
    // ---------------------------------------------------
    // Before doing anything with the DB, check that required fields are filled.
    if (empty($name) || empty($user) || empty($email) || empty($password1) || empty($password2)) {
        $error .= '<li>Complete all required fields</li>';
    } else {

        // ---------------------------------------------------
        // 2.4 Check if the username or email already exists
        // ---------------------------------------------------
        $sqlQuery   = "SELECT * FROM users WHERE user = :user OR email = :email LIMIT 1";
        $dsn        = "mysql:host=localhost;dbname=loginfinalversion;charset=utf8mb4";
        $dbUser     = "root";
        $dbPassword = "";
        $result     = executeQuery($dsn, $dbUser, $dbPassword, $sqlQuery, [':user' => $user, ':email' => $email], false);

        if ($result) {
            $error .= '<li>This username or email already exists</li>';
        } else {

            // ---------------------------------------------------
            // 2.5 If user does not exist, check passwords
            // ---------------------------------------------------
            if ($password1 === $password2) {

                // If passwords match → hash them before saving
                // password_hash() uses BCRYPT by default, which is secure for storing passwords
                $password = password_hash($password1, PASSWORD_DEFAULT);

                // ---------------------------------------------------
                // 2.6 Insert the new user
                // ---------------------------------------------------
                $sqlQuery = "INSERT INTO users (user, fullname, email, pass, ip) 
                             VALUES (:user, :fullname, :email, :pass, :ip)";

                executeQuery($dsn, $dbUser, $dbPassword, $sqlQuery, [
                    ':user'     => $user,
                    ':fullname' => $name,
                    ':email'    => $email,
                    ':pass'     => $password,
                    ':ip'       => $ip
                ], false);

                // After registering, redirect to login page
                header('Location: signIn.php');
                exit; // Always exit after a header redirect
            } else {
                // If passwords do not match, set error
                $error .= '<li>Passwords do not match</li>';
            }
        }
    }
}

// -------------------------------------------------------
// 3. Load the registration form view
// -------------------------------------------------------
// Finally, include the file containing the HTML form (signUp.view.php)
// Errors or messages will be displayed here.
require("views/signUp.view.php");
