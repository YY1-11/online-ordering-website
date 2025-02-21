<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('error_log', __DIR__ . '/php-error.log');


require_once 'dbh.class.php';

class Product{
    private $id;
    private $quantity;
    private $name;
    private $price;
    private $stock;
    private $image;

    public function __construct(){
        $this->id;
        $this->quantity;
        $this->name;
        $this->price;
        $this->stock;
        $this->image;
    }

    public function getId(){
        return $this->id;
    }

    public function getQuantity(){
        return $this->quantity;
    }
    public function setQuantity($quantity){
        $this->quantity = $quantity;
    }
    public function setId($id){
        $this->id = $id;
    }
    public function getName(){
        return $this->name;
    }

    public function setName($name){
        $this->name = $name;
    }

    public function getPrice(){
        return $this->price;
    }

    public function setPrice($price){
        $this->price = (float)$price;
    }

    public function getStock(){
        return $this->stock;
    }

    public function setStock($stock){
        $this->stock = (int)$stock;
    }

    public function getImage(){
        return $this->image;
    }

    public function setImage($image){
        $this->image = $image;
    }

    
    public function create(){
        

        $DB = new Dbh;
    
        $arr = [
            'name' => $_POST['product_name'],
            'price' => $_POST['price'],
            'stock' => $_POST['stock'],
            'description' => $_POST['description'],
            'category_id' => $_POST['category_id'],
            'status' => $_POST['status']
        ];
         // Handle the uploaded image
         if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/'; // Directory to save the uploaded image
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true); // Create directory if it doesn't exist
            }
    
            $fileName = basename($_FILES['image']['name']);
            $filePath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $filePath)) {
                // File uploaded successfully
                $arr['image'] = $filePath; // Save the image path for the database
            } else {
                echo json_encode([
                    'success' => false,
                    'error' => 'Failed to upload image.'
                ]);
                exit;
            }
        } else {
            echo json_encode([
                'success' => false,
                'error' => 'No image uploaded or upload error.'
            ]);
            exit;
        }

        $errorMessages = [];
       
        if(empty($arr['name'])){
            $errorMessages[] = "please put a product name";   
        }

        if(empty($arr['price'] || !is_numeric($arr['price']))){  
            $errorMessages[] = "invalid price";  
        }
        if(empty($arr['stock'] || !is_numeric($arr['stock']))){
            $errorMessages[] = "invalid stock";  
        }

        if(empty($arr['description'])){           
            $errorMessages[] = "please input an description";            
        }

        if(empty($arr['category_id'])){
            $errorMessages[] = "please input a category";           
        }
        
        if(empty($arr['status'])){           
            $errorMessages[] = "please input a status";            
        }
    
        if (!empty($errorMessages)) {
            echo json_encode([
                'success' => false,
                'error' => implode("<br>", $errorMessages)
            ]);
            exit; 
        }

        $query = "INSERT INTO products (name, price, stock, image, description, category_id, status) VALUES (:name, :price, :stock, :image, :description,:category_id, :status)";
       
        $result = $DB->write($query, $arr);
        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Product added successfully!'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'error' => 'Failed to add product. Please try again.'
            ]);
        }
        exit;

    }
    public function edit($DATA){
        $DB = new Dbh;
    
        $arr = [
            'id' =>$_POST['product_id'],
            'name' => $_POST['product_name'],
            'price' => $_POST['price'],
            'stock' => $_POST['stock'],
            'description' => $_POST['description'],
            'category_id' => $_POST['category_id'],
            'status' => $_POST['status'], 
            'image' => isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK
        ];
         // Handle the uploaded image
         if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/'; // Directory to save the uploaded image
            // if (!is_dir($uploadDir)) {
            //     mkdir($uploadDir, 0777, true); // Create directory if it doesn't exist
            // }
    
            $fileName = basename($_FILES['image']['name']);
            $filePath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $filePath)) {
                // File uploaded successfully
                $arr['image'] = $filePath; // Save the image path for the database
            } else {
                echo json_encode([
                    'success' => false,
                    'error' => 'Failed to upload image.'
                ]);
                exit;
            }
        }
        $query = "UPDATE products SET name=:name, price =:price, stock=:stock, image=:image, description=:description, category_id=:category_id, status=:status WHERE id=:id";
       try{
        $result = $DB->write($query, $arr);
   
        if ($result) {
          
            echo json_encode([
                'success' => true,
                'message' => 'Product edited successfully!'
            ]);
        } else {
           
            echo json_encode([
               
                'success' => false,
                'error' => 'Failed to edit product. Please try again.'
            ]);
        }
    }catch(PDOException $e){
        error_log("update error". $e->getMessage());

        }
        exit;

    }

    public function delete(){
        $DB = new dbh;
       
  
        $arr =['id'=>$_POST['product_id']];
      
        $query = "DELETE FROM products where id=:id";
        try{
            $result = $DB->write($query, $arr);

            if ($result) {
            
                echo json_encode([
                    'success' => true,
                    'message' => 'Product deleted successfully!'
                ]);
            } else {
            
                echo json_encode([
                
                    'success' => false,
                    'error' => 'Failed to delete product. Please try again.'
                ]);
            }
        }catch(PDOException $e){
            error_log($e->getMessage());

        }
        exit;     

    }

    public function get_all(){

        $DB = new Dbh;
     
        $query = "SELECT
                    p.id,   
                    p.name, 
                    p.price, 
                    p.stock, 
                    p.image, 
                    p.description, 
                    categories.name as category_name,
                    p.status,
                    p.date_added
                    FROM products p
                    JOIN categories ON p.category_id = categories.id ORDER BY p.id";
        $result = $DB->read($query);
    
        return $result;
    }

    public function make_table($products){
        $result = "";

        if(is_array($products)){
            foreach($products as $product){

                $info = array();
                $info['id'] = $product->id;
                $info['name'] = $product->name;
                $info['price'] = $product->price;
                $info['stock'] = $product->stock;
                $info['description'] = $product->description;
                $info['category_name'] = $product->category_name;
                $info['status'] = $product->status;
                $info['image'] = $product->image;

          
                //replace double quote with single quote so it can be parsed as json
                $info = str_replace('"', "'", json_encode($info));
              
                $result .= "<tr>";
                $result .= "<td>{$product->id}</td>";
                $result .= "<td>{$product->name}</td>";
                $result .= "<td>{$product->price}</td>";
                $result .= "<td>{$product->stock}</td>";
                $result .= "<td>{$product->description}</td>";
                $result .= "<td>{$product->category_name}</td>";
                $result .= "<td>{$product->status}</td>";
                $result .= "<td><a href='#' info=\"$info\" id=\"edit_product\" onclick=\"show_edit_product(event)\">Edit</a></td>";
                $result .= "</tr>";
            }
        }
      
        return $result;
        
    }

    public function get_categories(){

        $DB = new Dbh;
        $query = "SELECT * FROM categories ORDER BY id ASC";
        $result = $DB->read($query);
        return $result;
        
    }

    public function get_status($products, $status){
        $DB = new Dbh;
        $result = $DB->read("SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS
               WHERE TABLE_NAME  = '$products' AND COLUMN_NAME = '$status'");
        
        return $result;    
       
    }

    public function find($id){
        if(empty($id)){
            return false;
        }else{
            $DB = new Dbh;
            $query = "SELECT * FROM products WHERE id=:id LIMIT 1";
            $result = $DB->read($query, [':id' => $id]);
            if (is_array($result) && count($result) > 0) {
                $data = $result[0];
                $product = new Product();
                $product->setId($data->id);
                $product->setPrice($data->price);
                $product->setName($data->name);
                $product->setStock($data->stock);
                $product->setImage($data->image);
                error_log("Raw product data: " . print_r($result, true));

                return $product;
                
            }

            return false;
            
        }

    }

    public function hasStock($quantity){
        if(empty($this->id)){
            return false;
        }else{
            $DB = new Dbh;
            $query = "SELECT stock FROM products WHERE id=:id LIMIT 1";
            $result = $DB->read($query, [':id' => $this->id]);
            
            if (!empty($result) && isset($result[0]->stock)) {
                // return true if stock is greater than or equal to the requested quantity
                return ($result[0]->stock >= $quantity);
            }
        }
        return false;
    }

    

}
