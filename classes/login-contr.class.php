<?php

class LoginContr extends Login{

    private $pwd;
    private $email;

    public function __construct($pwd, $email){
        $this->pwd = $pwd;
        $this->email = $email;
    }



    public function loginUser(){
        
        if($this->is_input_empty() == false){
            //if input is empty 
            header("location: ../signup.php?error=emptyinput");
            exit();
        }
        //call the getuser function in login.class.php
        $this->getUser(  $this->email,  $this->pwd);

        
    }

  
    private function is_input_empty(){
        //check if input is empty
        if(empty($this->email) || empty($this->pwd)){
            $result = false;
        }else{
            $result = true;
        }
        return $result;
    }
    


    
}