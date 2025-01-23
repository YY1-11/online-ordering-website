<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'includes/dbh.inc.php';

if (isset($_GET['id'])){

    $product_id = $_GET['id'];

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([ $product_id]);

    $product = $stmt->fetch();

}else{
    header("location: line.php");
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

    <section id="prodetails" class="section-p1">
        <div class="single-image">
            <img src="<?php echo $product['image']?>" width="100%" id="mainImg">
        </div>

        

        <div class="single-details">
            <h2><?php echo htmlspecialchars($product['name'])?>
            </h2>
            <br>
            <h3>
            $<?php echo htmlspecialchars($product['price'])?>
            </h3>
            <br>
            <form action="cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['id']); ?>">
                <input type="number" name="product_quantity" value="1" min="1" required>
                <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                <input type="hidden" name="product_price" value="<?php echo htmlspecialchars($product['price']); ?>">
                <input type="hidden" name="product_image" value="<?php echo htmlspecialchars($product['image']); ?>">
                <button type="submit" class="normal" name="add_to_cart">Add To Cart</button>
            </form>

            <button class="normal" onclick="window.location.href='contact.html';">Send Inquiry <i class="fa-solid fa-envelope"></i></button>
            <h4>Product Details</h4>
            <span>
                <?php echo htmlspecialchars($product['description'])?>
            </span>
        </div>
    </section>


    <script src="script.js"></script>
</body>
</html>


