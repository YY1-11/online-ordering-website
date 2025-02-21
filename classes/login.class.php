<?php

class Login extends Dbh{

    protected function getUser($email,  $pwd){
        $stmt = $this->connect()->prepare("SELECT * FROM users WHERE email = ?");
    
        if(!$stmt->execute(array($email))){
            $stmt = null;
            header("location: ../signup.php?error=stmtfailed");
            exit();

        }

        if($stmt->rowCount() > 0){
            $userData = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $checkPwd = password_verify($pwd,  $userData[0]["pwd"]);

            if($checkPwd){
                $_SESSION["user_id"] = $userData[0]["id"];
                $_SESSION["user_firstName"] = $userData[0]["firstName"];
                $_SESSION["user_lastName"] = $userData[0]["lastName"];
                $_SESSION["user_email"] = $userData[0]["email"];
                $_SESSION["is_admin"] = $userData[0]["is_admin"];
                $_SESSION["last_regeneration"] = time();
                
                if($userData[0]["is_admin"] == 1){
                    header("Location: ../admin/index.php");
                    exit();
                }
                
                return $userData[0];
            }
            header("location: ../login.php?error=wrongpassword");
            exit();
        }
    
        header("location: ../login.php?error=usernotfound");
        exit();
       


    }
   
}
