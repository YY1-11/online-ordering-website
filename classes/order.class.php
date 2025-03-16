<?php
require_once 'cartContr.class.php';
require_once 'product.class.php';

//class for when user clicks place order in the checkout.php page 
class Order extends Dbh{

    protected $cartContr;
    private $error;
    
    //uses CartContr by composition, can't checkout without cart items
    public function __construct(CartContr $cartContr){
        $this->cartContr = $cartContr;
        $this->error = [];
    }


    public function createOrder(){
        //get the information from the form in checkout.php and insert it into the orders table
        $arr = [
            //use the user id stored in the session
            'user_id' => $_SESSION['user_id'],
            //call get total from cartContr to get the total price of order
            'order_cost' => $this->cartContr->getTotal(), 
            'user_phone' => $_POST['phone'],
            'company_name' => $_POST['company'],
            'user_country' => $_POST['country'],
            'user_city' => $_POST['city'],
            'user_address1' => $_POST['address1'],
            'user_address2' => $_POST['address2'],
        ];

        $query = "INSERT INTO orders (user_id, order_cost, user_phone, company_name, user_country, user_city, user_address1, user_address2) VALUES (:user_id, :order_cost, :user_phone, :company_name, :user_country, :user_city, :user_address1, :user_address2)";
       
        //insert query into orders table and return the lastInsertedId to use for cart items table 
        return $this->write($query, $arr, true);
     
   
    }

    
    public function handleStock($quantity, $productId){
        //delete the amount of stock from each product based on how many of that product the user ordered
        $query = "UPDATE products SET stock = stock - :quantity WHERE id = :productId";
        $arr = [
            ':quantity' => $quantity,
            ':productId' => $productId
        ];
        return $this->write($query, $arr);
    }

    //method for inserting ordered products into cart items table 
    public function cartItems(){
        //use the validateCheckout method to validate inputs at the checkout
        $validate = $this->validateCheckout();
        if(!$validate){
            //return false if there are errors
            return false;
        }

        //get all the products in the cart 
        $cartItems = $this->cartContr->getAll();
        //get the lastInsertedId from orders table 
        $orderId = $this->createOrder();

        //if theres no order id then it means the order hasnt been placed into orders table
        if(!$orderId){
            echo 'Error placing order.';
            exit();
        }

        //place each cart item into the cart_items table in the database
        foreach($cartItems as $item){
            $arr = [
                'order_id' => $orderId,
                'product_id' => $item->getId(),
                'quantity' => $item->getQuantity(),
                'product_name' => $item->getName(),
                'user_id' => $_SESSION['user_id'],
                'product_price' => $item->getPrice(),
            ];

            try{
                $query = "INSERT INTO cart_items (order_id, product_id, quantity,product_name,user_id, product_price) VALUES (:order_id, :product_id, :quantity, :product_name, :user_id, :product_price)";
        

                $result = $this->write($query, $arr);

                //if products are added into cart items table then call the handlestock method which decreases the stock count by the quantity that was ordered
                if($result){
                    $this->handleStock($item->getQuantity(), $item->getId());
                }else{
                    return false;
                }

               
            }catch(PDOException $e){
                echo "error cart items" . $e->getMessage();
            }

        }
        //store the order id in session for creating invoice
        $_SESSION['order_id'] = $orderId;

        //clear the shopping cart
        unset($_SESSION['cart']);

        return true;
        
    }

    private function validateCheckout(){
        //checkout form validations
        if(empty($_POST['phone'])){
            $this->error['phone'] = "Phone number is required";
            //rejex allows optional + or () for international phone numbers and - or . or a space as seperators and last part can be 4-6 characters long
        }elseif(!preg_match("/^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/", $_POST['phone'])){
            $this->error['phone'] = "Invalid phone number";
        }

        if(empty($_POST['country'])){
            $this->error['country'] = "Country is required";
            //rejex only allows characters and space
        }elseif(!preg_match("/^[a-zA-Z][a-zA-Z ]*$/", $_POST['country'])){
            $this->error['country'] = "Invalid country";
        }

        if(empty($_POST['city'])){
            $this->error['city'] = "City is required";
            //rejex only allows characters and space
        }elseif(!preg_match("/^[a-zA-Z][a-zA-Z ]*$/", $_POST['city'])){
            $this->error['city'] = "Invalid city";
        }

        if(empty($_POST['address1'])){
            $this->error['address1'] = "Address is required";
            //rejex allows characters, numbers, ', -, ., space, and comma
        }elseif(!preg_match("/^[A-Za-z0-9'\.\-\s\,]+$/", $_POST['address1'])){
            $this->error['address1'] = "Invalid address";
        }

        if(!empty($_POST['address2'])){
            if(!preg_match("/^[A-Za-z0-9'\.\-\s\, ]+$/", $_POST['address2'])) {
                $this->error['address2'] = "Invalid address";
            }
        }

        //returns true if error array is empty
        return empty($this->error);
    }

    //return the error array
    public function getErrors(){
        return $this->error;
    }

    //method for getting the order information to create an invoice
    public function invoiceOrder(){
        $arr=[
            ':id'=>$_SESSION['order_id'],
            ':user_id'=>$_SESSION['user_id']
        ];

        //get all details needed for orders from the order id and user id in session
        $query = "SELECT o.id, 
                    o.order_cost, 
                    o.order_date, 
                    o.user_phone, 
                    o.user_country, 
                    o.user_city, 
                    o.user_address1, 
                    o.user_address2, 
                    o.company_name,
                    u.firstName,
                    u.lastName
                    FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id=:id AND o.user_id=:user_id";
        return $this->read($query, $arr);
 
    }

    //method for getting the cart items to creat invoice
    public function invoiceCart(){
        $arr=[
            ':id'=>$_SESSION['order_id'],
            ':user_id'=>$_SESSION['user_id']
        ];

        //get all from cart items where id is the order id in session and user id is the one stored in the session
        $query = "SELECT * FROM cart_items WHERE order_id=:id AND user_id=:user_id";
        return $this->read($query, $arr);

    }


   
}
