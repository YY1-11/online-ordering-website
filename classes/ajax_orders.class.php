<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'admin.class.php';


//inherit admin class and uses polymorphism 
class Ajax_orders extends Admin{

    protected function tableName(){
        //methods are performed based on the orders table so overides the tablename function in the admin abstract class therefore using polymorphism
        return 'orders';
    }

    //this is to display all orders in the orders page
    public function getAllOrders() {
        //get all rows 
        $orders = $this->get_rows();
        if (!empty($orders)) {
            $orderlist = $orders;
        } else {
            $orderlist = [];
        }
        //count how many orders there are
        $total = $this->get_count();
        $orderArr = ['count' => $total, 'orders' => $orderlist];
        echo json_encode($orderArr);
        exit();
    }

    //this method is for the dashboard to return the recent orders table
    public function recentOrders(){
        $query = "SELECT c.product_id, c.product_name, o.order_date, o.order_status, o.payment, o.id
                    FROM orders o
                    JOIN cart_items c ON o.id = c.order_id
                    ORDER BY o.order_date DESC
                    LIMIT 10";

        $orders = $this->read($query);

        if (!empty($orders)) {
            $orderlist = $orders;
        } else {
            $orderlist = [];
        }
        $total = $this->get_count();
        $orderArr = ['count' => $total, 'orders' => $orderlist];
        echo json_encode($orderArr);
        exit();
    }

    //return information for a single order when the admin clicks on details
    public function singleOrder(){
        $orderId = (!empty($_GET['order_id'])) ? $_GET['order_id'] : '';
        if (!empty($orderId)) {
            $order = $this->get_one_row($orderId);
            return $order;

        }

    }

    //get the user information of the order
    public function userinfo(){
        $orderId = (!empty($_GET['order_id'])) ? $_GET['order_id'] : '';
        $query = "SELECT o.user_id, u.firstName, u.lastName, u.email 
                        FROM orders o 
                        JOIN users u
                        ON o.user_id=u.id 
                        WHERE o.id = :order_id ";
        $result = $this->read($query, [':order_id' => $orderId]);
        return $result;

    }

    //get the products that the user ordered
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

    //create a dropdown menu so the admin can change shipping status
    public function get_shipping_status(){
        return $this->dropdown('orders', 'order_status');

    }
    
    //create a dropdown menu so the admin can change payment status
    public function get_payment_status(){
        return $this->dropdown('orders', 'payment');

    }

    //when payment or order status is edited uodate it when admin clicks save
    public function edit(){
        $orderId = (!empty($_GET['order_id'])) ? $_GET['order_id'] : '';
        $arr = [
            'payment' => $_POST['payment'],
            'order_status' => $_POST['shipping']

        ];
        if ($orderId) {
            $this->update($arr, $orderId);

        } else {
            return;
        }
    }

    //this is for admin to delete an order
    public function deleteOrder(){
        $orderId = (!empty($_GET['order_id'])) ? $_GET['order_id'] : '';

        //get the status from the order
        $queryStat = "SELECT order_status FROM orders WHERE id=:order_id";
        $statusResult = $this->read($queryStat, [':order_id'=>$orderId]);
    
        $status = $statusResult[0]->order_status;
    
        if ($status === 'processing') {
                //select quantity and product id of that cart item
                $query1 = "SELECT quantity, product_id FROM cart_items WHERE order_id=:order_id";
                $items = $this->read($query1,[':order_id'=>$orderId]);
            
    
            //if first query executed then do this
            if (!empty($items)) {
                $productQty =[];
                //count qty from all cart items with same order id
                foreach ($items as $item) {
                    $qty = $item->quantity;
                    $pro_id = $item->product_id;
                    
                    if(isset($productQty[$pro_id])){
                        $productQty[$pro_id] += $qty;
        
                    }else{
                        $productQty[$pro_id] = $qty;
                    }
                }
                
                //for all the items in the cart add back the quantity ordered to the stock 
                foreach($productQty as $productId=>$totalQty){
                    $query2 = "UPDATE products SET stock = stock + :quantity WHERE id=:product_id";
                    $result2 = $this->write($query2, [':quantity' => $totalQty, ':product_id' => $productId]);
                }
                
                
            }
    
            //if query2 exceuted then delete order row
            if (!empty($result2)) {
                $this->deleteRow($orderId);
    
            }
        }
        
        else{
            //if status is not processing then just delete the order
            $this->deleteRow($orderId);
            
        }


    }

    //search function
    public function searchOrder($searchText){
        //fields that are searchable 
        $fields = ['id', 'order_cost', 'order_date', 'order_status', 'payment'];
        //call search function in admin.class.php
        $result = $this->search($searchText, $fields);
        echo json_encode($result);
        exit();
    }


}

//instantiate class and use it according to the ajax call

$ajaxOrder = new Ajax_orders;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    $action = $_GET['action'];

    if ($action === 'getAllOrders') {
        $ajaxOrder->getAllOrders();
    }

    if ($action === 'getRecentOrders') {
        $ajaxOrder->recentOrders();
    }

    if ($action === 'searchOrder') {
        $querySearch = (!empty($_GET['searchQuery'])) ? trim($_GET['searchQuery']) : '';
        $ajaxOrder->searchOrder($querySearch);

    }

}

