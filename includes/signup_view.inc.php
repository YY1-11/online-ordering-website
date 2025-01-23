<?php

declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tinco HK</title>
    <script src="https://kit.fontawesome.com/1616c2d7a9.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="styles.css"/>
</head>
<body>
    
<?php
function check_signup_errors()
{
    if(isset($_SESSION['errors_signup'])){
        $errors = $_SESSION['errors_signup'];

        echo "<br>";
       
        foreach($errors as $error){
            echo "<p class = 'errors'>$error</p>";
        }

        unset($_SESSION['errors_signup']);

    }else if(isset($_GET["signup"]) && $_GET["signup"] === "success"){
       
    }
}
?>
</body>

