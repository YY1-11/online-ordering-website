<?php
//class for contact us page 
class Contact implements ValidationInterface{
    private $email;
    private $name;
    private $company;
    private $phone;
    private $message;
    private $errors;

    public function __construct($email, $name,$company,$phone, $message){
        $this->email= $email;
        $this->name = $name;
        $this->company = $company;
        $this->phone =  $phone;
        $this->message = $message;
    }

    //if input is empty then return false
    public function is_input_empty(){
        if(empty($this->email) || empty($this->name) || empty($this->phone)|| empty($this->message)){
            $result = false; 
        }
        else{
            $result = true;
        }
        return $result;
    }

    //if email invalid return false
    public function is_email_invalid(){
        if(!filter_var($this->email, FILTER_VALIDATE_EMAIL)){
            $result = false;
        }
        else{
            $result = true;
        }
        return $result;
    }

    //if first name invalid then return false
    public function validFName(){
        if(!preg_match("/^[a-zA-Z][a-zA-Z ]*$/", $this->name)){
            $result = false;
        }else{
            $result = true;
        }
        return $result;
    }

    //if phone invalid then return false
    public function validPhone(){
       if(!preg_match("/^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/", $this->phone)){
        $result = false;
        }else{
            $result = true;
        }
        return $result;
    }

    //method to perform validations
    public function doValidation(){
        //validation checks
        $this->errors = [];

        if($this->is_input_empty() == false){
            $this->errors[] = 'emptyinput';            
        }
        if($this->is_email_invalid() == false){
            $this->errors[] = 'invalidemail';
            
        }
        if($this->validPhone() == false){
            $this->errors[] = 'invalidphone';            
        }
        if($this->validFName() == false){
            $this->errors[] = 'invalidname';            
        }
        if(!empty($this->errors)){
            header("Location: contact.php?error=" . implode(',', $this->errors));
            exit();
        }
    
    }



}