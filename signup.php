<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/signup.inc.php';
require_once __DIR__ . '/layouts/header.php';

//return error messages
if(isset($_GET['error'])){
    $error = $_GET['error'];

    switch($error){
        case 'emptyinput':
            $errorEmpty =  "Please fill this in";
            break;

        case 'invalidemail':
            $errorEmail =  "Please fill in a valid email address";
            break;

        case 'emailregistered':
            $errorEmailreg =  "Email already registered";
            break;  
        
        case 'invalidfirstname':
            $validFName =  "First name must only contain characters";
            break; 

        case 'invalidlastname':
            $validLName =  "Last name must only contain characters";
            break; 

        case 'invalidpassword':
            $invalidpassword =  "Password must contain at least 8 characters, at least one uppercase, at least one lowercase, at least one digit.";
            break; 

        // case 'pwd_one_digit':
        //     $pwd_one_digit =  "Password must have at least one digit";
        //     break; 

        // case 'pwd_lowercase':
        //     $pwd_lowercase =  "Password must have at least one lowercase letter";
        //     break; 

        // case 'pwd_uppercase':
        //     $pwd_uppercase =  "Password must have at least one uppercase letter";
        //     break; 
    }
    
}

?>



    <script src="script.js"></script>

    <div class="form">
        <form action="includes/signup.inc.php" method="POST" class="signup-form" name="signupForm">
            
            <div class="input-group">

                <div class="input-field" id="nameField">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" placeholder="First Name" name="firstName" required>
                </div>
                <p style="color:red;" class="error"><?php if(isset($errorEmpty)){echo $errorEmpty;}?></p>
                <p style="color:red;" class="error"><?php if(isset($validFName)){echo $validFName;}?></p>

                <div class="input-field" id="nameField">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" placeholder="Last Name" name="lastName" required>
                </div>
                <p style="color:red;" class="error"><?php if(isset($errorEmpty)){echo $errorEmpty;}?></p>
                <p style="color:red;" class="error"><?php if(isset($validLName)){echo $validLName;}?></p>

                <div class="input-field">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" placeholder="Email" name="email" required>
                </div>
                <p style="color:red;" class="error"><?php if(isset($errorEmpty)){echo $errorEmpty;}?></p>
                <p style="color:red;" class="error"><?php if(isset($errorEmail)){echo $errorEmail;}?></p>
                <p style="color:red;" class="error"><?php if(isset($errorEmailreg)){echo $errorEmailreg;}?></p>

                <div class="input-field">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" placeholder="Password" name="pwd" required> 
                </div>
                <p style="color:red;" class="error"><?php if(isset($errorEmpty)){echo $errorEmpty;}?></p>
                <p style="color:red;"><?php if(isset($invalidpassword)){echo $invalidpassword;}?></p>
                

            </div>

            <div class="btn-field" style="margin-top: 70px;">
                <button type="submit" name="submit" id="signupBtn" class="btns">Sign Up</button>
                <a href="login.php" id="loginBtn" class="btns">Log In</a>

            </div>

        </form>
    </div>
</body>


</html>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function(){
     //fade out error message except the invalid password error
      setTimeout(function(){
          $(".error").fadeOut("slow");
      }, 1000);
  });
</script>