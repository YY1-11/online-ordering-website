<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'admin.class.php';


//inherit admin class and uses polymorphism 
class Ajax_user extends Admin {

    protected function tableName() {
        return 'users';
    }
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
    //search function
    public function searchUser($searchText){
        //fields that are searchable 
        $fields = ['firstName', 'lastName', 'email', 'id', 'is_admin'];
        $arr = [];
        foreach($fields as $field){
            $arr[] = "{$field} LIKE :search";
        }
        if(strcasecmp($searchText, "yes") == 0){
            $arr[] = "is_admin = 1";
        } elseif(strcasecmp($searchText, "no") == 0){
            $arr[] = "is_admin = 0";
        }
        $whereInputs = implode(" OR ", $arr);

        $query = "SELECT * FROM users WHERE {$whereInputs} ORDER BY id DESC";
        $result = $this->read($query, [':search' =>"{$searchText}%"]);
        echo json_encode($result);
        exit();
    }
    
}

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


