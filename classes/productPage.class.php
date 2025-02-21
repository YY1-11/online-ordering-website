<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'dbh.class.php';
class Category {
    private $id;

    public function __construct($id){
        $this->id = $id;
    }

    public function get_id(){
        return $this->id;
    }
}

//used composition where product has to have a category id
class ProductPage extends Dbh{
    protected $category;
    
    public function __construct(){
        if(isset($_GET['category'])){
             $this->category = new Category(intval($_GET['category']));
            
        }
    }

    public function displayPro(){
        $query = "SELECT * FROM products WHERE category_id = :category_id";
        $products = $this->read($query, [':category_id' => $this->category->get_id()]);
        return $products;
    }

    public function displayInfo(){
        switch($this->category->get_id()){
            case 1:
                $background = "admin/img/line/lineseiki.png";
                $title = "Line Seiki";
                $description = "A well-known Japanese manufacturer which has grown to become a global leader in industrial, professional
                and even personal counters, serving the needs of markets all over the world.
            We are glad to be their only authorized dealer in the area of Hong Kong & China.";
                break;

            case 2:
                $background ="admin/img/markal/markal.png";
                $title = "Markal";
                $description = "Markal is the global leader in high-performance, hand-held industrial marking products, 
                they produce and sell high-performance industrial markers for the all industries.";
                break;

            case 3:
                $background = "admin/img/tempil/tempil.png";
                $title = "Tempil";
                $description = "Tempil is the market leader of the art temperature indicator technology. They have developed a
                wide range of temperature measurement products to meet the needs of applications requiring 
                accurate temperature measurement and temperature control.";
                break;
        }
                
        return [$background, $title, $description];
          
            
    }

    public function get_one_product(){
        $proId = (!empty($_GET['id'])) ? $_GET['id'] : '';
            $query="SELECT * FROM products WHERE id=:id LIMIT 1";
            $product = $this->read($query, [':id' => $proId]);
            if(!empty($product)){
                return $product[0];
            }else{
               echo 'no products found';
            }
    }

    
    
}