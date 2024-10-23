<?php
require_once 'includes/config_session.inc.php';
require_once 'includes/signup_view.inc.php';
require_once 'includes/login_view.inc.php';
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
                <li><a class="active" href="logout.php"><i class="fa-solid fa-user"></i></a></li>
            </ul>
        </div>
    </section>


    <script src="script.js"></script>

        <form action="includes/logout.inc.php" method="post" class="logout-form" name="logoutForm">
        <div class="btn-field">
            <button id="logoutBtn">Log out</button>
        </div>
        
        </form>
    

    <?php
    check_login_errors();
    ?>

    
</body>

</html>