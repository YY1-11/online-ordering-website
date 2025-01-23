<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'layouts/header.php';


$sql = "SELECT * FROM products WHERE status ='active' AND category_id = 3";

$statement = $pdo->prepare($sql);
$statement->execute();
$products = $statement->fetchAll(PDO::FETCH_ASSOC);


?>


    <section id="page-header2">
        <h1>Tempil</h1>
    
    </section>

    <section id="box"> 
        <p>Tempil is the market leader of the art temperature indicator technology. They have developed a
             wide range of temperature measurement products to meet the needs of applications requiring 
             accurate temperature measurement and temperature control.</p>
    </section>

    <section id="product1" class="section-p1">
        <?php foreach ($products as $product): ?>
            <div class="pro-container">
                <div class="pro" onclick="window.location.href='ElectroCounter.php?id=<?php echo $product['id'];?>';" >
                    <img src="<?php echo $product['image'];?>" alt="" >
               
                    <div class="des">
                        <h4><?php echo htmlspecialchars($product['name']);?></h4>
                        <h4><?php echo number_format($product['price'], 2); ?></h4>
                    </div>
                </div> 
        <?php endforeach; ?>
        
<!-- 
    <section id="product1" class="section-p1">
        <div class="pro-container">
            <div class="pro" onclick="window.location.href='temppen.html';">
                <img src="img/tempil/tempilstik.png" alt="">
               
                <div class="des">
                    <br>
                    <br>
                    <h4>Temperature Indicator</h4>
                    <h4>$300</h4>
                </div>
            </div>
        </div>

        <div class="pro-container">
            <div class="pro" onclick="window.location.href='bloxide.html';">
                <img src="img/tempil/bloxide.png" alt="">
               
                <div class="des">
                    <br>
                    <br>
                    <h4>Bloxide Weldable Primer</h4>
                    <h4>$300</h4>
                </div>
            </div>
        </div>

        <div class="pro-container">
            <div class="pro" onclick="window.location.href='strip.html';">
                <img src="img/tempil/strip.png" alt="">
               
                <div class="des">
                    <br>
                    <br>
                    <h4>Thermax Level Strip Indicators</h4>
                    <h4>$300</h4>
                </div>
            </div>
        </div>

        <div class="pro-container">
            <div class="pro" onclick="window.location.href='paint.html';">
                <img src="img/tempil/paint.png" alt="">
               
                <div class="des">
                    <br>
                    <br>
                    <h4>Pyromark High Temperature Paint</h4>
                    <h4>$300</h4>
                </div>
            </div>
        </div>


    </section> -->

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

    <script src="script.js"></script>
</body>
</html>

