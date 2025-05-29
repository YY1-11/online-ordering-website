<?php
require_once 'layouts/header.php';
require_once 'classes/cart.class.php';
require_once 'classes/product.class.php';
require_once 'classes/product.class.php';
require_once 'classes/sessionStorage.class.php';
require_once 'classes/dbh.class.php';

//this class connects cart.php and cart.class.php
class CartContr{

   protected $storage;
   protected $product;
   protected $cart;

   public function __construct(){
      //composition, this class has an instance of product, session storage and cart class
      //use methods from these classes
      $this->storage = new sessionStorage('cart');
      $this->product = new Product();
      $this->cart = new Cart($this->storage, $this->product);
   }

   public function request(){
      //check the post method 
      if(isset($_POST['addCartBtn'])){
         $this->addCart();
      }
      if(isset($_POST['edit_quantity'])){
         $this->editQuantity();
      }
      if(isset($_POST['remove_product'])){
         $this->remove();
      }
   }
   
   //method to add product to shopping cart
   public function addCart(){
      $id = $_POST['product_id'];
      $quantity = $_POST['product_quantity'];
      $product = $this->product->find($id); //find the product based on id

      if(!$product){
         echo 'product not found';
         exit();
      }

      try{ 
          //call the add method to add product to cart
         $this->cart->add($product, $quantity);
         
      }catch(Exception $e){
         echo 'error adding product' . $e->getMessage();
         exit();
               
      }

   }

   //method to edit the qauntity of the products in the cart
   public function editQuantity(){
      $id = $_POST['product_id'];
      $quantity = $_POST['product_quantity'];
      $product = $this->product->find($id);

      if(!$product){
         echo 'product not found';
         exit();
      }
   
      try{ 
         $this->cart->update($product, $quantity);
         
      }catch(Exception $e){
         echo 'error updating product' . $e->getMessage();
         exit();
               
      }
   }

   //method to remove the product from cart
   public function remove(){  
      $id = $_POST['product_id'];
      $product = $this->product->find($id);

      if(!$product){
         echo 'product not found';
         exit();
      }
   
      try{ 
         $this->cart->remove($product);
         
      }catch(Exception $e){
         echo 'error removing product' . $e->getMessage();
         exit();
               
      }
   }
    

   public function getAll(){
      //retrieve all items in cart
      return $this->cart->all();
   }

   public function getCount(){
      // retrieve how many items in cart
      return $this->cart->itemCount();
   }

   public function getTotal(){
      //calculate total cost
      return $this->cart->total();
   }
}








