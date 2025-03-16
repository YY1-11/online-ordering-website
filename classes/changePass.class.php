<?php

class ChangePass extends Dbh{
    protected function changePwd($newPwd){
        //update password if all validation passed
        $query = "UPDATE users SET pwd=:pwd WHERE id=:id";
        //hash password for security
        $hashedPwd = password_hash($newPwd, PASSWORD_DEFAULT);
        $this->write($query, [':pwd'=>$hashedPwd, ':id'=>$_SESSION['user_id']]);        

    }
}