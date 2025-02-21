<?php

if (isset($_POST['submit'])){

//grab data
$pwd = $_POST["pwd"];
$email = $_POST["email"];


//instatiate signupcontr class
include "../classes/dbh.class.php";
include "../classes/login.classes.php";
include "../classes/login-contr.class.php";
include "../classes/config_session.classes.php";

$session = new Session();
$login = new LoginContr($pwd, $email);

//running error handlers

$login->loginUser();

//going back to front page 

header("Location: ../line.php?login=successful");
exit();
}