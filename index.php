<?php

//FIST START THE SESSION//
session_start();

//IF THE USER HASN´T BEEN SET MAKE HIM SIGN IN 
if (!isset($_SESSION["user"])) {
    header("location:signUp.php");
    exit;

    //IF THE USER HAS BEEN SET SHOW HIM TH CONTENT PAGE
} else {
    header('location:content.php');
    exit;
}
