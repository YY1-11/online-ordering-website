<?php
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', dirname(__FILE__) . '/error_log.txt');
error_reporting(E_ALL);

// require_once '../includes/config.php';
require_once 'controller.class.php';
require_once 'product.class.php';
require_once 'dbh.class.php';

class Ajax_product extends Dbh{

    
    public function index(){
        try {
          
            $data = file_get_contents("php://input");
            $data = json_decode($data, true);
             // Check if data_type exists
             if (isset($_POST['data_type']) && $_POST['data_type'] === 'get_products') {
                
                $product = new Product();
               
                $products = $product->get_all();
                $arr['data'] = $product->make_table($products);
                header('Content-Type: application/json');
                echo json_encode($arr);
                exit;
            }
            
            if (isset($_POST['data_type']) && $_POST['data_type'] === 'category') {
               
                $product = new Product();
                $categories = $product->get_categories();
                $arr = array();
                foreach($categories as $category){
                    $arr[] = array(
                        'id' => $category->id,
                        'name' => $category->name
                    );
                }
                header('Content-Type: application/json');
                echo json_encode($arr);
            }

            if (isset($_POST['data_type']) && $_POST['data_type'] === 'status') {
       
                $product = new Product();
                $result = $product->get_status('products', 'status');
                $row = $result[0];
                $enumString = $row->COLUMN_TYPE; 
    
                // remove "enum(" and ")" and split by comma
                $enumList = explode(",", str_replace("'", "", substr($enumString, 5, -1)));
            
                $option_array = [];
                foreach($enumList as $value)
                $option_array[] = [
                        'name'=>$value
                     ];
            
                header('Content-Type: application/json');
                echo json_encode($option_array);
            }

            if (isset($_POST['data_type']) && $_POST['data_type'] == 'add_product') {
              
                $product = new Product();
                $product->create($data);
        
                exit;
            }

            if(isset($_POST['data_type']) && $_POST['data_type'] == 'edit_product'){

                $product = new Product();
                $product->edit($data);
        
                exit;

            }

            if(isset($_POST['data_type']) && $_POST['data_type'] == 'delete_product'){

                $product = new Product();
                $product->delete();
        
                exit;

            }
        
        } catch (Exception $e) {
            error_log("Error in ajax_product: " . $e->getMessage()); // Log the error
            echo json_encode([
                'success' => false,
                'error' => 'Server error occurred',
                'debug' => $e->getMessage()
            ]);
            exit;
        }
    }
    public function searchPro($searchText){
        try{
        //fields that are searchable 
        $fields = ['id', 'name', 'price', 'stock', 'description', 'status', 'date_added'];
        $arr = [];
        foreach($fields as $field){
            $arr[] = "{$field} LIKE :search";
        }
        if(strcasecmp($searchText, "Line Seiki") == 0){
            $arr[] = "category_id = 1";
        } elseif(strcasecmp($searchText, "Markal") == 0){
            $arr[] = "category_id = 2";
        }elseif(strcasecmp($searchText, "Tempil") == 0){
            $arr[] = "category_id = 3";
        }
        $whereInputs = implode(" OR ", $arr);

        $query = "SELECT * FROM products WHERE {$whereInputs} ORDER BY id DESC";
        $result = $this->read($query, [':search' =>"{$searchText}%"]);
        $product = new Product();
        $table_html = $product->make_table($result);
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode(['data' => $table_html]);
    }catch(Exception $e){
       header('Content-Type: application/json');
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit();
}
}
        
$ajax = new Ajax_product();
$ajax->index();

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    $action = $_GET['action']; 

    if($action === 'searchPro'){
        $querySearch=(!empty($_GET['searchQuery']))? trim($_GET['searchQuery']):'';
        $ajax->searchPro($querySearch);
     
    }

}