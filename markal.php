<?php

require_once 'includes/dbh.inc.php';

$sql = "SELECT * FROM products WHERE status ='active' AND category_id = 2";

$statement = $pdo->prepare($sql);
$statement->execute();
$products = $statement->fetchAll(PDO::FETCH_ASSOC);


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tinco HK</title>
    <script src="https://kit.fontawesome.com/1616c2d7a9.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="styles.css"/>
</head>
<body>
    
    <section id="header">
        <a href="#"><img src="img/logo.png" width="300" class="logo" alt=""></a>

        <div>  
            <ul id="navbar">
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About us</a></li>
                <li><a href="line.php">Line Seiki</a></li>
                <li><a href="tempil.php">Tempil</a></li>
                <li><a class = "active" href="markal.php">Markal</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a></li>
                <li><a href="signup.php"><i class="fa-solid fa-user"></i></a></li>
            </ul>
        </div>
    </section>

    <section id="page-header3">
        <h1>Markal</h1>
    
    </section>

    <section id="box"> 
        <p>Markal is the global leader in high-performance, hand-held industrial marking products, 
            they produce and sell high-performance industrial markers for the all industries.

        </p>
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
        
    

    <!-- <section id="product1" class="section-p1">
        <div class="pro-container">
            <div class="pro" onclick="window.location.href='paintstik.html';">
                <img src="img/markal/paintstik.png" alt="">
               
                <div class="des">
                    <br>
                    <br>
                    <h4>B Paintstik</h4>
                    <h4>$300</h4>
                </div>
            </div>
        </div>

        <div class="pro-container">
            <div class="pro" onclick="window.location.href='quik.html';">
                <img src="img/markal/quikstik.png" alt="">
               
                <div class="des">
                    <br>
                    <br>
                    <h4>Quik Stik</h4>
                    <h4>$300</h4>
                </div>
            </div>
        </div>

        <div class="pro-container">
            <div class="pro" onclick="window.location.href='ht.html';">
                <img src="img/markal/ht.png" alt="">
               
                <div class="des">
                    <br>
                    <br>
                    <h4>Pro Line HT</h4>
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

