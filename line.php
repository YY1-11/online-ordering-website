<?php

require_once 'includes/dbh.inc.php';
require_once('layouts/header.php');

$sql = "SELECT * FROM products WHERE status ='active' AND category_id = 1";

$statement = $pdo->prepare($sql);
$statement->execute();
$products = $statement->fetchAll(PDO::FETCH_ASSOC);



?>


    <section id="page-header">
        <h1>Line Seiki</h1>
    
    </section>

    <section id="box"> 
        <p>A well-known Japanese manufacturer which has grown to become a global leader in industrial, professional
            and even personal counters, serving the needs of markets all over the world.
        We are glad to be their only authorized dealer in the area of Hong Kong & China.</p>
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
        
                    <!-- <br>
                    <br>
                    <h4>Hand-held Tachometer TM 7 series</h4>
                    <h4>$300</h4>
                </div>
            </div>
        </div>

        <div class="pro-container">
            <div class="pro" onclick="window.location.href='PresetCounter.html';">
                <img src="img/line/preset.png" alt="">
               
                <div class="des">
                    <br>
                    <br>
                    <h4>Electronic Preset Counter G48 series</h4>
                    <h4>$300</h4>
                </div>
            </div>
        </div>

        <div class="pro-container">
            <div class="pro" onclick="window.location.href='ElectroCounter.html';">
                <img src="img/line/electro.png" alt="">
               
                <div class="des">
                    <br>
                    <br>
                    <h4>Electromagnetic Counter MCF series</h4>
                    <h4>$300</h4>
                </div>
            </div>
        </div>

        <div class="pro-container">
            <div class="pro" onclick="window.location.href='LengthCounter.html';">
                <img src="img/line/length.png" alt="" >
               
                <div class="des">
                    <br>
                    <br>
                    <h4>Length Measuring Counters RY series</h4>
                    <h4>$300</h4>
                </div>
            </div>
        </div> -->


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


    <script src="script.js"></script>
</body>
</html>

