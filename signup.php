<a?php

require_once 'includes/config_session.inc.php';
require_once 'includes/signup_view.inc.php';


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tinco HK</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://kit.fontawesome.com/1616c2d7a9.js" crossorigin="anonymous"></script>
</head>

<body>

    <section id="header">
        <a href="#"><img src="img/logo.png" width="300" class="logo" alt=""></a>

        <div>
            <ul id="navbar">
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About us</a></li>
                <li><a href="line.html">Line Seiki</a></li>
                <li><a href="tempil.html">Tempil</a></li>
                <li><a href="markal.html">Markal</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a href="cart.html"><i class="fa-solid fa-cart-shopping"></i></a></li>
                <li><a class="active" href="signup.php"><i class="fa-solid fa-user"></i></a></li>
            </ul>
        </div>
    </section>


    <script src="script.js"></script>

    <div class="form">
        <h1 id="title">Sign Up</h1>
        <form action="includes/signup.inc.php" method="post" class="signup-form" name="signupForm">
            
            <div class="input-group">

                <div class="input-field" id="nameField">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" placeholder="First Name" name="firstName" >
                </div>

                <div class="input-field" id="nameField">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" placeholder="Last Name" name="lastName" >
                </div>

                <div class="input-field">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" placeholder="Email" name="email" >
                </div>

                <div class="input-field">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" placeholder="Password" name="pwd">
                        
                </div>

            </div>

            <div class="btn-field">
                <button type="submit" id="signupBtn">Sign Up</button>
                <!-- <button type="submit" id="loginBtn" >Log In</button> -->
                <a href="login.php" id="loginBtn">Log In</a>

            </div>

        </form>
    </div>

    <?php
    check_signup_errors();
    ?>

    
</body>


</html>