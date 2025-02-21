<?php

require_once 'dbh.class.php';


//base class for orders and users to inherit 
abstract class Admin extends Dbh{
    protected $conn;

    public function __construct(){
        $this->conn = new Dbh(); // instantiate Dbh so can use in these methods  
    }
    abstract protected function tableName(); // method to return the table name 

    //method to add data into the database 
    public function add($data){
        if(!empty($data)){
            $fields = $placeholder=[];
            foreach($data as $field =>$value){
                $fields[] = $field;
                $placeholder[] = ":{$field}";
            }

        }

        $query ="INSERT INTO {$this->tableName()} (".implode(',',$fields).") VALUES (".implode(',',$placeholder).")";

        try{
            $this->conn->connect();
            $stmt = $this->conn->write($query, $data); //write data into table
            return $stmt;

        }catch(PDOException $e){
            echo "error inserting into table: " .$e->getMessage();
       }

       
    }

    // get all rows in one table
    public function get_rows(){
        try{
            $query="SELECT * FROM {$this->tableName()} ORDER BY id ASC;";
            $results = $this->read($query);

            if(!empty($results)){
                return $results;
            }else{
                return [];
            };
        }catch(PDOException $e){
            error_log("error in get rows: ". $e->getMessage());

        }
       
    }


    //get single row in one table
    public function get_one_row($field, $value){
        $query="SELECT * FROM {$this->tableName()} WHERE {$field}={$value}";
        $result = $this->read($query); //read from the database
        if(!empty($result)){
            return $result;
        }else{
            return [];
        }
    }

    //get num of rows 
    public function get_count(){
        try{
        $query="SELECT count(*) as pcount FROM {$this->tableName()}";
        $result = $this->read($query);
      
        return isset($result[0]->pcount) ? $result[0]->pcount : 0;
        }catch(PDOException $e){
            error_log("error in get count: ". $e->getMessage());

        }
    }

    //insert img
    public function uploadImg($file){
        if(!empty($file)){
            $fileImgPath = $file['img_name'];
            $fileName=$file['name'];
            $fileType =$file['type'];
            $fileNameCmps = explode('.' , $fileName);
            $fileExtension=strtolower(end($fileNameCmps));
            $newFileName=md5(time().$fileName) .  '.' . $fileExtension;

            $allowedExtension = ["png", "jpg", "jpeg"];

            if(in_array($fileExtension, $allowedExtension)){
                $uploadFileDir = getcwd() . '/uploads/';
                $destFilePath = $uploadFileDir . $newFileName;
                if(move_uploaded_file($fileImgPath,$destFilePath)){
                        return $newFileName;
                }
            }
        }
    }

    //delete one row in the database
    public function deleteRow($id){
        $query = "DELETE FROM {$this->tableName()} WHERE id=:id";
       
        try{
            $stmt = $this->conn->write($query,[':id'=>$id]);
        }catch(PDOException $e){
            error_log("error in delete rows: ". $e->getMessage());

        }
        
        return $stmt;
       
    }

    //update one row in the database
    public function update($data, $id){
        if(!empty($data)){
            $fields = "";
            $x = 1;
            $fieldsCount=count($data);

            foreach($data as $field=>$value){
                $fields.="{$field}=:{$field}";
                if($x<$fieldsCount){
                    $fields.=",";
                }
                $x++;
            }
        }
        $query = "UPDATE {$this->tableName()} SET {$fields} WHERE id=:id";
        $params = [];
        foreach($data as $field => $value){
            $params[":{$field}"] = $value;
        }
        $params[':id'] = $id;
        try{
            $stmt = $this->conn->write($query,$params);
        }catch(PDOException $e){
            echo "error in update: ". $e->getMessage();

        }
        
        return $stmt;

    }

   

}