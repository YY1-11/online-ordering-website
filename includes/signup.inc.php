<?php

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $firstName = $_POST["firstName"];
    $lastName = $_POST["lastName"];
    $pwd = $_POST["pwd"];
    $email = $_POST["email"];
    
    try{

        require_once 'dbh.inc.php';
        require_once 'signup_model.inc.php';
        require_once 'signup_contr.inc.php';

        //error handlers
        $errors = [];

        if (is_input_empty($firstName, $lastName, $email, $pwd)){
            $errors["empty_input"] = "fill in all fields";

        }
        if (is_email_invalid($email)){
            $errors["invalid_email"] = "invalid email used";

        }

        if(is_email_registered($pdo, $email)) {
            $errors["email_used"] = "email already registered";
        }

        require_once 'config_session.inc.php';

        if($errors){
            $_SESSION["errors_signup"] = $errors;

            $signupData = [
                "firstName" => $firstName,
                "lastName"=> $lastName,
                "email"=> $email,
            ];

            $_SESSION["signup_data"] = $signupData;

            header("Location: ../signup.php");
            die();

        }


        create_user($pdo, $firstName, $lastName, $email, $pwd);

        header("Location: ../line.php?signup=success");
        
        $pdo = null;
        $stmt = null;

        die();


    }catch (PDOException $e) {
        die("query failed: " . $e->getMessage());
    
    }


} else{
    header("Location: ../signup.php");
    die();
}