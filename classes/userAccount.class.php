<?php
session_start();
require_once 'dbh.class.php';
class UserAccount extends Dbh{
    public function userOrders(){
        //query to create the orders table for the user account page, only select orders from 6 months ago
        $query = "SELECT c.item_id, c.product_name, c.product_price, c.quantity, o.order_status, o.order_date FROM cart_items c JOIN orders o ON c.order_id = o.id WHERE c.user_id=:user_id AND o.order_date > curdate() - interval (dayofmonth(curdate()) - 1) day - interval 6 month ORDER BY o.order_date DESC";

        $result = $this->read($query, [':user_id' => $_SESSION['user_id']]);
        echo json_encode($result);
        exit;
    }

    public function deleteCartItem(){
        $query = "DELETE FROM cart_items WHERE item_id=:item_id";
        $isDeleted =  $this->write($query, [':item_id' => $_GET['item_id']]);
        if($isDeleted){
            $query = "UPDATE products   "
            $displayMessage=['delete'=>1];
        }else{
            $displayMessage=['delete'=>0];
        }
        echo json_encode($displayMessage);
        exit;
    }

    public function updateFirstName(){
        $arr=[
            ':firstName'=>$_GET['firstName'],
            ':user_id'=>$_SESSION['user_id']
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

    public function updateLastName(){
        $arr=[
            ':lastName'=>$_GET['lastName'],
            ':user_id'=>$_SESSION['user_id']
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
        $userAccount->updateFirstName();
    }

    if ($action === 'updateLastName') {
        $userAccount->updateLastName(); 
    }

    if ($action === 'updateEmail') {
        $userAccount->updateEmail();
    }
   
}
