<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('error_log', __DIR__ . '/php-error.log');
require_once 'dbh.class.php';

//base class for ajax_orders, ajax_users, ajax_products to inherit so these methods can be reused  
abstract class Admin extends Dbh{
  
    abstract protected function tableName(); // method to return the table name 

    //method to add data into the database 
    protected function add($data){
        if(!empty($data)){
            $fields = $placeholder=[];
            //read all the inputs
            foreach($data as $field =>$value){
                //fields references the fields in the database
                $fields[] = $field;
                //placeholder holds the values to insert
                $placeholder[] = ":{$field}";
            }

        }

        //insert query using implode method to seperate fields and values with comma 
        $query ="INSERT INTO {$this->tableName()} (".implode(',',$fields).") VALUES (".implode(',',$placeholder).")";
        
        try{
            $stmt = $this->write($query, $data, true); //write data into table
           
            return $stmt;

        }catch(PDOException $e){

            echo "error inserting into table: " .$e->getMessage();
       }

       
    }

    // get all rows in one table
    protected function get_rows(){
        try{
            $query="SELECT * FROM {$this->tableName()} ORDER BY id DESC;";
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


   //get single row from database
    protected function get_one_row($value){
        $query="SELECT * FROM {$this->tableName()} WHERE id=:value";
        $result = $this->read($query, ['value' => $value]); //read from the database
        if(!empty($result)){
            return $result;
        }else{
            return [];
        }
    }

    //get num of rows 
    protected function get_count(){
        try{
            $query="SELECT count(*) as pcount FROM {$this->tableName()}";
            $result = $this->read($query);
            //check if query returned results if it did then return the count if not then return 0
            return isset($result[0]->pcount) ? $result[0]->pcount : 0;
        }catch(PDOException $e){
            error_log("error in get count: ". $e->getMessage());

        }
    }

    
    //delete one row in the database
    protected function deleteRow($id){
        $query = "DELETE FROM {$this->tableName()} WHERE id=:id";
       
        try{
            $stmt = $this->write($query,[':id'=>$id]);
        }catch(PDOException $e){
            error_log("error in delete rows: ". $e->getMessage());

        }
        
        return $stmt;
       
    }

    //update one row in the database
    protected function update($data, $id){
        if(!empty($data)){
            $fields = ""; //store the fields to update
            $x = 1; //counter for iterations
            $fieldsCount=count($data); //total number of fields to update

            //loop through each field to build the SET clause
            foreach($data as $field=>$value){
                //bind parameters
                $fields.="{$field}=:{$field}";
                //if this is not the last field then add a comma
                if($x<$fieldsCount){
                    $fields.=",";
                }
                // add 1 to counter
                $x++;
            }
        }
        $query = "UPDATE {$this->tableName()} SET {$fields} WHERE id=:id";
        $params = [];
        foreach($data as $field => $value){
            //for each of the data :field=field
            $params[":{$field}"] = $value;
        }
        //bind id parameter
        $params[':id'] = $id;
        try{
            //execute query
            $stmt = $this->write($query,$params);
        }catch(PDOException $e){
            echo "error in update: ". $e->getMessage();

        }
        
        return $stmt;

    }


    //method for the dropdown menu
    protected function dropdown($products, $field){   
        //query to get enum values from database
        $result = $this->read("SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS
               WHERE TABLE_NAME  = '$products' AND COLUMN_NAME = '$field'");
        //get the first row
        $row = $result[0];
        $enumString = $row->COLUMN_TYPE;
        //remove enum and () from the string and replace with commas between enum strings
        $enumList = explode(",", str_replace("'", "", substr($enumString, 5, -1)));

        $option_array = [];
        foreach ($enumList as $value)
        //create an array of enum values
            $option_array[] = [
                'name' => $value
            ];

        return $option_array;

    }


    //method for searching 
    protected function search($searchText, $fields, $conditions = []){
        $arr = [];
        //fields that the user can search
        foreach($fields as $field){
            $arr[] = "{$field} LIKE :search";
        }
        //e.g. if user types yes then is_admin = 1
        foreach($conditions as $condition){
            $arr[] = $condition;
        }

        $whereInputs = implode(" OR ", $arr);
        //query the database based on the searches
        $query = "SELECT * FROM {$this->tableName()} WHERE {$whereInputs} ORDER BY id DESC";
        $result = $this->read($query, [':search' =>"{$searchText}%"]);
        
        return $result;
    }
    


}