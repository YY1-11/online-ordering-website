<?php

require_once 'admin.class.php';


//inherit admin class and uses polymorphism 
class Ajax_orders extends Admin {

    protected function tableName() {
        return 'orders';
    }

    public function getAllOrders(){
        
            $orders = $this->get_rows();
                if(!empty($orders)){
                    $orderlist=$orders;
                }else{
                    $orderlist=[];
                }
            $total = $this->get_count();
            $orderArr=['count'=>$total,'orders'=>$orderlist];
            echo json_encode($orderArr);
            exit();
    }

    public function recentOrders(){
        $query = "SELECT c.product_id, c.product_name, o.order_date, o.order_status, o.payment, o.id
                    FROM orders o
                    JOIN cart_items c ON o.id = c.order_id
                    ORDER BY o.order_date DESC
                    LIMIT 10" ;

        $orders = $this->read($query);
        
                if(!empty($orders)){
                    $orderlist=$orders;
                }else{
                    $orderlist=[];
                }
            $total = $this->get_count();
            $orderArr=['count'=>$total,'orders'=>$orderlist];
            echo json_encode($orderArr);
            exit();
    }

 
    public function singleOrder(){
        $orderId = (!empty($_GET['order_id'])) ? $_GET['order_id'] : '';
        if(!empty($orderId)){
            $order = $this->get_one_row('id', $orderId);
            return $order;

        }

    }

    public function userinfo(){
        $orderId = (!empty($_GET['order_id'])) ? $_GET['order_id'] : '';
            $query = "SELECT o.user_id, u.firstName, u.lastName, u.email 
                        FROM orders o 
                        JOIN users u
                        ON o.user_id=u.id 
                        WHERE o.id = :order_id ";   
            $result = $this->read($query,[':order_id' => $orderId]);   
            return $result;     
        
    }

    public function cartItems(){
        $orderId = (!empty($_GET['order_id'])) ? $_GET['order_id'] : '';
        $query = "SELECT o.id, c.product_id, c.quantity, c.product_name, c.product_price 
                    FROM orders o 
                    JOIN cart_items c 
                    ON o.id=c.order_id 
                    WHERE o.id = :order_id";
        $result = $this->read($query, [':order_id' => $orderId]);
        return $result;
    }

    private function dropdown($orders, $status){
        $result = $this->read("SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS
               WHERE TABLE_NAME  = '$orders' AND COLUMN_NAME = '$status'");
               $row = $result[0];
               $enumString = $row->COLUMN_TYPE;
       
               $enumList = explode(",", str_replace("'", "", substr($enumString, 5, -1)));
           
               $option_array = [];
               foreach($enumList as $value)
               $option_array[] = [
                       'name'=>$value
                    ];
        
        return $option_array;    
            
    }
 
    public function get_shipping_status(){   
        return $this->dropdown('orders', 'order_status');
        
    }

    public function get_payment_status(){
        return $this->dropdown('orders', 'payment');
       
    }
      

    public function edit(){
        $orderId = (!empty($_GET['order_id'])) ? $_GET['order_id'] : '';
        $arr = [
            'payment' => $_POST['payment'],
            'order_status' => $_POST['shipping']
            
        ];
        if($orderId){
            $this->update($arr, $orderId);
               
        }else{
            return;
        }
    }

    public function deleteOrder(){
        $orderId = (!empty($_GET['order_id'])) ? $_GET['order_id'] : '';
        if(!empty($orderId)){
            $this->deleteRow($orderId);
        }
        
    }

    //search function
    public function searchOrder($searchText){
        //fields that are searchable 
        $fields = ['id', 'order_cost', 'order_date', 'order_status', 'payment'];
        $arr = [];
        foreach($fields as $field){
            $arr[] = "{$field} LIKE :search";
        }
        $whereInputs = implode(" OR ", $arr);

        $query = "SELECT * FROM orders WHERE {$whereInputs} ORDER BY id DESC";
        $result = $this->read($query, [':search' =>"{$searchText}%"]);
        echo json_encode($result);
        exit();
    }
    

}

$ajaxOrder = new Ajax_orders;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    $action = $_GET['action']; 

    if ($action === 'getAllOrders') {
        $ajaxOrder->getAllOrders();
    }

    if($action === 'getRecentOrders'){
        $ajaxOrder->recentOrders();
    }

    if($action === 'searchOrder'){
        $querySearch=(!empty($_GET['searchQuery']))? trim($_GET['searchQuery']):'';
        $ajaxOrder->searchOrder($querySearch);
     
    }

}

