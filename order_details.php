<?php



require_once 'includes/dbh.inc.php';
require_once('layouts/header.php');


//get products

if(isset($_POST['order_details_btn'])&& isset($_POST['order_id'])){
    $order_id = $_POST['order_id'];
    $stmt = $pdo->prepare("SELECT * FROM cart_items WHERE order_id = ?");
    $stmt->execute([$order_id]);
    $order_details = $stmt->fetchAll(PDO::FETCH_ASSOC);

}else{
    header('location: logout.php');
    exit();
}




?>


    <h2>Order details</h2>

    <table class="mt-5 pt-5">
            <tr>
                <th>Product Name</th>
                <th>Price</th>
                <th>Quantity</th>

               
            </tr>

            <?php if (empty($order_details)): ?>
            <tr>
                <td colspan="3">No order details found.</td>
            </tr>
        <?php else: ?>

            <?php foreach ($order_details as $row): ?>

           
            <tr>
                
                <td>
                    <span><?php echo $row['product_name'];?></span>
                </td>
                <td>
                    <span>$<?php echo $row['product_price'];?></span>
                </td>
                <td>
                    <span><?php echo $row['quantity'];?></span>
                </td>
              
            
        <?php endforeach ?>
        <?php endif; ?>

                
    </table>

</body>

</html>