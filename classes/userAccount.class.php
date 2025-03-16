<?php
session_start();

require_once 'dbh.class.php';
//class for the user account page
class UserAccount extends Dbh{
    public function userOrders(){
        //query to create the orders table for the user account page, only select orders from 6 months ago
        $query = "SELECT c.item_id, c.product_name, c.product_price, c.quantity, o.order_status, o.order_date FROM cart_items c JOIN orders o ON c.order_id = o.id WHERE c.user_id=:user_id AND o.order_date > curdate() - interval (dayofmonth(curdate()) - 1) day - interval 6 month ORDER BY o.order_date DESC";

        $result = $this->read($query, [':user_id' => $_SESSION['user_id']]);
        echo json_encode($result);
        exit;
    }

    //method when user clicks cancel order 
    public function deleteCartItem(){
        $item_id = [':item_id' => $_GET['item_id']];
        
        //select quantity and product id of that cart item
        $query1 = "SELECT quantity, product_id, order_id FROM cart_items WHERE item_id=:item_id";
        $item = $this->read($query1, $item_id);
        
        //if first query executed then do this
        if(!empty($item)){
            //get the first row only
            $qty = $item[0]->quantity;
            $pro_id = $item[0]->product_id;
            $order_id = $item[0]->order_id;

            //because before when user ordered this product the stock for the product goes down by the qty of that product the user ordered now when user cancels the stock should go back up
            $query2 = "UPDATE products SET stock = stock + :quantity WHERE id=:product_id";
            $result2 = $this->write($query2, [':quantity'=> $qty, ':product_id' => $pro_id]);
        }

        //if second query executed then do this
        if(!empty($result2)){
            //afterwards delete it from cart items 
            $query3 = "DELETE FROM cart_items WHERE item_id=:item_id";
            $isDeleted = $this->write($query3, $item_id);
            
        }

        if($isDeleted){
            //if the product is cancelled check if this is the last cart item in the order id 
            $query4 = "SELECT COUNT(*) AS items FROM cart_items WHERE order_id=:order_id";
            $items = $this->read($query4, [':order_id'=> $order_id]);

            //if there are no more cart items in the order id then delete the order id 
            if($items[0]->items == 0){
                $query5 = "DELETE FROM orders WHERE id=:order_id";
                $this->write($query5,[':order_id'=> $order_id]);
            }
            $displayMessage=['delete'=>1];
        }else{
            $displayMessage=['delete'=>0];
        }

       
        //return success or error message
        echo json_encode($displayMessage);
        exit;
    }

    //check if email is valid for when user edit their email
    public function is_email_invalid(){
        //if email is empty
        if(empty($_GET['email'])){
            $messageEmail=['messageEmail'=>1];
            //error message 
            echo json_encode($messageEmail);
            exit;
        }

        //if not valid email
        if(!filter_var($_GET['email'], FILTER_VALIDATE_EMAIL)){
            $messageEmail=['messageEmail'=>1];
            echo json_encode($messageEmail);
            exit;
        }
        else{
            //if pass validation then update 
           $this->updateEmail();
        }
    
    
    }

    //update first name 
    public function validFName(){
        //if empty then ouput error message 
        if(empty($_GET['firstName'])){
            $messageFName=['messageFName'=>1];
            echo json_encode($messageFName);
            exit;
        }
        //if not only letters and space thne output error message
        if(!preg_match("/^[a-zA-Z][a-zA-Z ]*$/", $_GET['firstName'])){
            $messageFName=['messageFName'=>1];
            echo json_encode($messageFName);
            exit;
        }else{
            //if pass validation update 
            $this->updateFirstName();
        }
    }

    public function validLName(){
        //if empty then ouput error message 
        if(empty($_GET['lastName'])){
            $messageLName=['messageLName'=>1];
            echo json_encode($messageLName);            
            exit;
        }
        
        //if not only letters and space thne output error message

        if(!preg_match("/^[a-zA-Z][a-zA-Z ]*$/", $_GET['lastName'])){
            $messageLName=['messageLName'=>1];
            echo json_encode($messageLName);            
            exit;
        }else{
             //if pass validation update 
            $this->updateLastName();
        }
 
    }

    //method for updating first name 
    public function updateFirstName(){
        $arr=[
            ':firstName'=>$_GET['firstName'], //get first name 
            ':user_id'=>$_SESSION['user_id'] //get user id from session
        ];
        $query = "UPDATE users SET firstName=:firstName WHERE id=:user_id";
        $result = $this->write($query, $arr);
        if($result){
            $displayMessage=['update'=>1];
        }else{
            $displayMessage=['update'=>0];
        }
        echo json_encode($displayMessage);
        exit;   
    }
    
    //method for updating last name 
    public function updateLastName(){
        $arr=[
            ':lastName'=>$_GET['lastName'], //get last name 
            ':user_id'=>$_SESSION['user_id'] //get user id 
        ];
        $query = "UPDATE users SET lastName=:lastName WHERE id=:user_id";
        $result = $this->write($query, $arr);
        if($result){
            $displayMessage=['update'=>1];
        }else{
            $displayMessage=['update'=>0];
        }
        echo json_encode($displayMessage);
        exit;
    }

    //method for updating email
    public function updateEmail(){
        $arr=[
            ':email'=>$_GET['email'], 
            ':user_id'=>$_SESSION['user_id']
        ];
        $query = "UPDATE users SET email=:email WHERE id=:user_id";
        $result = $this->write($query, $arr);
        if($result){
            $displayMessage=['update'=>1];
        }else{
            $displayMessage=['update'=>0];
        }
        echo json_encode($displayMessage);
        exit;
    }
}
//instantiate class and use methods based on ajax call
$userAccount = new UserAccount;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    $action = $_GET['action']; 

    if ($action === 'getUserOrders') {
        $userAccount->userOrders();
    }

    if ($action === 'deleteOrder') {
        $userAccount->deleteCartItem();
    }

    if ($action === 'updateFirstName') {
        $userAccount->validFName();
    }

    if ($action === 'updateLastName') {
        $userAccount->validLName(); 
    }

    if ($action === 'updateEmail') {
        $userAccount->is_email_invalid();
    }
   
}
