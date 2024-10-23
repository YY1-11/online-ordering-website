<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'includes/dbh.inc.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header("Location: cart.php");
    exit();
}

$total_price = 0;
foreach ($cart as $product_id => $details) {
    $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    $quantity = $details['quantity'];
    $total_price += $product['price'] * $quantity; // Accumulate total price
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $address = $_POST['address'];
    $payment_method = $_POST['payment_method'];

   
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, address, payment_method, total_price, order_date) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$user_id, $address, $payment_method, $total_price]);

   
    $order_id = $pdo->lastInsertId();


    foreach ($cart as $product_id => $details) {
        $quantity = $details['quantity'];
        $stmt = $pdo->prepare("INSERT INTO cart_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$order_id, $product_id, $quantity]);
    }

    unset($_SESSION['cart']);

    header("Location: order_confirmation.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
</head>
<body>

<h1>Checkout</h1>

<form method="POST">
    <label for="address">Shipping Address:</label><br>
    <input type="text" name="address" required><br><br>

    <label for="payment_method">Payment Method:</label><br>
    <select name="payment_method" required>
        <option value="credit_card">Credit Card</option>
        <option value="paypal">PayPal</option>
        <!-- Add other options here -->
    </select><br><br>

    <input type="hidden" name="total_price" value="<?php echo $total_price; ?>">

    <button type="submit">Confirm Order</button>
</form>

</body>
</html>
