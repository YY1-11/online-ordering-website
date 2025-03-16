<?php

if (isset($_POST['submit'])){

//grab data
$currPwd = $_POST["currPassword"];
$changePwd = $_POST["newPassword"];
$newPwd = $_POST["confirmPassword"];


//instatiate change password class
include "../classes/dbh.class.php";
include "../classes/changePass.class.php";
include "../classes/changePass-contr.class.php";


$changePassword = new ChangePassContr($currPwd, $changePwd, $newPwd);


//running error handlers
$changePassword->doValidation();

header("Location: ../changePass.php?success=successful");
exit;
}