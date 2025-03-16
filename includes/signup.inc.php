<?php

if (isset($_POST['submit'])){

    //grab data
    $firstName = $_POST["firstName"];
    $lastName = $_POST["lastName"];
    $pwd = $_POST["pwd"];
    $email = $_POST["email"];


    //instatiate signupcontr class
    include "../classes/dbh.class.php";
    include "../classes/signup.class.php";
    include "../classes/signup-contr.class.php";
   
    
    $signup = new SignupContr($firstName, $lastName, $pwd, $email);

    
    //running error handlers

    $signup->doValidation();

    //redirect to login page

    header("Location: ../login.php?signup=successful");
}
