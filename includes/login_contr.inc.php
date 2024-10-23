<?php


declare(strict_types=1);

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

function is_input_empty(string $email, string $pwd){
    if(empty($email) || empty($pwd)){
        return true;
    }else{
        return false;
    }
}

function is_email_wrong(bool|array $result){
    if(!$result){
        return true;
    }else{
        return false;
    }
}

function is_password_wrong(string $pwd, string $hashedPwd){
    if(!password_verify($pwd, $hashedPwd)){
        return true;
    }else{
        return false;
    }
}