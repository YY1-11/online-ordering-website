<?php

class Login extends Dbh{
    protected function getUser($email,  $pwd){
        $stmt = $this->connect()->prepare("SELECT * FROM users WHERE email = ?");
        //if query fails to execute then go back to signup page with error message 
        if(!$stmt->execute(array($email))){
            $stmt = null;
            header("location: ../signup.php?error=stmtfailed");
            exit();

        }

        if($stmt->rowCount() > 0){
            $userData = $stmt->fetchAll(PDO::FETCH_ASSOC);
            //check that password is correct by unhashing the password
            $checkPwd = password_verify($pwd,  $userData[0]["pwd"]);

            if($checkPwd){
                //if password is correct then login user and save user information inside the session
                $_SESSION["user_id"] = $userData[0]["id"];
                $_SESSION["user_firstName"] = $userData[0]["firstName"];
                $_SESSION["user_lastName"] = $userData[0]["lastName"];
                $_SESSION["user_email"] = $userData[0]["email"];
                $_SESSION["is_admin"] = $userData[0]["is_admin"];
                $_SESSION["last_regeneration"] = time();
                //if the user is admin then go to the admin dashboard 
                if($userData[0]["is_admin"] == 1){
                    header("Location: ../admin/index.php");
                    exit();
                }
                
                return $userData[0];
            }
            //if password is wrong then ouput error message 
            header("location: ../login.php?error=wrongpassword");
            exit();
        }
        //if email is not found 
        header("location: ../login.php?error=usernotfound");
        exit();
       


    }
   
}
