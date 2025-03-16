<?php
/**
 * @return PDO
 */
class Dbh{

    public function connect(){
        try {
            $dbusername = 'root';
            $dbpassword = '';
            $pdo = new PDO("mysql:host=localhost;dbname=website;charset=utf8",$dbusername,$dbpassword);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            die("connection failed: " . $e->getMessage());
    
        } 
        
    }


    protected function write($query, $data = array(),$returnId = false){
        $pdo = $this->connect();
        $stmt = $pdo->prepare($query);
        $result = $stmt->execute($data);
      
        if($result){
            if($returnId){
                return $pdo->lastInsertId();
            }
            return true;
        }else{
            return false;
        }

    }

    protected function read($query, $data = array()){
        try {
            $pdo = $this->connect();
            $stmt = $pdo->prepare($query);
            $stmt->execute($data);
            return $stmt->fetchAll(PDO::FETCH_OBJ);
            
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }
   
   




}
