<?php

class LoginContr extends Login{

    private $pwd;
    private $email;

    public function loginUser(){
        
        if($this->is_input_empty() == false){
            // echo empty input
            header("location: ../signup.php?error=emptyinput");
            exit();
        }
       
        $this->getUser(  $this->email,  $this->pwd);

        
    }

    public function __construct($pwd, $email){
       
        $this->pwd = $pwd;
        $this->email = $email;
    }


    private function is_input_empty(){
        if(empty($this->email) || empty($this->pwd)){
            $result = false;
        }else{
            $result = true;
        }
        return $result;
    }
    


    
}