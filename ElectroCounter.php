<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'layouts/header.php';

session_start();
require_once 'includes/dbh.inc.php';

if (isset($_GET['id'])){

    $product_id = $_GET['id'];

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([ $product_id]);

    $product = $stmt->fetch();

}else{
    header("location: line.php");
    
}

?>

    <section id="prodetails" class="section-p1">
        <div class="single-image">
            <img src="<?php echo $product['image']?>" width="100%" id="mainImg">
        </div>

        

        <div class="single-details">
            <h2><?php echo htmlspecialchars($product['name'])?>
            </h2>
            <br>
            <h3>
            $<?php echo htmlspecialchars($product['price'])?>
            </h3>
            <br>
            <form action="cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['id']); ?>">
                <input type="number" name="product_quantity" value="1" min="1" required>
                <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                <input type="hidden" name="product_price" value="<?php echo htmlspecialchars($product['price']); ?>">
                <input type="hidden" name="product_image" value="<?php echo htmlspecialchars($product['image']); ?>">
                <button type="submit" class="normal add-cart-btn" name="add_to_cart" data-product-id ="<?php echo $product['id'];?>">Add To Cart</button>
            </form>

            <button class="normal" onclick="window.location.href='contact.html';">Send Inquiry <i class="fa-solid fa-envelope"></i></button>
            <h4>Product Details</h4>
            <span>
                <?php echo htmlspecialchars($product['description'])?>
            </span>
        </div>
    </section>


    <script>
        $(document).ready(function(){
            //add to cart function
            $('.add-cart-btn').click(function(){
                let product_id = $(this).data('product-id');
                $.ajax({
                    url: "includes/add-to-cart.php",
                    type: "POST",
                    data:{
                        product_id:product_id
                    },
                    dataType: "json",
                    success: function(response){
                        alert("Added to cart successfully");
                    }
                })

                alert(product_id);
            })
        });
       
    </script>
</body>
</html>


