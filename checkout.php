<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('error_log', __DIR__ . '/php-error.log');

require_once 'layouts/header.php';
require_once 'classes/sessionStorage.class.php';
require_once 'classes/cartContr.class.php';
require_once 'classes/order.class.php';

//cant get into checkout page without logging in or signing up
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
//cant get into checkout page without having cart items
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$cartContr =  new cartContr;
$total = $cartContr->getTotal();
$cartItems = $cartContr->getAll();

if(isset($_POST['place_order'])){
    $order = new Order($cartContr);
    

    if(!$order->cartItems()){
         //if the order isnt inserted then get the errors
        $error = $order->getErrors();
    }else {

        //generate invoice 
        ob_start();
        include 'invoice.php'; 
        $htmlInvoice = ob_get_clean();
        //send the invoice
        require 'sendInvoice.php';
    }

}
?>



<h2 style="margin-top: 30px; margin-left: 90px;">Shipping information</h2>
    <div class="checkoutForm">
       
        <form id="checkout-form"  method="POST">
            
            <div class="input-group">

                <div class="input-field2 ">
                <label>Phone Number (required)</label>
                    <input type="tel" name="phone" id="checkout-phone">
                </div>
                <p style="color:red; font-size:13px;" class="error"><?php if(isset($error['phone'])){echo $error['phone'];}?></p>
                
                <div class="input-field2">
                <label>Company Name (if applicable)</label>
                    <input type="text" name="company" id = "company">

                </div>
                
                <div class="input-field2 ">
                <label>Country (required)</label>
                
                    <input type="text"  name="country" id = "checkout-country">
                </div>
                <p style="color:red;font-size:13px;" class="error"><?php if(isset($error['country'])){echo $error['country'];}?></p>
                
                <div class="input-field2 ">
                <label>Town/City (required)</label>
                    <input type="text" name="city" id = "checkout-city">
                        
                </div>
                <p style="color:red;font-size:13px;" class="error"><?php if(isset($error['city'])){echo $error['city'];}?></p>
                
                <div class="input-field2 ">
                <label>Address line 1 (required)</label>
                    <input type="text" name="address1" id = "checkout-address1">
                        
                </div>
                <p style="color:red;font-size:13px;" class="error"><?php if(isset($error['address1'])){echo $error['address1'];}?></p>
                
                <div class="input-field2 ">
                    <label>Address line 2 (if applicable)</label>
                    <input type="text"  name="address2" id = "checkout-address2">
                        
                </div>
                <p style="color:red;font-size:13px;margin-bottom:1rem;" class="error"><?php if(isset($error['address2'])){echo $error['address2'];}?></p>
                
                    <p style="position:absolute; left: 20px; bottom:84px;">Total amount: $<?=$total?></p>
               
                <div class="btn-field" style="margin-top: 20px; position: absolute; left: 20px; bottom: 20px; width: 250px;">
                    <button type="submit" class="btns" id="checkout-btn" value="Place Order" name="place_order">Place order</button>                
                </div>
                
            </div>


        </form>

        <div class="order-summ">
        <h3>Order Summary</h3>
        <br>
           <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
            <?php 
                foreach($cartItems as $item):?>

                <tr>
                    <td><?=htmlspecialchars($item->getName())?></td>
                    <td><?=htmlspecialchars($item->getQuantity())?></td>
                    <td>$<?=htmlspecialchars($item->getPrice() * $item->getQuantity())?></td>
                   
                </tr>
            <?php  endforeach; ?>
            </tbody>
           </table>
        </div>
    </div>


</body>
</html>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function(){
     //fade out error message except the invalid password error
      setTimeout(function(){
          $(".error").fadeOut("slow");
      }, 3000);
  });
</script>