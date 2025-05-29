<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('error_log', __DIR__ . '/php-error.log');


require_once 'dbh.class.php';

class Product extends Dbh{
    private $id;
    private $quantity;
    private $name;
    private $price;
    private $stock;
    private $image;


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

    // public function getStock(){
    //     return $this->stock;
    // }

    public function setStock($stock){
        $this->stock = (int)$stock;
    }

    public function getImage(){
        return $this->image;
    }

    public function setImage($image){
        $this->image = $image;
    }

    //method to get all information about one product based on the product id
    public function find($id){
        if(empty($id)){
            return false;
        }else{
            $query = "SELECT * FROM products WHERE id=:id LIMIT 1";
            $result = $this->read($query, [':id' => $id]);
            if (is_array($result) && count($result) > 0) {
                $data = $result[0];
                $product = new Product();
                $product->setId($data->id);
                $product->setPrice($data->price);
                $product->setName($data->name);
                $product->setStock($data->stock);
                $product->setImage($data->image);

                return $product;
                
            }

            return false;
            
        }

    }

    //method to see if the product has stock
    public function hasStock($quantity){
        if(empty($this->id)){
            return false;
        }else{
            $query = "SELECT stock FROM products WHERE id=:id LIMIT 1";
            $result = $this->read($query, [':id' => $this->id]);
            
            if (!empty($result) && isset($result[0]->stock)) {
                // return true if stock is greater than or equal to the requested quantity
                return ($result[0]->stock >= $quantity);
            }
        }
        return false;
    }
    

    

}
