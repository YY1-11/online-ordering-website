<?php
session_start();

// require __DIR__ . '/../includes/autoloader.inc.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tinco HK</title>
    <!-- library for icons  -->
    <script src="https://kit.fontawesome.com/1616c2d7a9.js" crossorigin="anonymous"></script>
    <!-- library for animations on website mostly for home page -->
    <script src="https://unpkg.com/scrollreveal" defer></script>
    <script src="script.js" defer></script>
    <!-- link to the style sheet -->
    <link rel="stylesheet" href="styles.css"/>
   
</head>
<body>
<section id="header">
        <a href="home.php"><img src="admin/img/logo.png" width="300" class="logo" alt=""></a>

        <div>  
        <div>
            <ul id="navbar">
                <li><a href="home.php">Home</a></li>
                <li><a href="productPage.php?category=1">Line Seiki</a></li>
                <li><a href="productPage.php?category=2">Markal</a></li>
                <li><a href="productPage.php?category=3">Tempil</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a></li>
                <li><a href="logout.php"><i class="fa-solid fa-user"></i></a></li>
            </ul>
        </div>
    </section>

    
   

    