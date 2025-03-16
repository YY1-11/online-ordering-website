<?php
require_once 'sidemenu.php';
require_once __DIR__ . '/../classes/ajax_orders.class.php';


$orderData = $ajaxOrder->singleOrder();
$userInfo  = $ajaxOrder->userinfo();
$cartItems = $ajaxOrder->cartItems();
$shippingStatus = $ajaxOrder->get_shipping_status();
$paymentStatus = $ajaxOrder->get_payment_status();

//retrieve order information to display
if(!empty($orderData) && !empty($userInfo) && !empty($cartItems)){
    $order_details = $orderData[0];
    $custData = $userInfo[0];
    $proData = $cartItems[0];
    $shippingData = $shippingStatus[0];
    $payment_status = $paymentStatus[0];
}else{
    echo 'couldnt retrieve order information';
}



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST['action'])){
   if($_POST['action'] === 'save'){
        $ajaxOrder->edit();
        //stay at this page if user clicks save
        header("Location: " . $_SERVER['REQUEST_URI']);
        
   }elseif ($_POST['action'] === 'delete'){
        $ajaxOrder->deleteOrder();
        //go out to the orders.php page when user deletes order
        header("Location: orders.php?message=deleted");
        exit;
   }
}
}

?>

    <main>
            <h1>Order #<?=$order_details->id?></h1>

            <div class="orderDetails">

                <div class="order">
                  
                    <div class="middle">
                        <div class="left">
                            <h3>Order Details</h3>
                        </div>   
                    </div>
                    <div class="orderPro">

                        <table>
                            <thead>
                                <tr>
                                    <th>Order Data</th>
                                    <th>Customer Details</th>
                                   
                                </tr>
                            </thead>       
                        </table>
                <div class="forms-container">
                    <div class="order-data">
                        <form method="POST">
                            <div class="form-group">
                                <label>Payment Status:</label>
                               
                                <select class="form-select" name="payment" id="payment" style="margin-left:5px; margin-bottom: 10px;">
                                <?php foreach($paymentStatus as $status): 
                                    //check if the option matches the current value in the database
                                    $selected = ($order_details->payment == $status['name']) ? 'selected' : '';
                                ?>
                                    <option value="<?=htmlspecialchars($status['name']) ?>" <?= $selected?>>
                                        <?=htmlspecialchars($status['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                                                                
                                </select>
                                <br>
                            </div>

                            
                            <div class="form-group">
                                <label>Shipping Status:</label>
                                <select class="form-select" name="shipping" id="shipping" style="margin-left:5px; margin-bottom: 10px;">
                                <?php foreach ($shippingStatus as $row): 
                                    $selected = ($order_details->order_status == $row['name']) ? 'selected' : '';
                                ?>
                                    <option value="<?=htmlspecialchars($row['name']) ?>" <?= $selected ?>>
                                        <?=htmlspecialchars($row['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                                </select>
                                <br>
                            </div>

                            <div class="form-group">
                                <label>Date Ordered:</label>
                                <input style="margin-left:5px; margin-bottom: 10px;" value="<?=htmlspecialchars($order_details->order_date)?>"disabled></input>
                                <br>  
                            </div>      
                            <div class="button">
                                <button type="submit" name="action" value="save" style="cursor: pointer;">Save</button>
                                <button type="submit" name="action" value="delete" style="cursor: pointer;">Delete</button>
                            </div>
                        </form>
                    </div> 
                        
                        
                        <div class="cust-details">
                            <form>
                            <div class="form-group">
                                <label>Name:</label>
                                <input type="text" value="<?php echo htmlspecialchars($custData->firstName) . " " .
                                                                htmlspecialchars($custData->lastName)?>"disabled></input>
                                <br>
                            </div>
                              
                            <div class="form-group">
                                <label>Company:</label>
                                <input type="text" value="<?=htmlspecialchars($order_details->company_name)?>"disabled></input>
                                <br> 
                            </div>

                            <div class="form-group">
                                <label>Email:</label>
                                <input type="text" value="<?=htmlspecialchars($custData->email)?>"disabled></input>
                                <br> 
                            </div>

                                
                            <div class="form-group">

                                <label>Shipping Address:</label>
                                <textarea disabled><?php echo $order_details->user_country . "\n" .
                                             $order_details->user_city . "\n" .
                                            $order_details->user_address1 . "\n" .
                                             $order_details->user_address2; ?></textarea>
                               
                            </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>

                <div class="pro">
                    
                    <div class="middle">
                        <div class="left">
                            <h3>Ordered Products</h3>
                        </div>
                       
                    </div>
                    <div class="orderPro">

                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total Price</th>
                                </tr>
                            </thead>
                            <tbody id = "table_body">
                                
                                <?php $totalPro = 0;
                                foreach($cartItems as $proData): $totalPro += $proData->quantity ?>

                                <tr>
                                    <td><?=htmlspecialchars($proData->product_id)?></td>
                                    <td><?=htmlspecialchars($proData->product_name)?></td>
                                    <td><?=htmlspecialchars($proData->quantity)?></td>
                                    <td>$<?=htmlspecialchars($proData->product_price)?></td>
                                    <td>$<?=htmlspecialchars($proData->product_price * $proData->quantity)?></td>
                                </tr>
                                <?php  endforeach; ?>
                            
                            </tbody>
                            
                        </table>
                    </div>

                </div>
            </div>
    </main>

   <div class="right">
        <div class="order-summ">
            <h3>Order Summary</h3>
            <h4>Order Total: </h4>
            <p>$<?=htmlspecialchars($order_details->order_cost)?></p>
            <br>
            <h4>Total Products: </h4>
            <p><?=htmlspecialchars($totalPro)?></p>
            <br>
            <h4>Customer Phone Number: </h4>
            <p><?=htmlspecialchars($order_details->user_phone)?></p>

        </div>

       
    </div>
</body>
</html>

               

     