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

class ProductPage extends Dbh{
    protected $category;
    
    public function __construct(){
        if(isset($_GET['category'])){
            //used composition where product has to have a category id
            $this->category = new Category(intval($_GET['category']));
            
        }
    }

    public function displayPro(){
        //display all products where status is active and stock more than 0 from each catgeory
        $query = "SELECT * FROM products WHERE category_id = :category_id AND status = :status AND stock > 0";
        $products = $this->read($query, [':category_id' => $this->category->get_id(), ':status' => 'active']);
        return $products;
    }

    //method to display banner and product infromation on the top of each product page
    public function displayInfo(){
        //get the category id and display information based on category id 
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
                they produce and sell high-performance industrial markers for all the industries.";
                break;

            case 3:
                $background = "admin/img/tempil/tempil.png";
                $title = "Tempil";
                $description = "Tempil is the market leader of the art temperature indicator technology. They have developed a
                wide range of temperature measurement products to meet the needs of applications requiring 
                accurate temperature measurement and temperature control.";
                break;

            
        }
        //return the information as a list           
        return [$background, $title, $description];
          
            
    }

    //return all information about one product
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