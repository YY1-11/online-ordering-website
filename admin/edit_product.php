<?php

require_once 'sidemenu.php';

if(isset($_GET['product_id'])){
    $product_id = $_GET['product_id'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id =? ");
    $stmt->execute([$product_id]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

}else if(isset($_POST['edit_btn'])){
    
    $product_id = $_POST['product_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $status = $_POST['status'];
   
    $stmt = $pdo->prepare("UPDATE products SET name = ?, price=?, stock=?, description=?, category_id=?, status=?
    WHERE id=?");

    if($stmt->execute([$name, $price,$stock,$description,$category,$status, $product_id])){
        header('location: products.php?edit_success_message=Product has been updated successfully');

    }else{
        header('location: products.php?edit_failure_message=Error occured, try again');
    }

}else if(isset($_POST['delete_btn'])){
    $product_id = $_POST['product_id'];
    $stmt = $pdo->prepare('DELETE FROM products WHERE id=? ');
    if($stmt->execute([$product_id])){
        header('location: products.php?deleted_successfully=Product has been deleted successfully');

    }else{
        header('location: products.php?deleted_failure=Error deleting product');

    }

}

else{
    header('location: products.php');
    exit();
}

?>


    <section id="product_details">
        <form id="productDetails" method="POST" action="edit_product.php">
            <h2>Edit Products</h2>
            <?php foreach($products as $product) { ?>
                
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <br>
                <label>Product Name</label>
                <input type="text" name="name" placeholder="Product Name" value="<?php echo $product['name']; ?>">
                <br>
                <label>Price</label>
                <input type="number" step="0.01" name="price" placeholder="Price" value="<?php echo $product['price']; ?>">
                <br>
                <label>Stock</label>
                <input type= "number" name="stock" placeholder="Stock" value="<?php echo $product['stock']; ?>" >
                <br>
                <label>Descritpion</label>
                <input type= "text" name="description" placeholder="Description" value="<?php echo $product['description']; ?>">
                <br>

                <label>Category</label>
                <select class="form-select" name="category" >
                    <option value="1">1: Line Seiki </option>
                    <option value="2">2: Markal</option>
                    <option value="3">3: Tempil</option>
                </select>
                <br>

                <label>Status</label>
                <select class="form-select" name="status">
                    <option value="1">Active</option>
                    <option value="2">Inactive</option>
                    <option value="3">Archived</option>
                </select>
                <br>

  
                <input type="text" name="image" placeholder="Image" value="<?php echo $product['image']; ?>">  

                <div class="edit-btn">
                    <input type="submit" class = "edit-btn" value="Edit" name="edit_btn"/>
                </div>

                <div class="delete-btn">
                    <input type="submit" class = "delete-btn" value="Delete" name="delete_btn"/>
                </div>



            <?php } ?>              
        </form>
        
    </section>
   
</body>
</html>