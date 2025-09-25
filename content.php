<?php

session_start();
require("ipblock.php");
require("./library/reusedFunctions.php");


// -------------------------------------------------------
// Prevent the user from viewing the page using the "Back" button
// -------------------------------------------------------
// This forces the browser not to cache this page
// So even if the user presses "Back", the content won't be displayed from cache
noBackProtection();

// -------------------------------------------------------
// Check if there is an active session
// -------------------------------------------------------
// If the session variable "user" does not exist, it means
// the user is not logged in, so we redirect to the login page
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit; // Always exit after header() to prevent further code execution
}

// -------------------------------------------------------
// Load the protected content view
// -------------------------------------------------------
// The code reaches this point only if the user is logged in
require("views/content.view.php");
