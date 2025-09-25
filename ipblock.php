<?php
// -------------------------------------------------------
// IP BLOCKING SCRIPT
// -------------------------------------------------------

// Array of blocked IP addresses
$blocked = ["123.45.67.89", "111.222.333.444"];

// Get the visitor's IP address
$ip = $_SERVER['REMOTE_ADDR'];

// Check if the visitor's IP is in the blocked list
if (in_array($ip, $blocked)) {
    // Send HTTP 403 Forbidden status
    header("HTTP/1.1 403 Forbidden");
    header("location:views/blocked.view.php");
    // Stop further script execution
    exit;
}
