<?php

require_once ('sidemenu.php');

// if(!isset($_SESSION['user_id'])||$_SESSION['is_admin']!=1){
//     header("location:../login.php");
//     exit();
// }

$adminFirstName = htmlspecialchars($_SESSION['user_firstName']);


//get orders

$limit = 10;

$stmt = $pdo->prepare("SELECT c.product_id, c.product_name, o.order_date, o.order_status, o.payment
                                FROM orders o
                                INNER JOIN cart_items c ON o.order_id = c.order_id
                                ORDER BY o.order_date DESC
                                LIMIT :limit");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt-> execute();
$recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>
        <main>
            <h1>Dashboard</h1>

            <div class="date">
                <input type="date">
            </div>      
            <div class="insights">

<!-- total sales -->  
                <div class="sales">
                    <i class="fa-solid fa-chart-simple"></i>
                    <div class="middle">
                        <div class="left">
                            <h3>Total Sales</h3>
                            <h1>22,3434</h1>
                        </div>
                        <!-- <div class="progress">
                            <svg>
                                <circle cx="38" cy="38" r="36"></circle>
                            </svg>
                            <div class="number">
                                <p>90%</p>
                            </div>
                        </div> -->
                    </div>
                    <small class="text-muted">Last 24 hours</small>
                </div>

<!-- expenses -->
                <div class="expenses">
                    <i class="fa-solid fa-chart-simple"></i>
                    <div class="middle">
                        <div class="left">
                            <h3>New Users</h3>
                            <h1>22,3434</h1>
                        </div>
                        <!-- <div class="progress">
                            <!<svg>
                                <circle cx="38" cy="38" r="36"></circle>
                            </svg> -->
                            <!-- <div class="number">
                                <p>90%</p>
                            </div>
                        </div>  -->
                    </div>
                    <small class="text-muted">Last 24 hours</small>
                </div>

<!-- income -->
                <div class="income">
                    <i class="fa-solid fa-chart-simple"></i>
                    <div class="middle">
                        <div class="left">
                            <h3>Total Revenue</h3>
                            <h1>22,3434</h1>
                        </div>
                        <!-- <div class="progress">
                            <svg>
                                <circle cx="38" cy="38" r="36"></circle>
                            </svg>
                            <div class="number">
                                <p>90%</p>
                            </div>
                        </div> -->
                    </div>
                    <small class="text-muted">Last 24 hours</small>
                </div>

            </div>
            <!-- <div class="add-product">
                    <div>
                        <i class="fa-solid fa-plus"></i>
                        <h3>Add product</h3>
                    </div>
            </div> -->

<!-- recent orders -->

            <div class="recent-orders">
                <h2>Recent Orders</h2>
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

<!-- top right  -->

        <div class="top-right">
            <p>Welcome Back, <b><?php echo $adminFirstName ?></b></p>
            <small class="text-muted">Admin</small> 
        </div>

    </div>

</body>
</html>