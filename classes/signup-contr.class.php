<?php

class SignupContr extends Signup{

    private $firstName;
    private $lastName;
    private $pwd;
    private $email;

    public function __construct($firstName, $lastName, $pwd, $email){
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->pwd = $pwd;
        $this->email = $email;
    }

    //method to create the user
    public function createUser(){
        //validation checks
        if($this->is_input_empty() == false){
            header("location: ../signup.php?error=emptyinput");
            exit();
        }
        if($this->is_email_invalid() == false){
            header("location: ../signup.php?error=invalidemail");
            exit();
        }
        if($this->is_email_registered() == true){
            header("location: ../signup.php?error=emailregistered");
            exit();
        }
        if($this->validFName() == false){
            header("location: ../signup.php?error=invalidfirstname");
            exit();
        }
        if($this->validLName() == false){
            header("location: ../signup.php?error=invalidlastname");
            exit();
        }
        if($this->strongPass() == false){
            header("location: ../signup.php?error=invalidpassword");
            exit();
        }


        //if pass validation checks then call method from signup.class to insert user into database
        $this->setUser($this->firstName, $this->lastName,  $this->email,  $this->pwd);

        
    }

    private function is_input_empty(){
        if(empty($this->firstName) || empty($this->lastName) || empty($this->email) || empty($this->pwd)){
            $result = false; 
        }
        else{
            $result = true;
        }
        return $result;
    
    }

    private function is_email_invalid(){
        if(!filter_var($this->email, FILTER_VALIDATE_EMAIL)){
            $result = false;
        }
        else{
            $result = true;
        }
        return $result;
    
    }

    private function is_email_registered(){     
        if(!$this->checkUser($this->email)){
            $result = true;
        }
        else{
            $result = false;
        }
        return $result;
    }

    //name can only include characters
    private function validFName(){
        if(!preg_match("/^[a-zA-z]+$/", $this->firstName)){
            $result = false;
        }else{
            $result = true;
        }
        return $result;
    }

    private function validLName(){
        if(!preg_match("/^[a-zA-z]+$/", $this->lastName)){
            $result = false;
        }else{
            $result = true;
        }
        return $result;
    }

    private function strongPass(){
        //create strong password
        if(strlen($this->pwd)<=8 ||!preg_match("#[0-9]+#", $this->pwd) ||!preg_match("#[0-9]+#", $this->pwd) || !preg_match("#[a-z]+#", $this->pwd) || !preg_match("#[A-Z]+#", $this->pwd)){
            $result = false;
        }else{
            $result = true;
            
        }
        return $result;
    }

    
}