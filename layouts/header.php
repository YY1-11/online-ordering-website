<?php

require_once 'includes/dbh.inc.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tinco HK</title>
    <script src="https://kit.fontawesome.com/1616c2d7a9.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="styles.css"/>
    <script src="script.js"></script>
</head>
<body>
<section id="header">
        <a href="#"><img src="img/logo.png" width="300" class="logo" alt=""></a>

        <div>  
        <div>
            <ul id="navbar">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About us</a></li>
                <li><a href="line.php">Line Seiki</a></li>
                <li><a href="tempil.php">Tempil</a></li>
                <li><a href="markal.php">Markal</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="cart.php"><i class="fa-solid fa-cart-shopping"> <?php if(isset($_SESSION['quantity']) && $_SESSION['quantity'] !=0){?> 
                        <span class="cart-quantity"><?php echo $_SESSION['quantity']; ?></span>
                    <?php } ?></i></a></li>
                <li><a href="logout.php"><i class="fa-solid fa-user"></i></a></li>
            </ul>
        </div>
    </section>

    
   

    