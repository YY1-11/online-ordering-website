<?php

session_start();

require_once('layouts/header.php');
?>




    <div class="checkoutForm">
        <h2>Payment</h2>
        <form id="checkout-form"  method="POST" action="includes/place_order.php">
            
            <div class="input-group">
                
                
                <p>Total Payment: $<?php if(isset($_SESSION['total'])){echo $_SESSION['total'];}?></p>
                <?php if(isset($_SESSION['total'])&& $_SESSION['total'] !=0 ){?>
                <input type ="submit" class = "normal" value = "Pay Now"/>
                <?php } else{ ?>
                    <p>You don't have an order</p>
                <?php } ?>

            </div>


        </form>
    </div>


</body>
</html>