<?php
// Include your reusable functions
require("./library/reusedFunctions.php");

// Destroy the current session to log the user out
destroySession();

// Redirect the user to the login page
header("Location: index.php");

// Stop further script execution
exit;
?>
