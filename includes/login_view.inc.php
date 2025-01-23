<?php

declare(strict_types=1);

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


function check_login_errors(){
    if(isset($_SESSION["errors_login"])){
        $errors = $_SESSION["errors_login"];

        echo'<br>';

        foreach($errors as $error){
            echo "<p class = 'errors'>$error</p>";
        }

        unset($_SESSION["errors_login"]);

    }

    else if(isset($_GET['login']) && $_GET['login'] === "success"){
        
    }
}