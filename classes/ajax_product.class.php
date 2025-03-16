<?php

require_once 'admin.class.php';
class Ajax_product extends Admin{
    private $error;
    protected function tableName(){
        //methods are performed based on the products table so overides the tablename function in the admin abstract class therefore using polymorphism
        return 'products';
    }

    //method to get all the rows to display the prducts table
    public function getAllPros(){
        $query = "SELECT p.* , c.name AS category_name FROM products p JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC";
        $result = $this->read($query);
        if (!empty($result)) {
            //if result not empty then add it to productlist
            $productlist = $result; 
        }else{
            $productlist = [];
        }
        //get the total amount of products 
        $total = $this->get_count();
        //create an array
        $proArr = ['count' => $total, 'pros' => $productlist];
        echo json_encode($proArr);
        exit();
    }

    //method to delete a product
    public function deleteProduct(){
        //get the product id
        $productId = (!empty($_GET['id'])) ? $_GET['id'] : '';
        //if product id isnt empty then delete
        if(!empty($productId)){
            $isDeleted = $this->deleteRow($productId);
            //ouput message when deleted
            if($isDeleted){
                $displayMessage=['delete'=>1];
            }else{
                $displayMessage=['delete'=>0];
            }
            echo json_encode($displayMessage);
            exit();
        }
        
    }

    //create a drop down for status of product
    public function get_status(){
        echo json_encode($this->dropdown('products', 'status'));

    }

    //get all information from the categories table
    public function get_category(){
        $query = "SELECT * FROM categories";
        echo json_encode($this->read($query));
    }

    //method to add and update products
    public function addProduct(){
        //get the product id
        $id = $_POST['proId'];
    
       try{

            //create an array for the data 
            $postData = [
                'name' => $_POST['name'],
                'price' => $_POST['price'],
                'stock' => $_POST['stock'],
                'category_id' => $_POST['category'], 
                'status' => $_POST['status'],
                'image' => '',
                'description' => $_POST['description'],
            ];
            
            //check if image was uploaded
            if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK && $_FILES['image']['size']>0){
                $fileImgPath = $_FILES['image']['tmp_name'];
                $fileName=$_FILES['image']['name'];
                
                //separate the image name by the dot
                $fileNameCmps = explode('.' , $fileName);
                $fileExtension=strtolower(end($fileNameCmps));
                //generate a new file name 
                $newFileName=md5(time().$fileName) .  '.' . $fileExtension;
            
                //allowed image extensions
                $allowedExtension = ["png", "jpg", "jpeg"];
                
                //check if the image is in the allowed file extensions
                if(in_array($fileExtension, $allowedExtension)){
                    //file should be added to the uploads folder
                    $uploadFileDir = '../uploads/'; 
                    $destFilePath = $uploadFileDir . $newFileName;
                    //move the uploaded file to the uploads folder
                    if(move_uploaded_file($fileImgPath,$destFilePath)){
                        //save the new image path
                        $postData['image'] = $destFilePath;
                    }
                }
            }else if(isset($_POST['oldImage']) && !empty($_POST['oldImage'])){
                $postData['image'] = $_POST['oldImage'];
            }
        //validate inputs before uodating or adding
        $this->validateInputs();

        //if product id is empty then add product
        if(empty($id)){
           
            $result = $this->add($postData);

            if($result){
                $displayMessage=['added'=>1];
            }else{
                $displayMessage=['added'=>0];
            }
            echo json_encode($displayMessage);
            
            
            exit;

        //if product id is not empty then update product
        }else{
           
            $result = $this->update($postData, $id);
           
            if($result){
                $displayMessage=['updated'=>1];
            }else{
                $displayMessage=['updated'=>0];
            }
            echo json_encode($displayMessage);
            exit;
        }
       
       
        } catch(Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
            exit;
        }
        
    }
    private function validateInputs(){
        //adding/updating product form validations
        if(empty($_POST['name'])){
            $this->error['name'] = "Product Name is required";
        }

        if(empty($_POST['price'])){
            $this->error['price'] = "Product price is required";
        }elseif(!preg_match("/^\d+(.\d{1,2})?$/", $_POST['price'])){
            $this->error['price'] = "Invalid Price";
        }

       
        if(!preg_match("/^\d+$/", $_POST['stock'])){
            $this->error['stock'] = "Invalid stock";
        }

        if(empty($_POST['category'])){
            $this->error['category'] = "Please select a category";
        }
        
        if(empty($_POST['status'])){
            $this->error['status'] = "Please select a status";
        }
           
        if(empty($_POST['description'])){
            $this->error['description'] = "Description is required";
        }

       if(!empty($this->error)){
            echo json_encode([
                'success' => false,
                'errors'=> $this->error

            ]);
            exit;
       }
    }


    //method for getting the product information to display in the form when user clicks edit 
    public function editProduct(){
        $id = (!empty($_GET['id'])) ? $_GET['id'] : '';
        if(!empty($id)){
            $product = $this->get_one_row($id);
            echo json_encode($product[0]);
            exit;
        }
        
    }

    

    //method for searching product can't use the search method in abstract class becuase it requires join for sql query
    public function searchPro($searchText){
        try{
            //fields that are searchable 
            $fields = ['id', 'name', 'price', 'stock', 'status'];
            $arr = [];
            foreach($fields as $field){
                $arr[] = "p.{$field} LIKE :search";
            }
            //if admin searches for line seiki then the category_id is 1 etc because in the products table it stores category_id instead of category_name
            if(strcasecmp($searchText, "Line Seiki") == 0){
                $arr[] = "p.category_id = 1";
            } elseif(strcasecmp($searchText, "Markal") == 0){
                $arr[] = "p.category_id = 2";
            }elseif(strcasecmp($searchText, "Tempil") == 0){
                $arr[] = "p.category_id = 3";
            }
            //seperate each field by an or
            $whereInputs = implode(" OR ", $arr);
            $query = "SELECT p.* , c.name AS category_name FROM products p JOIN categories c ON c.id=p.category_id WHERE {$whereInputs} ORDER BY id DESC";
            $result = $this->read($query, [':search' =>"%{$searchText}%"]);

            echo json_encode($result);
        }catch(Exception $e){

            echo json_encode(['error' => $e->getMessage()]);
        }
        exit();
    }

  


}


//instantiate class and use it according to the ajax call
$ajaxPro = new Ajax_product;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    $action = $_GET['action'];

    if ($action === 'getAllpros') {
        $ajaxPro->getAllPros();
        exit;
    }

    if($action === 'get_category'){
        $ajaxPro->get_category();
        exit;
    }

    if($action === 'get_status'){
        $ajaxPro->get_status();
        exit;
    }

    if($action === 'deleteProduct'){
        $ajaxPro->deleteProduct();
        exit;
    }
    if($action === 'editProduct'){
        $ajaxPro->editProduct();
        exit;
    }
    if($action === 'searchproduct'){
        $querySearch=(!empty($_GET['searchQuery']))? trim($_GET['searchQuery']):'';
        $ajaxPro->searchPro($querySearch);
        exit;
    }
    

}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'addProduct') {
        $ajaxPro->addProduct();
        exit;
    }

  

}
