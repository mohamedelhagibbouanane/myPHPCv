<?php

// Start PHP session
session_start();

// Include IP blocking logic
require("./ipblock.php");

// Include reusable functions
require("./library/reusedFunctions.php");

// -------------------------------------------------------
// Initialize error variable
// -------------------------------------------------------
$error = "";

// -------------------------------------------------------
// 1. Check if the form was submitted via POST
// -------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ---------------------------------------------------
    // 1.1 Capture and sanitize form inputs
    // ---------------------------------------------------
    // cleanInputs() removes dangerous characters and extra spaces
    // For the username, it also converts to lowercase and escapes HTML
    $user     = cleanInputs($_POST["user"], 'user');
    $password = cleanInputs($_POST["password"], 'password');

    // ---------------------------------------------------
    // 1.2 Connect to the database
    // ---------------------------------------------------
    $dsn        = "mysql:host=localhost;dbname=loginfinalversion;charset=utf8mb4";
    $dbUser     = "root";
    $dbPassword = "";

    // ---------------------------------------------------
    // 1.3 Prepare SQL query to find the user
    // ---------------------------------------------------
    $sqlQuery = "SELECT * FROM users WHERE user = :user LIMIT 1";
  

    // Execute query using our universal executeQuery() function
    // false → means we expect a single row
    // $connection → use the connection we already created inside the function
    $result = executeQuery($dsn, $dbUser, $dbPassword, $sqlQuery, [':user' => $user], false);
     


    $_SESSION['rol'] = $result['rol']; 
    $_SESSION['fullname']= $result['fullname'];
    $_SESSION['email']= $result['email']; 

    // ---------------------------------------------------
    // 1.4 Check if user exists
    // ---------------------------------------------------
    if (!$result) {
        // User not found
   
        $error .= '<li>You do not have an account, please sign up first</li>';

        // Optional: redirect to sign up page if user doesn't exist
        // header('Location: registrate.php');
        // exit;
    } else {
   
        // ---------------------------------------------------
        // 1.5 User found → verify password
        // ---------------------------------------------------
        if (password_verify($password, $result['pass'])) {
            // Password correct
            // Store username in session to mark as logged in
            $_SESSION['user'] = $user;

            // Redirect to main page
            header('Location: index.php');
            exit; // Always exit after header redirect
        } else {
            // Password incorrect
            $error .= '<li>Incorrect password</li>';
        }
    }

 
}

// -------------------------------------------------------
// Load the sign-in view
// -------------------------------------------------------
require("views/signIn.view.php");

?>
