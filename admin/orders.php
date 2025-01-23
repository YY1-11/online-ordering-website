<?php
require_once('sidemenu.php');

$stmt = $pdo->prepare("SELECT c.product_id, c.product_name, o.order_date, o.order_status, o.payment
                                FROM orders o
                                INNER JOIN cart_items c ON o.order_id = c.order_id
                                ORDER BY o.order_date DESC");
$stmt-> execute();
$recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);



?>

        <main>
            <div class="recent-orders">
                <h2>Orders</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Product Number</th>
                            <th>Payment</th>
                            <th>Order Date</th>
                            <th>Shipping Status</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_orders as $recent_order) {  ?>
                        <tr>
                            <td><?php echo $recent_order['product_name'];?></td>
                            <td><?php echo $recent_order['product_id']; ?></td>
                            <td><?php echo $recent_order['payment']; ?></td>
                            <td><?php echo $recent_order['order_date']; ?></td>
                            <td><?php echo $recent_order['order_status']; ?></td>
                            <td><a href="order-details.php?order_id=<?php echo $order['order_id']?>">Details</a></td>
                        </tr>
                        <?php  } ?>
                    </tbody>
                </table>
            </div>
        </main>


</body>
</html>