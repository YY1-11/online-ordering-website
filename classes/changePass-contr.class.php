<?php
session_start();
class ChangePassContr extends ChangePass{

    private $currPwd;
    private $changePwd;
    private $newPwd;

    public function __construct($currPwd, $changePwd, $newPwd){
        $this->currPwd = $currPwd;
        $this->changePwd = $changePwd;
        $this->newPwd = $newPwd;
    }

    private function is_input_empty(){
        if(empty($this->currPwd) || empty($this->changePwd) || empty($this->newPwd)){
            $result = false; 
        }
        else{
            $result = true;
        }
        return $result;
    }
    private function strongPass(){
        //create strong password
        if(strlen($this->changePwd)<8 ||!preg_match("#[0-9]+#", $this->changePwd) || !preg_match("#[a-z]+#", $this->changePwd) || !preg_match("#[A-Z]+#", $this->changePwd)){
            $result = false;
        }else{
            $result = true;
            
        }
        return $result;
    }
    private function matchOldPwd(){
        $query = "SELECT pwd FROM users WHERE id=:id";
        $oldPwd = $this->read($query, [':id'=>$_SESSION['user_id']]);

        //select only the hashed password
        $hashedPwd = $oldPwd[0]->pwd;
        //compare password with the current pwd input if they dont match then return false
        if(!password_verify($this->currPwd, $hashedPwd)){
            $result = false;
        }else{
            $result = true;
        }
        return $result;
    }

    private function matchNewPwd(){
        //compare new password and comfirm password input 
        if($this->newPwd !== $this->changePwd){
            $result = false;
        }else{
            $result = true;
        }
        return $result;
    }

    public function doValidation(){
        //validation checks
        if($this->is_input_empty() == false){
            header("Location: ../changePass.php?error=emptyinput");
            exit();
        }
        if($this->strongPass() == false){
            header("Location: ../changePass.php?error=invalidpassword");
            exit();
        }
        if($this->matchNewPwd() == false){
            header("Location: ../changePass.php?error=notmatch");
            exit();
        }
        if($this->matchOldPwd() == false){
            header("Location: ../changePass.php?error=wrongpass");
            exit();
        }

        //if pass validation checks then call method in changepass.class to change password
        $this->changePwd($this->newPwd);
    }


    

    
}