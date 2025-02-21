<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'layouts/header.php';
require_once 'classes/productPage.class.php';

$productPage = new ProductPage();
$onepro = $productPage->get_one_product();


?>

    <section id="prodetails" class="section-p1">
        <div id="message"></div>
        <div class="single-image">
            <img src="admin/<?=$onepro->image?>" width="100%" id="mainImg">
        </div> 

        <div class="single-details">
            <h2><?php echo htmlspecialchars($onepro->name)?>
            </h2>
            <br>
            <h3>
            $<?php echo htmlspecialchars($onepro->price)?>
            </h3>
            <br>
            <form action="cart.php" method="POST" class="form-submit">
                <input type="hidden" name="product_id" class="pid" value="<?php echo htmlspecialchars($onepro->id); ?>">
                <input type="number" name="product_quantity" class="pqty" value="1" min="1"  required>
                <input type="hidden" name="product_name" class="pname" value="<?php echo htmlspecialchars($onepro->name); ?>">
                <input type="hidden" name="product_price" class="pprice" value="<?php echo htmlspecialchars($onepro->price); ?>">
                <button type="submit" class="normal addCartBtn" name="addCartBtn" data-product-id ="<?php echo $onepro->id;?>">Add To Cart</button>
            </form>

            <button class="normal" onclick="window.location.href='contact.html';">Send Inquiry <i class="fa-solid fa-envelope"></i></button>
            <h4>Product Details</h4>
            <span>
                <?php echo htmlspecialchars($onepro->description)?>
            </span>
        </div>
    </section>
</body>
</html>


