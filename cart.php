<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'classes/cartContr.class.php';

$cartContr =  new cartContr;
$cartContr->request();

$items = $cartContr->getAll();
$itemCount = $cartContr->getCount();
$total = $cartContr->getTotal();

?>

    <section class = "cart container my-5 py-5">
        <div class = "container mt-5">
            <h2 class="font-weight-bold" >Your cart</h2>
           
        </div>

        <table class="mt-5 pt-5">
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
            <?php if(!empty($items)){ 

             foreach($items as $item){?>
            <tr>
                <td>
                    <div class = "product-info">
                        <div>
                           <img src="admin/<?=$item->getImage()?>" >
                            <p><?=$item->getName()?></p>
                            <br>
                            <small><span>$</span><?=$item->getPrice()?></small>
                            <br>
                            <form method="POST" action="cart.php" id="remove">
                                <input type="hidden" name="product_id" value="<?=$item->getId()?>"/>
                                <input type="submit" name="remove_product" class="remove-btn" value="Remove"/>
                            </form>
                        </div>
                    </div>
                </td>
                <td>
                    
                    <form method="POST" action="cart.php">
                        <input type="hidden" name="product_id" value="<?=$item->getId()?>"/>
                        <input type="number" name="product_quantity" value="<?=$item->getQuantity()?>" min="0"/>
                        <input type="submit" class = "edit-btn" value="Edit" name="edit_quantity"/>
                    </form>

                   

                </td>
                <td>
                    <span>$</span>
                    <span class = "product-price"><?php echo $itemTotal = $item->getQuantity() * $item->getPrice();?></span>
                </td>
            </tr>

            <?php } 
             }else { ?>
                <p>There are no items in the shopping cart, <a href="productPage.php?category=1">start shopping</a></p>
                
            <?php } ?>
        </table>

        
        <div class="cart-total">
            <table>
                <tr>
                    <td>Total</td>
                <?php if($itemCount){ ?>
                    <td>$<?=$total?></td>
                </tr>
                <?php } ?>
            </table>
        </div>

        <div class="checkout-container">
            <form method="POST" action="checkout.php">
                <input type="submit" class="normal" value ="Checkout" name="checkout"/>
            </form>
        </div>
    </section>

</body>
</html>
 
    