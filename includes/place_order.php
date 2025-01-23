<?php

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'dbh.inc.php';

if(isset($_POST['place_order'])){

    $country = $_POST['country'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address1 = $_POST['address1'];
    $address2 = $_POST['address2'];
    $city = $_POST['city'];
    $order_cost = $_SESSION['total'];
    $order_status = 'processing';
    
    
    
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id']; 
    } else {
        header("Location: ../signup.php");
        die();
    }

    $stmt = $pdo -> prepare("INSERT INTO orders(order_cost, order_status, user_id, user_phone, user_country, user_city, user_address1, user_address2) 
                    VALUES (?,?,?,?,?,?,?,?);");

    $stmt_status = $stmt->execute([$order_cost, $order_status, $user_id, $phone, $country, $city, $address1, $address2]);

    if(!$stmt_status){
        header("location: ../line.php");
        exit();
    }

    $order_id = $pdo->lastInsertId();

    
   
    foreach($_SESSION['cart'] as $key => $value){

        $product = $_SESSION['cart'][$key];
        $product_id = $product['product_id'];
        $product_name = $product['product_name'];
        $product_image = $product['product_image'];
        $product_price = $product['product_price'];
        $product_quantity = $product['product_quantity'];

       $stmt1 = $pdo->prepare("INSERT INTO cart_items (order_id,product_id,quantity,product_name,user_id,product_price)
                        VALUES (?,?,?,?,?,?) ");

        $stmt1 -> execute([$order_id, $product_id, $product_quantity, $product_name, $user_id,$product_price ]);
    }

    header('location: ../payment.php');
    




    





}