<?php
require_once '../interface/validationInterface.php';
class SignupContr extends Signup implements ValidationInterface{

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
    public function doValidation(){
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

    public function is_input_empty(){
        //if any of these are empty then return false
        if(empty($this->firstName) || empty($this->lastName) || empty($this->email) || empty($this->pwd)){
            $result = false; 
        }
        else{
            $result = true;
        }
        return $result;
    
    }

    public function is_email_invalid(){
        //if email is invalid then return true
        if(!filter_var($this->email, FILTER_VALIDATE_EMAIL)){
            $result = false;
        }
        else{
            $result = true;
        }
        return $result;
    
    }

    private function is_email_registered(){   
        //call checkuser function in signup.class  
        if(!$this->checkUser($this->email)){
            $result = true;
        }
        else{
            $result = false;
        }
        return $result;
    }

    //method for validating first name
    public function validFName(){
        //rejex only allows characters and space
        if(!preg_match("/^[a-zA-Z][a-zA-Z ]*$/", $this->firstName)){
            $result = false;
        }else{
            $result = true;
        }
        return $result;
    }

    //method for validating last name
    private function validLName(){
        //rejex only allows characters and space
        if(!preg_match("/^[a-zA-Z][a-zA-Z ]*$/", $this->lastName)){
            $result = false;
        }else{
            $result = true;
        }
        return $result;
    }

    private function strongPass(){
        //create strong password, password has to be at least 8 characters have at least one number, at least one lower case letter and one upper case letter
        if(strlen($this->pwd)<8 ||!preg_match("#[0-9]+#", $this->pwd) || !preg_match("#[a-z]+#", $this->pwd) || !preg_match("#[A-Z]+#", $this->pwd)){
            $result = false;
        }else{
            $result = true;
            
        }
        return $result;
    }

    
}