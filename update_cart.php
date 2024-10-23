<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id']) && isset($_POST['action'])) {
    $product_id = $_POST['product_id'];
    $action = $_POST['action'];
    
    if (isset($_SESSION['cart'][$product_id])) {
        if ($action == 'decrease') {
            $_SESSION['cart'][$product_id]['quantity']--;
            if ($_SESSION['cart'][$product_id]['quantity'] <= 0) {
                unset($_SESSION['cart'][$product_id]);
            }
        } elseif ($action == 'increase') {
            $_SESSION['cart'][$product_id]['quantity']++;
        }
    }
    
    header('Location: cart.php');
    exit();
} else {
    header('Location: cart.php');
    exit();
}
