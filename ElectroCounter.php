<?php
session_start();
require_once 'includes/dbh.inc.php';

// Check if the 'id' parameter is present in the URL and is a number
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = (int)$_GET['id'];

    // Fetch the product from the database using the ID
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if (!$product) {
        // If no product is found, handle the error
        echo "Product not found.";
        exit();
    }
} else {
    // Handle case where ID is not valid
    echo "Invalid product ID.";
    exit();
}
// Continue displaying the product information on the page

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
                <li><a class = "active" href="line.php">Line Seiki</a></li>
                <li><a href="tempil.html">Tempil</a></li>
                <li><a href="markal.html">Markal</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a href="cart.html"><i class="fa-solid fa-cart-shopping"></i></a></li>
                <li><a href="signup.php"><i class="fa-solid fa-user"></i></a></li>
            </ul>
        </div>
    </section>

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
            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['id']); ?>">
                <input type="number" name="quantity" value="1" min="1" required>
                <button type="submit" class="normal">Add To Cart</button>
            </form>

            <button class="normal" onclick="window.location.href='contact.html';">Send Inquiry <i class="fa-solid fa-envelope"></i></button>
            <h4>Product Details</h4>
            <span>
                <?php echo htmlspecialchars($product['description'])?>
            </span>
            <div class="reviews">
                <h4>Reviews</h4>
                <?php
                $stmt = $pdo->prepare("SELECT r.*, u.firstName, u.lastName FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC");    
                $stmt->execute([$product['id']]);
                $reviews = $stmt->fetchAll();

                foreach ($reviews as $review) {
                    echo "<div class='review'>";
                    echo "<p>" . str_repeat("★", $review['rating']) . "</p>";
                    echo "<p>" . htmlspecialchars($review['comment']) . "</p>";
                    echo "<p>By: " . htmlspecialchars($review['firstName'].' '.$review['lastName']) . "</p>";
                    echo "</div>";
                    echo"<br>";
                }
                ?>
            </div>

            <div class="review-form">
                <h4>Write a Review</h4>
                <form action="submit_review.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <label for="rating">Rating:</label>
                    <select name="rating" required>
                        <option value="5">5 Stars</option>
                        <option value="4">4 Stars</option>
                        <option value="3">3 Stars</option>
                        <option value="2">2 Stars</option>
                        <option value="1">1 Star</option>
                    </select>
                    <label for="comment">Comment:</label>
                    <textarea name="comment" required></textarea>
                    <button type="submit">Submit Review</button>
                </form>
            

    </section>


    <script src="script.js"></script>
</body>
</html>


