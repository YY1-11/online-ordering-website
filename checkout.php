<?php

session_start();


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if(!empty($_SESSION['cart'])){

}else{
    header('location: line.php');
}
require_once('layouts/header.php');

?>




    <div class="checkoutForm">
        <h2>Checkout</h2>
        <form id="checkout-form"  method="POST" action="includes/place_order.php">
            
            <div class="input-group">
                
                
                <div class="input-field2 checkout-small-element">
                <label>Country</label>
                
                    <input type="text"  name="country" id = "checkout-country">
                </div>

                
                <div class="input-field2 checkout-small-element inline-fields" >
                <label>Name</label>
                    <input type="text" name="name" id = "checkout-name">
                </div>
                
               
                <div class="input-field2 checkout-small-element  inline-fields">
                <label>Email</label>
                    <input type="email" name="email" id = "checkout-email">
                </div>

  
                <div class="input-field2 checkout-small-element">
                <label>Phone Number</label>
                    <input type="tel" name="phone" id = "checkout-phone">
                        
                </div>
                

                
                <div class="input-field2 checkout-large-element">
                <label>Address line 1 (or Company Name)</label>
                    <input type="text" name="address1" id = "checkout-address1">
                        
                </div>

                
                <div class="input-field2 checkout-large-element">
                    <label>Address line 2 (if applicable)</label>
                    <input type="text"  name="address2" id = "checkout-address2">
                        
                </div>

               
                <div class="input-field2 checkout-small-element">
                <label>Town/City</label>
                    <input type="text" name="city" id = "checkout-city">
                        
                </div>

                <div class="checkout-container">
                    <p>Total amount: $<?php echo $_SESSION['total'];?></p>
                    <input type="submit" class="normal" id="checkout-btn" value="Place Order" name="place_order"/>
                    
                </div>  

            </div>


        </form>
    </div>


</body>
</html>