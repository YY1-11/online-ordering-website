<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once '../includes/autoloader.inc.php';

if(!isset($_SESSION['user_id'])||$_SESSION['is_admin']!=1){
    header("location:../login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tinco HK</title>
    <script src="https://kit.fontawesome.com/1616c2d7a9.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="admin.css"/>
   

</head>
<body>

    <div class = "container">
        <aside>
            <div class="top">
                <div class="logo">
                    <img src="img/small_logo.png">
                    <h2>Tinco HK</h2>
                </div>
                <div class="close" id="close-btn">
                    <i class="fa-solid fa-xmark"></i>
                </div>
            </div>

            <div class="sidebar">
                <a href="index.php">
                <i class="fa-solid fa-border-all"></i>
                <h3>Dashboard</h3>
                </a>
         
            
                <a href="users.php">
                <i class="fa-solid fa-users"></i>
                <h3>Users</h3>
                </a>
            
      
                <a href="orders.php">
                <i class="fa-regular fa-clipboard"></i>
                <h3>Orders</h3>
                </a>

    
                <a href="analytics.php">
                <i class="fa-solid fa-chart-line"></i>
                <h3>Analytics</h3>
                </a>
            
    
                <a href="products.php">
                <i class="fa-solid fa-boxes-stacked"></i>
                <h3>Products</h3>
                </a>

                <a href="add_product.php">
                <i class="fa-solid fa-plus"></i>
                <h3>Add New Product</h3>
                </a>

                <a href="../includes/logout.inc.php">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <h3>Logout</h3>
                </a>

            </div>

        </aside>