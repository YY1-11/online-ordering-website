<?php
require_once 'layouts/header.php';
require_once 'classes/productPage.class.php';

$productPage = new ProductPage;
$proPage = $productPage->displayPro();
list($background, $title, $description) = $productPage->displayInfo();

?>

    <section id="page-header" style="background-image: url('<?=$background?>')">
        <h1><?= htmlspecialchars(string:$title)?></h1>
    </section>

    <section id="box"> 
        <p><?= htmlspecialchars(string: $description)?></p>
    </section>

    <section id="product1" class="section-p1">
    <?php foreach($proPage as $product): ?>
        <div class="pro-container">
       
            <div class="pro">
            <a href="singleProduct.php?id=<?=$product->id?>" >
                <img src="admin/<?=$product->image?>" alt="">
               
                <div class="des">
                    <br>
                    <br>
                    <h4><?=$product->name?></h4>
                    <h4>$<?=$product->price?></h4>
                </div>
            </a>
            </div>
      
        </div>
        <?php endforeach ?>
    </section>

    <footer class="section-p1">
        <div class = "col">
            <img src="img/logo.png" alt="">
            <h4>Contact</h4>
            <p><strong>Address: </strong> skjfbjfbwiefbiwuefb</p>
            <p><strong>Hours: </strong>wjefnwjfwuefbwuiefb</p>
            <p><strong>Phone: </strong>wjebfjkwebfkwejbfkwjef</p>
        </div>

        <div class="col"></div>
    
    </footer>
</body>
</html>