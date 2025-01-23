<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $pwd = $_POST["pwd"];
    $email = $_POST["email"];
   
    try{
        require_once 'dbh.inc.php';
        require_once 'login_model.inc.php';
        require_once 'login_contr.inc.php';

          //error handlers
          $errors = [];

          if (is_input_empty($email, $pwd)){
              $errors["empty_input"] = "fill in all fields";
  
          }
          

          $result = get_user($pdo, $email);
         
    
          if(is_email_wrong($result)){
            $errors["login_incorrect"] = "incorrect login info";
          }elseif (is_password_wrong($pwd, $result["pwd"])) {
            $errors["login_incorrect"] = "Incorrect password.";
        }
          

  
          require_once 'config_session.inc.php';
  
          if($errors){
              $_SESSION["errors_login"] = $errors;
  
              header("Location: ../login.php");
              die();
  
          }
          
          
        session_regenerate_id(true);  

        $_SESSION["user_id"] = $result["id"];
        $_SESSION["user_firstName"] = htmlspecialchars($result["firstName"]);
        $_SESSION["user_email"] = htmlspecialchars($result["email"]);
     

        $_SESSION["last_regeneration"] = time();
        $_SESSION['is_admin'] = $user['is_admin'];

        $_SESSION['is_admin'] = $result['is_admin']; 

        if ($result['is_admin'] == 1) {

          header("Location: ../admin/index.php");
        } else {

          header("Location: ../line.php?login=success");
        }
  
       
        $pdo = null;
        $statement = null;

        

    }catch (PDOException $e) {
        die("query failed: " . $e->getMessage());
    
    }
}else{
    header("Location: ../signup.php");
    die();
}