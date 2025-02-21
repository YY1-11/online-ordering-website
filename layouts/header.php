<?php
session_start();

// require_once __DIR__ . '/../includes/autoloader.inc.php';


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tinco HK</title>
    <script src="https://kit.fontawesome.com/1616c2d7a9.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="styles.css"/>
   
</head>
<body>
<section id="header">
        <a href="#"><img src="admin/img/logo.png" width="300" class="logo" alt=""></a>

        <div>  
        <div>
            <ul id="navbar">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About us</a></li>
                <li><a href="productPage.php?category=1">Line Seiki</a></li>
                <li><a href="productPage.php?category=2">Markal</a></li>
                <li><a href="productPage.php?category=3">Tempil</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a></li>
                <li><a href="logout.php"><i class="fa-solid fa-user"></i></a></li>
            </ul>
        </div>
    </section>

    
   

    