<?php

require_once __DIR__ . '/includes/login.inc.php';
require_once 'layouts/header.php';

//return error messages
if(isset($_GET['error'])){
    $error = $_GET['error'];

    switch($error){
        case 'stmtfailed':
            $errorStmt =  "Please try again";
            break;

        case 'wrongpassword':
            $errorPass =  "Incorrect Password";
            break;

        case 'usernotfound':
            $errorEmail =  "Email not registered";
            break;  

    }
    
}

if(isset($_GET['signup'])){
    $success = $_GET['signup'];
}

?>


<link rel="stylesheet" href="styles.css"/>

    <div class="form">
        <form action="includes/login.inc.php" method="POST" class="login-form" name="loginForm">
            <div class="input-group">
                <p style="color:green;"><?php if(isset($success)){echo 'Signup success! Please log in here to continue.';}?></p>
                <div class="input-field">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <p style="color:red;" class="error"><?php if(isset($errorEmail)){echo $errorEmail;}?></p>

                <div class="input-field">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="pwd" placeholder="Password" required>  
                </div>
                <p style="color:red;" class="error"><?php if(isset($errorPass)){echo $errorPass;}; if(isset($errorStmt)){echo $errorStmt;};?></p>

            </div>

            <div class="btn-field"> 
                <a href="signup.php" id="signupBtn" class="btns">Sign Up</a>
                <button type="submit" name="submit" id="loginBtn" class="btns">Log in</button>
            </div>

        </form>
    </div>

    
</body>

</html>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function(){
     //fade out error message
      setTimeout(function(){
          $(".error").fadeOut("slow");
      }, 1000);
  });
</script>