
<?php
session_start();
require_once 'includes/dbh.inc.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);



if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id']; 
    $quantity = intval($_POST['quantity']); 
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = array(
            'quantity' => $quantity
        );
    }

    echo '<pre>';
    print_r($_SESSION['cart']);
    echo '</pre>';
    

    header('Location: cart.php');
    exit();
} else {
    header('Location: line.php');

}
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
        <a href="#"><img src="img/logo.png" width="300" class="logo" alt=""></a>

        <div>  
            <ul id="navbar">
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About us</a></li>
                <li><a class = "active" href="line.php">Line Seiki</a></li>
                <li><a href="tempil.html">Tempil</a></li>
                <li><a href="markal.html">Markal</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a></li>
                <li><a href="signup.php"><i class="fa-solid fa-user"></i></a></li>
            </ul>
        </div>
    </section>
    <script src="script.js"></script>
</body>
</html>


