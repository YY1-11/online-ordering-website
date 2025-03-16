<?php
require_once 'dbh.class.php';
class Signup extends Dbh{

    //method to insert new user into database
    protected function setUser($firstName, $lastName,  $email,  $pwd){
        $stmt = $this->connect()->prepare("INSERT INTO users(firstName, lastName, email, pwd) VALUES(?, ?, ?, ?);");
        
        //hash password for security
        $hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);

        //if user not inserted return error
        if(!$stmt->execute(array($firstName, $lastName,  $email,  $hashedPwd))){
            $stmt = null;
            header("location: ../signup.php?error=stmtfailed");
            exit();

        }

        //close stmt after execute
        $stmt = null;

    }

    //method to check if user already exists in database based on email
    protected function checkUser($email){
        $stmt = $this->connect()->prepare("SELECT email FROM users WHERE email = ?");

        if(!$stmt->execute(array($email))){
            $stmt = null;
            header("location: ../signup.php?error=stmtfailed");
            exit();

        }

        if($stmt->rowCount()>0){
            //email exists then return false
            $resultCheck = false;

        }else{
            //email not exist then return true
            $resultCheck = true;
        }

        return $resultCheck;
    }
}