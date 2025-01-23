<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'sidemenu.php';


$stmt = $pdo->prepare("SELECT * FROM products ORDER BY id ASC");
$stmt-> execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

        <main>
            <div class="recent-orders">

                <h2>Products</h2>
                <?php if(isset($_GET['edit_success_message'])) { ?>
                    <p style="color:green;"><?php echo $_GET['edit_success_message']; ?></p>
                <?php } ?>

                <?php if(isset($_GET['edit_failure_message'])) { ?>
                    <p style="color:red;"><?php echo $_GET['edit_failure_message']; ?></p>
                <?php } ?>

                <?php if(isset($_GET['deleted_successfully'])) { ?>
                    <p style="color:green;"><?php echo $_GET['deleted_successfully']; ?></p>
                <?php } ?>

                <?php if(isset($_GET['deleted_failure'])) { ?>
                    <p style="color:red;"><?php echo $_GET['deleted_failure']; ?></p>
                <?php } ?>

                <table>
                    <thead>
                        <tr>
                            <th>Product Number</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Description</th>
                            <th>Category ID</th>
                            <th>Status</th>
                            <th>Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $product) {  ?>
                        <tr>
                            <td><?php echo $product['id'];?></td>
                            <td><?php echo $product['name']; ?></td>
                            <td><?php echo $product['price']; ?></td>
                            <td><?php echo $product['stock']; ?></td>
                            <td><?php echo $product['description']; ?></td>
                            <td><?php echo $product['category_id']; ?></td>
                            <td><?php echo $product['status']; ?></td>
                            <td><a href="edit_product.php?product_id=<?php echo $product['id']?>">Edit</a></td>
                        </tr>
                        <?php  } ?>
                    </tbody>
                </table>
            </div>
        </main>


</body>
</html>