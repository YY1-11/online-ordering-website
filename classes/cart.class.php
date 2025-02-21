<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('error_log', __DIR__ . '/php-error.log');

require_once 'product.class.php';

//uses composition as the cart has products
class Cart {

    protected $storage;
    protected $product;

    public function __construct(StorageInterface $storage, Product $product){
        $this->storage = $storage;
        $this->product = $product;
    }

    public function add(Product $product, $quantity){

        if($this->has($product)){
            $quantity = $this->get($product)['quantity'] + $quantity;
        }

        $this->update($product, $quantity);
    }

    public function update(Product $product, $quantity){

       $foundProduct = $this->product->find($product->getId());

       //if user adds more than the stock availble
        if(!$foundProduct->hasStock($quantity)){
            throw new Exception('you have added the maximum amount') ;
        }

        if($quantity == 0){
            $this->remove($product);
            return;
        }

        //store the information of the product
        $this->storage->set($product->getId(), 
        ['product_id' =>(int)$product->getId(), 
        'quantity' =>(int) $quantity, 
        'name' => (string) $product->getName(),
        'price' => (float) $product->getPrice(), 
        'image' => $product->getImage()]);

    }

    public function remove(Product $product){
        $this->storage->unset($product->getId());
    }

    public function has(Product $product){
        return $this->storage->exists($product->getId());
    }

    public function get(Product $product){
        return $this->storage->get($product->getId());
    }

    public function clear(){
        $this->storage->clear();
    }

    public function all(){
        $ids = [];
        $items = [];

        //loop through all stored products
        foreach($this->storage->all() as $product){
            $ids[] = $product['product_id'];
        }

        foreach($ids as $id){
            $product = $this->product->find($id); //find the products using the id
            if($product){
                // retrieve the stored quantity name and price for the product
                $stored = $this->get($product);
                $quantity = isset($stored['quantity']) ? $stored['quantity'] : 0;
                $name = isset($stored['name']) ? $stored['name'] : '';
                $price = isset($stored['price']) ? $stored['price'] : 0;

                //set the name price and quantity 
                $product->setName($name);
                $product->setPrice($price);
                $product->setQuantity($quantity);
                $items[] = $product; 
            }
        }

        return $items; //return the items array
    }

    public function itemCount(){
        return count($this->storage);
    }

    public function total(){
        $total = 0;

        foreach($this->all() as $item){
            //check if there's stock for this item
            if(!$item->hasStock($item->getQuantity())){
                continue; //if there's no stock for this item then dont add this one 
            }
            //calculate the total price for all products in cart
            $total = $total + $item->getPrice() * $item->getQuantity();
        }
        return $total;
    }

    

}