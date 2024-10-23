<?php
session_start();
require_once '../includes/dbh.inc.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: ../login.php");
    exit();
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>Welcome to the Admin Dashboard</h1>

    <a href="admin_products.php">Products</a>
    <a href="manage_users.php">Users</a>
    <a href="admin_orders.php">Orders</a>
    <a href="admin_reviews.php">Reviews</a>

</body>
</html>
