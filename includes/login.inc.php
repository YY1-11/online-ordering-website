<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (isset($_POST['submit'])){

    //grab data
    $pwd = $_POST["pwd"];
    $email = $_POST["email"];


    //instatiate signupcontr class
    include "../classes/dbh.class.php";
    include "../classes/login.class.php";
    include "../classes/login-contr.class.php";
    include "../classes/config_session.class.php";

    $session = new Session();
    $login = new LoginContr($pwd, $email);

    //running error handlers

    $login->loginUser();

    //going back to front page 

    header("Location: ../productPage.php?category=1?login=successful");
    exit();
}
