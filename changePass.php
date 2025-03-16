<?php

require_once  'layouts/header.php';

if(!isset($_SESSION['user_id'])){
    header("location: home.php");
}

//return error messages
if(isset($_GET['error'])){
    $error = $_GET['error'];

    switch($error){
        case 'emptyinput':
            $errorEmpty =  "Please fill this in";
            break;

        case 'invalidpassword':
            $invalidpassword =  "Password must contain at least 8 characters, at least one uppercase, at least one lowercase, at least one digit.";
            break;

        case 'notmatch':
            $notmatch =  "Passwords do not match";
            break; 

        case 'wrongpass':
            $wrongpass =  "Wrong password";
            break;  
}
    
}

if(isset($_GET['success'])){
    $success = $_GET['success'];
}
?>

<div class="form">
        <form action="includes/changePwd.inc.php" method="POST">
            <div class="input-group">
                <div class="input-field">
                    <input type="password" name="currPassword" id="currPassword" placeholder="Current Password">
                </div>
                <p class ="error" style="color:red"><?php if(isset($errorEmpty)){echo $errorEmpty;}?></p>
                <p class ="error" style="color:red"><?php if(isset($wrongpass)){echo $wrongpass;}?></p>
                <div class="input-field">
                    <input type="password" name="newPassword" id="newPassword" placeholder="New Password">
                </div>
                <p class ="error" style="color:red"><?php if(isset($errorEmpty)){echo $errorEmpty;}?></p>

                <div class="input-field">
                    <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Confirm Password">
                </div>
                <p class ="error" style="color:red"><?php if(isset($errorEmpty)){echo $errorEmpty;}?></p>
                <p style="color:red"><?php if(isset($invalidpassword)){echo $invalidpassword;}?></p>
                <p class ="error" style="color:red"><?php if(isset($notmatch)){echo $notmatch;}?></p>
                <p class ="error" style="color:green"><?php if(isset($success)){echo 'Password changed successfully';}?></p>

            </div>

            <div class="changePass-btn">
               
                <div class="btn-field" >
                    <button id="changePass" class="btns" type="submit" name="submit">Change Password</button>
                </div>
               
            </div>

        </form>
    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function(){
     //fade out error message except the invalid password error
      setTimeout(function(){
          $(".error").fadeOut("slow");
      }, 1000);
  });
</script>