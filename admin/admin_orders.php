<?php
session_start();
require_once '../includes/dbh.inc.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']);
    $stmt = $pdo->prepare("DELETE FROM orders WHERE order_id = ?");
    $stmt->execute([$order_id]);

    header("Location: admin_orders.php?status=order_deleted");
    exit();
}

$stmt = $pdo->query("SELECT orders.order_id, users.firstName, users.lastName, orders.total_price, orders.order_date 
                    FROM orders 
                    JOIN users ON orders.user_id = users.id
                    ORDER BY orders.order_date DESC");
$orders = $stmt->fetchAll();

$product_sales_stmt = $pdo->query("SELECT p.name, SUM(ci.quantity) AS total_quantity 
                                   FROM cart_items ci
                                   JOIN products p ON ci.product_id = p.id
                                   GROUP BY p.name
                                   ORDER BY total_quantity DESC");
$product_sales = $product_sales_stmt->fetchAll(PDO::FETCH_ASSOC);


$sql = "
    SELECT DATE_FORMAT(o.order_date, '%Y-%m') AS month, SUM(oi.quantity) AS total_sold
    FROM orders o
    JOIN cart_items oi ON o.order_id = oi.order_id
    GROUP BY month
    ORDER BY month ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$sales_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$months = [];
$total_sold = [];

foreach ($sales_data as $row) {
    $months[] = $row['month'];
    $total_sold[] = $row['total_sold'];
}



$months_json = json_encode($months);
$total_sold_json = json_encode($total_sold);


$stmt = $pdo->prepare("
    SELECT DATE(order_date) AS date, SUM(total_price) AS revenue 
    FROM orders 
    WHERE order_date >= (CURDATE() - INTERVAL 7 DAY) 
    GROUP BY DATE(order_date)
    ORDER BY DATE(order_date)
");
$stmt->execute();
$sales_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$dates = [];
$revenues = [];

foreach ($sales_data as $data) {
   
    $days_of_week[] = date('l', strtotime($data['date']));
    $revenues[] = $data['revenue'];
}


$days_of_week_json = json_encode($days_of_week);
$revenues_json = json_encode($revenues);

?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Orders</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>


    <h1>Manage Orders</h1>
    <p>Total Orders: <?php echo count($orders); ?></p>


    <?php if ($orders): ?>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Total Price</th>
                    <th>Order Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                        <td><?php echo htmlspecialchars($order['firstName'] . ' ' . $order['lastName']); ?></td>
                        <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                        <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                        <td>
                            <?php
                            $order_id = $order['order_id'];
                            $stmt_products = $pdo->prepare("SELECT p.name, ci.quantity, p.price 
                                                        FROM cart_items ci
                                                        JOIN products p ON ci.product_id = p.id
                                                        WHERE ci.order_id = ?");
                            $stmt_products->execute([$order_id]);
                            $products = $stmt_products->fetchAll();

                            if ($products):
                                foreach ($products as $product):
                                    echo htmlspecialchars($product['name']) . " (Qty: " . htmlspecialchars($product['quantity']) . ") - $" . number_format($product['price'], 2) . "<br>";
                                endforeach;
                            else:
                                echo "No products found.";
                            endif;
                            ?>
                        </td>
                        <td>
                            <a href="admin_orders.php?action=delete&order_id=<?php echo $order['order_id']; ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>
        <p>No orders found!</p>
    <?php endif; ?>


    <h2>Product Sales Overview</h2>
    <canvas id="productSalesChart"></canvas>

    <script>

        var productNames = <?php echo json_encode(array_column($product_sales, 'name')); ?>;
        var productQuantities = <?php echo json_encode(array_column($product_sales, 'total_quantity')); ?>;

        var ctx = document.getElementById('productSalesChart').getContext('2d');
        var productSalesChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: productNames,
                datasets: [{
                    label: 'Total Quantity Sold',
                    data: productQuantities,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

    <h2>Total Products Sold Each Month</h2>
    <canvas id="salesChart" width="400" height="200"></canvas>
    <script>

        const months = <?php echo $months_json; ?>;
        const totalSold = <?php echo $total_sold_json; ?>;



        let ctx1 = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx1, {
            type: 'line',
            data: {
                labels: months, 
                datasets: [{
                    label: 'Total Products Sold',
                    data: totalSold, 
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 2,
                    fill: true
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true 
                    }
                },
                responsive: true
            }
        });
    </script>

<h2>Total Revenue in the Last 7 Days</h2>
    <canvas id="revenueChart" width="400" height="200"></canvas>

    <script>

        var daysOfWeek = <?php echo $days_of_week_json; ?>;
        var revenues = <?php echo $revenues_json; ?>;


        let ctx2 = document.getElementById('revenueChart').getContext('2d');
        var revenueChart = new Chart(ctx2, {
            type: 'line',
            data: {
                labels: daysOfWeek,  
                datasets: [{
                    label: 'Revenue ($)',
                    data: revenues,  
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 2,
                    fill: true
                }]
            },
            options: {
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Day of the Week'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Revenue ($)'
                        }
                    }
                }
            }
        });
    </script>



</body>

</html>