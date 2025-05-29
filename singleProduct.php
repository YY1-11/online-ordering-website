<?php

require_once 'layouts/header.php';
require_once 'classes/productPage.class.php';

$productPage = new ProductPage();
$onepro = $productPage->get_one_product();

//return error messages
if(isset($_GET['error'])){
    $error = $_GET['error'];
    
}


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
            <?php  if(isset($error) && $error='stock'){ ?>
                <p style="color:red" class="error">You have added too much, there is not enough stock available.</p>
            <?php } ?>
            <form action="cart.php" method="POST" class="form-submit">
                <input type="hidden" name="product_id" class="pid" value="<?php echo htmlspecialchars($onepro->id); ?>">
                <input type="number" name="product_quantity" class="pqty" value="1" min="1"  required>
                <input type="hidden" name="product_name" class="pname" value="<?php echo htmlspecialchars($onepro->name); ?>">
                <input type="hidden" name="product_price" class="pprice" value="<?php echo htmlspecialchars($onepro->price); ?>">
              <button type="submit" class="normal addCartBtn" name="addCartBtn" data-product-id ="<?php echo $onepro->id;?>">Add To Cart</button>
            </form>
s
            <button class="normal" onclick="window.location.href='contact.php';">Send Inquiry <i class="fa-solid fa-envelope"></i></button>
            <h4>Product Details</h4>
            <span>
                <?php echo htmlspecialchars($onepro->description)?>
            </span>
        </div>
    </section>
    <?php require_once 'layouts/footer.html'?>
</body>
</html>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function(){
     //fade out error message
      setTimeout(function(){
          $(".error").fadeOut("slow");
      }, 3000);
  });
</script>