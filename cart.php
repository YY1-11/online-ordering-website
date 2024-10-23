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
                <li><a href="line.php">Line Seiki</a></li>
                <li><a href="tempil.html">Tempil</a></li>
                <li><a href="markal.html">Markal</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a class = "active" href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a></li>
                <li><a href="signup.php"><i class="fa-solid fa-user"></i></a></li>
            </ul>
        </div>
    </section>
</body>
</html>

<?php

session_start();
require_once 'includes/dbh.inc.php';    

$total_price = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    echo '<table>';
    echo '<tr><th>Product</th><th>Name</th><th>Price</th><th>Quantity</th><th>Total</th></tr>';
    foreach ($_SESSION['cart'] as $product_id => $details) {
        // Fetch product details from the database
        $stmt = $pdo->prepare("SELECT name, price, image FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        $item_total = $product['price'] * $details['quantity'];
        $total_price += $item_total;
        

        echo '<tr>';
        echo '<td><img src="'. ($product['image']) .'" width="50"></td>';
        echo '<td>' . htmlspecialchars($product['name']) . '</td>';
        echo '<td>$' . number_format($product['price'], 2) . '</td>';
        echo '<td>' . htmlspecialchars($details['quantity']) . '</td>';
        echo '<td>
        <form action="update_cart.php" method="POST">
            <input type="hidden" name="product_id" value="' . $product_id . '">
            <input type="hidden" name="action" value="decrease">
            <button type="submit">-</button>
        </form>
        <form action="update_cart.php" method="POST">
            <input type="hidden" name="product_id" value="' . $product_id . '">
            <input type="hidden" name="action" value="increase">
            <button type="submit">+</button>
        </td>';
        echo '<td>$' . number_format($item_total, 2) . '</td>';
        echo '<td>
        <form action="remove_from_cart.php" method="POST">
            <input type="hidden" name="product_id" value="' . $product_id . '">
            <button type="submit">Remove</button>
        </form>
        </td>';
        echo '</tr>';
    }
    echo '</table>';
    echo'<br>';

    echo '<h3>Total Price: $' . number_format($total_price, 2) . '</h3>';
    echo'<a href="checkout.php">Proceed to Checkout</a>';
    
} else {
    echo '<p>Your cart is empty!</p>';
}
?>