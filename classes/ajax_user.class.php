<?php


require_once 'admin.class.php';


//inherit admin class and uses polymorphism 
class Ajax_user extends Admin {

    protected function tableName() {
        //methods are performed based on the users table so overides the tablename function in the admin abstract class therefore using polymorphism
        return 'users'; 
    }

    //method to get all the rows for the user table
    public function getAllUsers(){
        
            $users = $this->get_rows();
                if(!empty($users)){
                    $userlist=$users;
                }else{
                    $userlist=[];
                }
            $total = $this->get_count();
            $userArr=['count'=>$total,'users'=>$userlist];
            echo json_encode($userArr);
            exit();
    }

    //method to delete user
    public function deleteUser(){
        $userId = (!empty($_GET['id'])) ? $_GET['id'] : '';
        if(!empty($userId)){
            $isDeleted = $this->deleteRow($userId);
            if($isDeleted){
                $displayMessage=['delete'=>1];
            }else{
                $displayMessage=['delete'=>0];
            }
            echo json_encode($displayMessage);
            exit();
        }
        
    }


    public function searchUser($searchText){
        //fields that are searchable 
        $fields = ['firstName', 'lastName', 'email', 'id', 'is_admin'];
        $conditions = [];

        //if user searches for yes it means is_admin field is 1, if user searches for no it means is_admin field is 0
        if(strcasecmp($searchText, "yes") == 0){
            $conditions[] = "is_admin = 1";
        } elseif(strcasecmp($searchText, "no") == 0){
            $conditions[] = "is_admin = 0";
        }
        
        $result = $this->search($searchText, $fields, $conditions);
        echo json_encode($result);
        exit();
    }

    
}

//instantiate class and use it according to the ajax call
$ajaxUser = new Ajax_user;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    $action = $_GET['action']; 

    if ($action === 'getAllUsers') {
        $ajaxUser->getAllUsers();
    }

    if($action === 'deleteUser'){
        $ajaxUser->deleteUser();
    }

    if($action === 'searchUser'){
        $querySearch=(!empty($_GET['searchQuery']))? trim($_GET['searchQuery']):'';
        $ajaxUser->searchUser($querySearch);
     
    }

}


